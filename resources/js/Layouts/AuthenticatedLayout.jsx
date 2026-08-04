import React, { useState } from 'react';
import { Link, usePage } from '@inertiajs/react';
import {
    LayoutDashboard,
    Users,
    Clock,
    CalendarDays,
    Timer,
    CircleDollarSign,
    Building2,
    Briefcase,
    Palmtree,
    FolderKanban,
    HardDrive,
    UserCheck,
    Award,
    Shield,
    Key,
    Settings,
    FileText,
    Activity,
    LogOut,
    User,
    Menu,
    X,
    ChevronDown,
    Bell
} from 'lucide-react';

export default function AuthenticatedLayout({ header, children }) {
    const { auth, flash } = usePage().props;
    const user = auth.user;
    const [sidebarOpen, setSidebarOpen] = useState(false);
    const [userMenuOpen, setUserMenuOpen] = useState(false);

    const navigation = [
        { name: 'Dashboard', href: route('dashboard'), icon: LayoutDashboard, current: route().current('dashboard') },
        { name: 'Employees', href: route('employees.index'), icon: Users, current: route().current('employees.*') },
        { name: 'Attendance', href: route('attendance.index'), icon: Clock, current: route().current('attendance.index') },
        { name: 'My Attendance', href: route('attendance.my'), icon: Clock, current: route().current('attendance.my') },
        { name: 'Leave Requests', href: route('leave.requests'), icon: CalendarDays, current: route().current('leave.requests') },
        { name: 'Apply Leave', href: route('leave.apply'), icon: CalendarDays, current: route().current('leave.apply') },
        { name: 'Leave Balances', href: route('leave.balances'), icon: CalendarDays, current: route().current('leave.balances') },
        { name: 'Leave Types', href: route('leave.types'), icon: CalendarDays, current: route().current('leave.types') },
        { name: 'Overtime', href: route('overtime.manager'), icon: Timer, current: route().current('overtime.*') },
        { name: 'Payroll & Salary', href: route('salary.list'), icon: CircleDollarSign, current: route().current('salary.*') },
        { name: 'Departments', href: route('departments.index'), icon: Building2, current: route().current('departments.*') },
        { name: 'Designations', href: route('designations.index'), icon: Briefcase, current: route().current('designations.*') },
        { name: 'Holidays', href: route('holidays.index'), icon: Palmtree, current: route().current('holidays.*') },
        { name: 'Documents', href: route('documents.index'), icon: FolderKanban, current: route().current('documents.*') },
        { name: 'Assets', href: route('assets.index'), icon: HardDrive, current: route().current('assets.*') },
        { name: 'Recruitment (ATS)', href: route('recruitment.index'), icon: UserCheck, current: route().current('recruitment.*') },
        { name: 'Kudos & Praise', href: route('kudos.index'), icon: Award, current: route().current('kudos.*') },
        { name: 'Roles', href: route('roles'), icon: Shield, current: route().current('roles') },
        { name: 'Permissions', href: route('permissions'), icon: Key, current: route().current('permissions') },
        { name: 'System Settings', href: route('settings'), icon: Settings, current: route().current('settings') },
        { name: 'Reports', href: route('reports.index'), icon: FileText, current: route().current('reports.*') },
        { name: 'Activity Log', href: route('activity.index'), icon: Activity, current: route().current('activity.*') },
    ];

    return (
        <div className="min-h-screen bg-slate-50 flex">
            {/* Sidebar backdrop for mobile */}
            {sidebarOpen && (
                <div 
                    className="fixed inset-0 z-40 bg-slate-900/50 lg:hidden backdrop-blur-sm transition-opacity"
                    onClick={() => setSidebarOpen(false)}
                />
            )}

            {/* Sidebar */}
            <aside className={`
                fixed inset-y-0 left-0 z-50 w-64 bg-slate-900 text-slate-300 transform transition-transform duration-300 ease-in-out lg:translate-x-0 lg:static lg:inset-0 flex flex-col justify-between shadow-xl
                ${sidebarOpen ? 'translate-x-0' : '-translate-x-full'}
            `}>
                <div>
                    {/* Brand Header */}
                    <div className="h-16 flex items-center justify-between px-6 bg-slate-950 border-b border-slate-800">
                        <Link href={route('dashboard')} className="flex items-center space-x-3">
                            <div className="w-9 h-9 rounded-xl bg-indigo-600 flex items-center justify-center text-white font-black text-xl shadow-lg shadow-indigo-600/40">
                                HR
                            </div>
                            <div className="flex flex-col">
                                <span className="font-bold text-white text-base tracking-wide leading-none">HRMS Portal</span>
                                <span className="text-[10px] text-indigo-400 font-semibold tracking-wider uppercase mt-1">Enterprise Suite</span>
                            </div>
                        </Link>
                        <button 
                            onClick={() => setSidebarOpen(false)}
                            className="lg:hidden text-slate-400 hover:text-white"
                        >
                            <X className="w-5 h-5" />
                        </button>
                    </div>

                    {/* Navigation Links */}
                    <nav className="px-3 py-4 space-y-1 overflow-y-auto max-h-[calc(100vh-8rem)] scrollbar-thin scrollbar-thumb-slate-800">
                        {navigation.map((item) => {
                            const Icon = item.icon;
                            return (
                                <Link
                                    key={item.name}
                                    href={item.href}
                                    className={`
                                        flex items-center px-3 py-2.5 text-sm font-medium rounded-lg transition-all duration-150 group
                                        ${item.current 
                                            ? 'bg-indigo-600 text-white shadow-md shadow-indigo-600/30' 
                                            : 'text-slate-400 hover:bg-slate-800/80 hover:text-slate-200'}
                                    `}
                                >
                                    <Icon className={`w-4 h-4 mr-3 transition-colors ${item.current ? 'text-white' : 'text-slate-500 group-hover:text-slate-300'}`} />
                                    <span className="truncate">{item.name}</span>
                                </Link>
                            );
                        })}
                    </nav>
                </div>

                {/* User Info Bottom Footer */}
                <div className="p-4 border-t border-slate-800 bg-slate-950/60">
                    <div className="flex items-center space-x-3">
                        <div className="w-9 h-9 rounded-full bg-slate-800 flex items-center justify-center text-indigo-400 font-semibold border border-slate-700">
                            {user.name.charAt(0).toUpperCase()}
                        </div>
                        <div className="flex-1 min-w-0">
                            <p className="text-sm font-medium text-white truncate">{user.name}</p>
                            <p className="text-xs text-slate-500 truncate">{user.email}</p>
                        </div>
                    </div>
                </div>
            </aside>

            {/* Main Content Container */}
            <div className="flex-1 flex flex-col min-w-0 overflow-hidden">
                {/* Top Navigation Bar */}
                <header className="h-16 bg-white border-b border-slate-200 flex items-center justify-between px-4 sm:px-6 sticky top-0 z-30 shadow-xs">
                    <div className="flex items-center space-x-4">
                        <button
                            onClick={() => setSidebarOpen(true)}
                            className="lg:hidden p-2 rounded-lg text-slate-600 hover:bg-slate-100"
                        >
                            <Menu className="w-5 h-5" />
                        </button>
                        <h1 className="text-lg font-semibold text-slate-800">
                            {header || 'HR Management Portal'}
                        </h1>
                    </div>

                    {/* Top Right User Actions */}
                    <div className="flex items-center space-x-3">
                        <div className="relative">
                            <button
                                onClick={() => setUserMenuOpen(!userMenuOpen)}
                                className="flex items-center space-x-2 p-1.5 rounded-lg hover:bg-slate-100 transition-colors"
                            >
                                <div className="w-8 h-8 rounded-full bg-indigo-100 text-indigo-700 flex items-center justify-center font-bold text-sm">
                                    {user.name.charAt(0)}
                                </div>
                                <span className="hidden sm:inline text-sm font-medium text-slate-700">{user.name}</span>
                                <ChevronDown className="w-4 h-4 text-slate-400" />
                            </button>

                            {userMenuOpen && (
                                <div className="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-lg border border-slate-200 py-1 z-50 animate-in fade-in zoom-in-95">
                                    <Link
                                        href={route('profile.edit')}
                                        className="flex items-center px-4 py-2 text-sm text-slate-700 hover:bg-slate-50"
                                        onClick={() => setUserMenuOpen(false)}
                                    >
                                        <User className="w-4 h-4 mr-2 text-slate-400" />
                                        Profile Settings
                                    </Link>
                                    <Link
                                        href={route('logout')}
                                        method="post"
                                        as="button"
                                        className="w-full flex items-center px-4 py-2 text-sm text-rose-600 hover:bg-rose-50"
                                    >
                                        <LogOut className="w-4 h-4 mr-2 text-rose-500" />
                                        Log Out
                                    </Link>
                                </div>
                            )}
                        </div>
                    </div>
                </header>

                {/* Flash Messages Alert Banner */}
                {flash?.success && (
                    <div className="bg-emerald-50 border-l-4 border-emerald-500 p-4 m-4 mb-0 rounded-r-lg text-emerald-800 text-sm font-medium flex items-center justify-between">
                        <span>{flash.success}</span>
                    </div>
                )}
                {flash?.error && (
                    <div className="bg-rose-50 border-l-4 border-rose-500 p-4 m-4 mb-0 rounded-r-lg text-rose-800 text-sm font-medium flex items-center justify-between">
                        <span>{flash.error}</span>
                    </div>
                )}

                {/* Page Content */}
                <main className="flex-1 overflow-y-auto p-4 sm:p-6 lg:p-8">
                    {children}
                </main>
            </div>
        </div>
    );
}
