import React, { useState } from 'react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, router } from '@inertiajs/react';
import { Shield, Plus, Trash2 } from 'lucide-react';

export default function Index({ roles, permissions }) {
    const [name, setName] = useState('');
    const [selectedPermissions, setSelectedPermissions] = useState([]);

    const handleSubmit = (e) => {
        e.preventDefault();
        router.post(route('roles.store'), { name, permissions: selectedPermissions }, {
            onSuccess: () => { setName(''); setSelectedPermissions([]); }
        });
    };

    const togglePermission = (permName) => {
        if (selectedPermissions.includes(permName)) {
            setSelectedPermissions(selectedPermissions.filter(p => p !== permName));
        } else {
            setSelectedPermissions([...selectedPermissions, permName]);
        }
    };

    const handleDelete = (id) => {
        if (confirm('Delete role?')) {
            router.delete(route('roles.destroy', id));
        }
    };

    return (
        <AuthenticatedLayout header="Role-Based Access Control (RBAC)">
            <Head title="Roles" />

            <div className="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div className="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs space-y-4">
                    <h3 className="font-bold text-slate-800 text-sm">Create New Role</h3>
                    <form onSubmit={handleSubmit} className="space-y-3 text-xs">
                        <div>
                            <label className="block font-semibold mb-1">Role Title *</label>
                            <input
                                type="text"
                                value={name}
                                onChange={(e) => setName(e.target.value)}
                                className="w-full rounded-xl border-slate-200"
                                required
                            />
                        </div>
                        <div>
                            <label className="block font-semibold mb-2">Assign Permissions</label>
                            <div className="space-y-1.5 max-h-48 overflow-y-auto border p-2 rounded-xl">
                                {permissions.map((p) => (
                                    <label key={p.id} className="flex items-center space-x-2 cursor-pointer">
                                        <input
                                            type="checkbox"
                                            checked={selectedPermissions.includes(p.name)}
                                            onChange={() => togglePermission(p.name)}
                                            className="rounded text-indigo-600"
                                        />
                                        <span className="text-slate-700">{p.name}</span>
                                    </label>
                                ))}
                            </div>
                        </div>
                        <button type="submit" className="w-full bg-indigo-600 text-white font-bold py-2.5 rounded-xl">
                            Save Role
                        </button>
                    </form>
                </div>

                <div className="md:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
                    <table className="w-full text-left text-xs text-slate-600">
                        <thead className="bg-slate-50 border-b border-slate-200 font-semibold uppercase">
                            <tr>
                                <th className="p-4">Role</th>
                                <th className="p-4">Assigned Permissions</th>
                                <th className="p-4 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody className="divide-y divide-slate-100 font-medium">
                            {roles.map((r) => (
                                <tr key={r.id} className="hover:bg-slate-50">
                                    <td className="p-4 font-bold text-slate-800 uppercase">{r.name}</td>
                                    <td className="p-4">
                                        <div className="flex flex-wrap gap-1">
                                            {r.permissions.map((p) => (
                                                <span key={p.id} className="bg-slate-100 text-slate-700 px-2 py-0.5 rounded text-[10px]">{p.name}</span>
                                            ))}
                                        </div>
                                    </td>
                                    <td className="p-4 text-right">
                                        <button onClick={() => handleDelete(r.id)} className="text-rose-600 hover:bg-rose-50 p-1 rounded-lg">
                                            <Trash2 className="w-4 h-4" />
                                        </button>
                                    </td>
                                </tr>
                            ))}
                        </tbody>
                    </table>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
