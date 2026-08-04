import React, { createContext, useContext, useState, useEffect } from 'react';
import axiosClient from '@/api/axiosClient';

const AuthContext = createContext({
    user: null,
    token: null,
    setUser: () => {},
    setToken: () => {},
    login: async () => {},
    logout: async () => {},
});

export const AuthProvider = ({ children }) => {
    const [user, setUser] = useState(null);
    const [token, _setToken] = useState(localStorage.getItem('auth_token'));

    const setToken = (newToken) => {
        _setToken(newToken);
        if (newToken) {
            localStorage.setItem('auth_token', newToken);
        } else {
            localStorage.removeItem('auth_token');
        }
    };

    const login = async (email, password) => {
        const response = await axiosClient.post('/auth/login', { email, password });
        if (response.data.success) {
            setToken(response.data.data.token);
            setUser(response.data.data.user);
        }
        return response.data;
    };

    const logout = async () => {
        try {
            await axiosClient.post('/auth/logout');
        } catch (e) {
            // Ignore API logout error if token already expired
        } finally {
            setToken(null);
            setUser(null);
        }
    };

    useEffect(() => {
        if (token) {
            axiosClient.get('/auth/user')
                .then(res => {
                    if (res.data.success) {
                        setUser(res.data.data);
                    }
                })
                .catch(() => {
                    setToken(null);
                    setUser(null);
                });
        }
    }, [token]);

    return (
        <AuthContext.Provider value={{ user, token, setUser, setToken, login, logout }}>
            {children}
        </AuthContext.Provider>
    );
};

export const useAuth = () => useContext(AuthContext);
