import React, { useState } from 'react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, Link, router } from '@inertiajs/react';
import {
    Users,
    UserPlus,
    Search,
    Filter,
    Trash2,
    Edit,
    CheckCircle,
    XCircle,
    Building2,
    Briefcase,
    Shield
} from 'lucide-react';

export default function Index({ employees, filters, counts, departments, designations, shifts, roles }) {
    const [search, setSearch] = useState(filters.search || '');
    const [selectedDept, setSelectedDept] = useState(filters.department || '');
    const [selectedDesig, setSelectedDesig] = useState(filters.designation || '');
    const [filter, setFilter] = useState(filters.filter || 'all');

    const handleSearch = (e) => {
        e.preventDefault();
        router.get(route('employees.index'), {
            search,
            department: selectedDept,
            designation: selectedDesig,
            filter,
        }, { preserveState: true });
    };

    const handleFilterChange = (newFilter) => {
        setFilter(newFilter);
        router.get(route('employees.index'), {
            search,
            department: selectedDept,
            designation: selectedDesig,
            filter: newFilter,
        }, { preserveState: true });
    };

    const toggleStatus = (id) => {
        router.post(route('employees.toggle-status', id));
    };

    const handleDelete = (id) => {
        if (confirm('Are you sure you want to delete this employee?')) {
            router.delete(route('employees.destroy', id));
        }
    };

    return (
        <AuthenticatedLayout header="Employee Management Directory">
            <Head title="Employees" />

            <div className="space-y-6">
                {/* Header Action & Filter Tabs */}
                <div className="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                    <div className="flex items-center space-x-2 bg-white p-1 rounded-xl border border-slate-200 shadow-xs">
                        <button
                            onClick={() => handleFilterChange('all')}
                            className={`px-4 py-2 text-xs font-bold rounded-lg transition-all ${filter === 'all' ? 'bg-indigo-600 text-white' : 'text-slate-600 hover:bg-slate-100'}`}
                        >
                            All ({counts.all})
                        </button>
                        <button
                            onClick={() => handleFilterChange('active')}
                            className={`px-4 py-2 text-xs font-bold rounded-lg transition-all ${filter === 'active' ? 'bg-emerald-600 text-white' : 'text-slate-600 hover:bg-slate-100'}`}
                        >
                            Active ({counts.active})
                        </button>
                        <button
                            onClick={() => handleFilterChange('inactive')}
                            className={`px-4 py-2 text-xs font-bold rounded-lg transition-all ${filter === 'inactive' ? 'bg-amber-600 text-white' : 'text-slate-600 hover:bg-slate-100'}`}
                        >
                            Inactive ({counts.inactive})
                        </button>
                    </div>

                    <Link
                        href={route('employees.create')}
                        className="bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold px-4 py-2.5 rounded-xl shadow-md shadow-indigo-600/30 flex items-center space-x-2 transition-all"
                    >
                        <UserPlus className="w-4 h-4" />
                        <span>Add New Employee</span>
                    </Link>
                </div>

                {/* Search Bar & Dropdown Filters */}
                <form onSubmit={handleSearch} className="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs grid grid-cols-1 sm:grid-cols-4 gap-4">
                    <div className="relative">
                        <Search className="w-4 h-4 text-slate-400 absolute left-3 top-3" />
                        <input
                            type="text"
                            placeholder="Search name, code, email..."
                            value={search}
                            onChange={(e) => setSearch(e.target.value)}
                            className="w-full pl-9 pr-4 py-2 text-xs border border-slate-200 rounded-xl focus:ring-indigo-500 focus:border-indigo-500"
                        />
                    </div>

                    <select
                        value={selectedDept}
                        onChange={(e) => setSelectedDept(e.target.value)}
                        className="w-full text-xs border border-slate-200 rounded-xl py-2 px-3 focus:ring-indigo-500 focus:border-indigo-500 text-slate-700"
                    >
                        <option value="">All Departments</option>
                        {departments.map((d) => (
                            <option key={d.id} value={d.id}>{d.name}</option>
                        ))}
                    </select>

                    <select
                        value={selectedDesig}
                        onChange={(e) => setSelectedDesig(e.target.value)}
                        className="w-full text-xs border border-slate-200 rounded-xl py-2 px-3 focus:ring-indigo-500 focus:border-indigo-500 text-slate-700"
                    >
                        <option value="">All Designations</option>
                        {designations.map((d) => (
                            <option key={d.id} value={d.id}>{d.name}</option>
                        ))}
                    </select>

                    <button
                        type="submit"
                        className="bg-slate-900 hover:bg-slate-800 text-white text-xs font-semibold rounded-xl py-2 px-4 transition-colors flex items-center justify-center space-x-2"
                    >
                        <Filter className="w-3.5 h-3.5" />
                        <span>Apply Filters</span>
                    </button>
                </form>

                {/* Employees Data Table */}
                <div className="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
                    <div className="overflow-x-auto">
                        <table className="w-full text-left text-xs text-slate-600">
                            <thead className="bg-slate-50 border-b border-slate-200 font-semibold text-slate-700 uppercase tracking-wider">
                                <tr>
                                    <th className="p-4">Employee</th>
                                    <th className="p-4">Code</th>
                                    <th className="p-4">Department & Designation</th>
                                    <th className="p-4">Shift & Role</th>
                                    <th className="p-4">Status</th>
                                    <th className="p-4 text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody className="divide-y divide-slate-100 font-medium">
                                {employees.data.length > 0 ? (
                                    employees.data.map((emp) => (
                                        <tr key={emp.id} className="hover:bg-slate-50/80 transition-colors">
                                            <td className="p-4">
                                                <div className="flex items-center space-x-3">
                                                    <div className="w-9 h-9 rounded-full bg-indigo-100 text-indigo-700 font-bold flex items-center justify-center text-sm border border-indigo-200">
                                                        {emp.name.charAt(0)}
                                                    </div>
                                                    <div>
                                                        <div className="font-bold text-slate-800">{emp.name}</div>
                                                        <div className="text-slate-400 text-[11px]">{emp.email}</div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td className="p-4">
                                                <span className="font-mono bg-slate-100 px-2 py-1 rounded text-slate-700 font-bold">{emp.employee_code}</span>
                                            </td>
                                            <td className="p-4">
                                                <div className="text-slate-800 font-semibold">{emp.department?.name || '--'}</div>
                                                <div className="text-slate-500 text-[11px]">{emp.designation?.name || '--'}</div>
                                            </td>
                                            <td className="p-4">
                                                <span className="bg-purple-50 text-purple-700 px-2 py-0.5 rounded font-semibold text-[11px] mr-1">{emp.roles[0]?.name || 'Employee'}</span>
                                                <span className="text-slate-400 text-[11px]">{emp.shift?.name || 'General'}</span>
                                            </td>
                                            <td className="p-4">
                                                <button
                                                    onClick={() => toggleStatus(emp.id)}
                                                    className={`px-2.5 py-1 rounded-full font-bold text-[10px] inline-flex items-center space-x-1 ${emp.status ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700'}`}
                                                >
                                                    {emp.status ? <CheckCircle className="w-3 h-3 mr-1" /> : <XCircle className="w-3 h-3 mr-1" />}
                                                    <span>{emp.status ? 'Active' : 'Inactive'}</span>
                                                </button>
                                            </td>
                                            <td className="p-4 text-right space-x-2">
                                                <Link
                                                    href={route('employees.edit', emp.id)}
                                                    className="p-1.5 inline-block text-indigo-600 hover:bg-indigo-50 rounded-lg transition-colors"
                                                >
                                                    <Edit className="w-4 h-4" />
                                                </Link>
                                                <button
                                                    onClick={() => handleDelete(emp.id)}
                                                    className="p-1.5 text-rose-600 hover:bg-rose-50 rounded-lg transition-colors"
                                                >
                                                    <Trash2 className="w-4 h-4" />
                                                </button>
                                            </td>
                                        </tr>
                                    ))
                                ) : (
                                    <tr>
                                        <td colSpan="6" className="text-center p-8 text-slate-400">
                                            No employees found matching your criteria.
                                        </td>
                                    </tr>
                                )}
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
