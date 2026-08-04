import React, { useState } from 'react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, router } from '@inertiajs/react';
import { CalendarDays, Filter, CheckCircle, XCircle, Clock } from 'lucide-react';

export default function Requests({ requests, filters, leaveTypes, departments }) {
    const [search, setSearch] = useState(filters.search || '');
    const [status, setStatus] = useState(filters.status || '');
    const [leaveType, setLeaveType] = useState(filters.leave_type || '');

    const handleFilter = (e) => {
        e.preventDefault();
        router.get(route('leave.requests'), { search, status, leave_type: leaveType }, { preserveState: true });
    };

    const handleApprove = (id) => {
        if (confirm('Approve this leave request?')) {
            router.post(route('leave.approve', id));
        }
    };

    const handleReject = (id) => {
        if (confirm('Reject this leave request?')) {
            router.post(route('leave.reject', id));
        }
    };

    return (
        <AuthenticatedLayout header="Employee Leave Approvals">
            <Head title="Leave Requests" />

            <div className="space-y-6">
                <form onSubmit={handleFilter} className="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs grid grid-cols-1 sm:grid-cols-4 gap-4 text-xs">
                    <input
                        type="text"
                        placeholder="Search employee name..."
                        value={search}
                        onChange={(e) => setSearch(e.target.value)}
                        className="rounded-xl border-slate-200"
                    />

                    <select value={status} onChange={(e) => setStatus(e.target.value)} className="rounded-xl border-slate-200">
                        <option value="">All Statuses</option>
                        <option value="pending">Pending</option>
                        <option value="approved">Approved</option>
                        <option value="rejected">Rejected</option>
                    </select>

                    <select value={leaveType} onChange={(e) => setLeaveType(e.target.value)} className="rounded-xl border-slate-200">
                        <option value="">All Leave Types</option>
                        {leaveTypes.map((t) => (
                            <option key={t.id} value={t.id}>{t.name}</option>
                        ))}
                    </select>

                    <button type="submit" className="bg-slate-900 text-white font-bold rounded-xl py-2 px-4 flex items-center justify-center space-x-2">
                        <Filter className="w-3.5 h-3.5" />
                        <span>Filter</span>
                    </button>
                </form>

                <div className="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
                    <table className="w-full text-left text-xs text-slate-600">
                        <thead className="bg-slate-50 border-b border-slate-200 font-semibold text-slate-700 uppercase">
                            <tr>
                                <th className="p-4">Employee</th>
                                <th className="p-4">Leave Type</th>
                                <th className="p-4">Dates</th>
                                <th className="p-4">Days</th>
                                <th className="p-4">Reason</th>
                                <th className="p-4">Status</th>
                                <th className="p-4 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody className="divide-y divide-slate-100 font-medium">
                            {requests.data.length > 0 ? (
                                requests.data.map((req) => (
                                    <tr key={req.id} className="hover:bg-slate-50/80">
                                        <td className="p-4">
                                            <div className="font-bold text-slate-800">{req.user?.name}</div>
                                            <div className="text-[11px] text-slate-400">{req.user?.department?.name}</div>
                                        </td>
                                        <td className="p-4 font-bold text-indigo-700">{req.leave_type?.name}</td>
                                        <td className="p-4 font-mono">{req.from_date} to {req.to_date}</td>
                                        <td className="p-4 font-bold text-slate-800">{req.total_days} days</td>
                                        <td className="p-4 max-w-xs truncate">{req.reason}</td>
                                        <td className="p-4">
                                            <span className={`px-2 py-0.5 rounded-full text-[10px] font-bold uppercase ${
                                                req.status === 'approved' ? 'bg-emerald-100 text-emerald-700' :
                                                req.status === 'rejected' ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-700'
                                            }`}>
                                                {req.status}
                                            </span>
                                        </td>
                                        <td className="p-4 text-right space-x-2">
                                            {req.status === 'pending' && (
                                                <>
                                                    <button
                                                        onClick={() => handleApprove(req.id)}
                                                        className="px-2.5 py-1 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-[11px] font-bold shadow-xs"
                                                    >
                                                        Approve
                                                    </button>
                                                    <button
                                                        onClick={() => handleReject(req.id)}
                                                        className="px-2.5 py-1 bg-rose-600 hover:bg-rose-700 text-white rounded-lg text-[11px] font-bold shadow-xs"
                                                    >
                                                        Reject
                                                    </button>
                                                </>
                                            )}
                                        </td>
                                    </tr>
                                ))
                            ) : (
                                <tr>
                                    <td colSpan="7" className="p-8 text-center text-slate-400">No leave requests found.</td>
                                </tr>
                            )}
                        </tbody>
                    </table>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
