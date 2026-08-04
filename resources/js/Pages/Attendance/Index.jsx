import React, { useState } from 'react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, router } from '@inertiajs/react';
import { Clock, Filter, Plus, Calendar, CheckCircle, XCircle, AlertCircle } from 'lucide-react';

export default function Index({ attendances, filters, departments, employees }) {
    const [search, setSearch] = useState(filters.search || '');
    const [date, setDate] = useState(filters.date || new Date().toISOString().split('T')[0]);
    const [dept, setDept] = useState(filters.department || '');
    const [status, setStatus] = useState(filters.status || '');
    const [showModal, setShowModal] = useState(false);

    const [form, setForm] = useState({
        user_id: '',
        attendance_date: new Date().toISOString().split('T')[0],
        check_in: '09:00',
        check_out: '18:00',
        status: 'present',
    });

    const handleFilter = (e) => {
        e.preventDefault();
        router.get(route('attendance.index'), { search, date, department: dept, status }, { preserveState: true });
    };

    const handleCreateSubmit = (e) => {
        e.preventDefault();
        router.post(route('attendance.store'), form, {
            onSuccess: () => setShowModal(false)
        });
    };

    return (
        <AuthenticatedLayout header="Attendance Log Management">
            <Head title="Attendance" />

            <div className="space-y-6">
                <div className="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                    <h2 className="text-xl font-bold text-slate-800 flex items-center space-x-2">
                        <Clock className="w-5 h-5 text-indigo-600" />
                        <span>Daily Attendance Records</span>
                    </h2>
                    <button
                        onClick={() => setShowModal(true)}
                        className="bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold px-4 py-2.5 rounded-xl shadow-md shadow-indigo-600/30 flex items-center space-x-2"
                    >
                        <Plus className="w-4 h-4" />
                        <span>Manual Entry</span>
                    </button>
                </div>

                {/* Filters */}
                <form onSubmit={handleFilter} className="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs grid grid-cols-1 sm:grid-cols-4 gap-4 text-xs">
                    <input
                        type="date"
                        value={date}
                        onChange={(e) => setDate(e.target.value)}
                        className="rounded-xl border-slate-200 focus:ring-indigo-500 focus:border-indigo-500"
                    />

                    <select
                        value={dept}
                        onChange={(e) => setDept(e.target.value)}
                        className="rounded-xl border-slate-200 focus:ring-indigo-500 focus:border-indigo-500"
                    >
                        <option value="">All Departments</option>
                        {departments.map((d) => (
                            <option key={d.id} value={d.id}>{d.name}</option>
                        ))}
                    </select>

                    <select
                        value={status}
                        onChange={(e) => setStatus(e.target.value)}
                        className="rounded-xl border-slate-200 focus:ring-indigo-500 focus:border-indigo-500"
                    >
                        <option value="">All Statuses</option>
                        <option value="present">Present</option>
                        <option value="late">Late</option>
                        <option value="half-day">Half Day</option>
                        <option value="absent">Absent</option>
                    </select>

                    <button
                        type="submit"
                        className="bg-slate-900 hover:bg-slate-800 text-white font-bold rounded-xl py-2 px-4 flex items-center justify-center space-x-2"
                    >
                        <Filter className="w-3.5 h-3.5" />
                        <span>Filter</span>
                    </button>
                </form>

                {/* Table */}
                <div className="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
                    <table className="w-full text-left text-xs text-slate-600">
                        <thead className="bg-slate-50 border-b border-slate-200 font-semibold text-slate-700 uppercase">
                            <tr>
                                <th className="p-4">Employee</th>
                                <th className="p-4">Date</th>
                                <th className="p-4">Clock In</th>
                                <th className="p-4">Clock Out</th>
                                <th className="p-4">Hours</th>
                                <th className="p-4">Status</th>
                            </tr>
                        </thead>
                        <tbody className="divide-y divide-slate-100 font-medium">
                            {attendances.data.length > 0 ? (
                                attendances.data.map((att) => (
                                    <tr key={att.id} className="hover:bg-slate-50/80">
                                        <td className="p-4">
                                            <div className="font-bold text-slate-800">{att.user?.name}</div>
                                            <div className="text-[11px] text-slate-400">{att.user?.employee_code}</div>
                                        </td>
                                        <td className="p-4 font-mono">{att.attendance_date}</td>
                                        <td className="p-4 font-bold text-slate-800">{att.check_in || '--'}</td>
                                        <td className="p-4 font-bold text-slate-800">{att.check_out || '--'}</td>
                                        <td className="p-4 font-bold text-indigo-600">{att.working_hours || 0} hrs</td>
                                        <td className="p-4">
                                            <span className={`px-2.5 py-1 rounded-full text-[10px] font-bold uppercase ${
                                                att.status === 'present' ? 'bg-emerald-100 text-emerald-700' :
                                                att.status === 'late' ? 'bg-amber-100 text-amber-700' :
                                                att.status === 'half-day' ? 'bg-purple-100 text-purple-700' : 'bg-rose-100 text-rose-700'
                                            }`}>
                                                {att.status}
                                            </span>
                                        </td>
                                    </tr>
                                ))
                            ) : (
                                <tr>
                                    <td colSpan="6" className="p-8 text-center text-slate-400">No attendance records found.</td>
                                </tr>
                            )}
                        </tbody>
                    </table>
                </div>
            </div>

            {/* Modal for Manual Entry */}
            {showModal && (
                <div className="fixed inset-0 z-50 bg-slate-900/50 flex items-center justify-center p-4">
                    <div className="bg-white rounded-2xl p-6 w-full max-w-md space-y-4">
                        <h3 className="text-base font-bold text-slate-800">Add Manual Attendance Entry</h3>
                        <form onSubmit={handleCreateSubmit} className="space-y-3 text-xs">
                            <div>
                                <label className="block font-semibold mb-1">Employee</label>
                                <select
                                    value={form.user_id}
                                    onChange={(e) => setForm({ ...form, user_id: e.target.value })}
                                    className="w-full rounded-xl border-slate-200"
                                    required
                                >
                                    <option value="">Select Employee</option>
                                    {employees.map((e) => (
                                        <option key={e.id} value={e.id}>{e.name} ({e.employee_code})</option>
                                    ))}
                                </select>
                            </div>
                            <div>
                                <label className="block font-semibold mb-1">Date</label>
                                <input
                                    type="date"
                                    value={form.attendance_date}
                                    onChange={(e) => setForm({ ...form, attendance_date: e.target.value })}
                                    className="w-full rounded-xl border-slate-200"
                                    required
                                />
                            </div>
                            <div className="grid grid-cols-2 gap-2">
                                <div>
                                    <label className="block font-semibold mb-1">Clock In</label>
                                    <input
                                        type="time"
                                        value={form.check_in}
                                        onChange={(e) => setForm({ ...form, check_in: e.target.value })}
                                        className="w-full rounded-xl border-slate-200"
                                        required
                                    />
                                </div>
                                <div>
                                    <label className="block font-semibold mb-1">Clock Out</label>
                                    <input
                                        type="time"
                                        value={form.check_out}
                                        onChange={(e) => setForm({ ...form, check_out: e.target.value })}
                                        className="w-full rounded-xl border-slate-200"
                                    />
                                </div>
                            </div>
                            <div>
                                <label className="block font-semibold mb-1">Status</label>
                                <select
                                    value={form.status}
                                    onChange={(e) => setForm({ ...form, status: e.target.value })}
                                    className="w-full rounded-xl border-slate-200"
                                >
                                    <option value="present">Present</option>
                                    <option value="late">Late</option>
                                    <option value="half-day">Half Day</option>
                                    <option value="absent">Absent</option>
                                </select>
                            </div>
                            <div className="flex justify-end space-x-2 pt-2">
                                <button
                                    type="button"
                                    onClick={() => setShowModal(false)}
                                    className="px-4 py-2 bg-slate-100 rounded-xl font-bold"
                                >
                                    Cancel
                                </button>
                                <button
                                    type="submit"
                                    className="px-4 py-2 bg-indigo-600 text-white rounded-xl font-bold"
                                >
                                    Save
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            )}
        </AuthenticatedLayout>
    );
}
