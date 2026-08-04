import React, { useState } from 'react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, router } from '@inertiajs/react';
import { CalendarDays, Send, Clock, AlertCircle } from 'lucide-react';

export default function Apply({ leaveTypes, balances, myRequests }) {
    const [form, setForm] = useState({
        leave_type_id: leaveTypes[0]?.id || '',
        from_date: '',
        to_date: '',
        reason: '',
    });

    const handleSubmit = (e) => {
        e.preventDefault();
        router.post(route('leave.store'), form, {
            onSuccess: () => setForm({ leave_type_id: leaveTypes[0]?.id || '', from_date: '', to_date: '', reason: '' })
        });
    };

    return (
        <AuthenticatedLayout header="Apply for Leave">
            <Head title="Apply Leave" />

            <div className="grid grid-cols-1 lg:grid-cols-3 gap-6">
                {/* Leave Application Form */}
                <div className="lg:col-span-1 bg-white p-6 rounded-2xl border border-slate-200 shadow-xs space-y-4">
                    <h3 className="font-bold text-slate-800 text-base flex items-center space-x-2">
                        <CalendarDays className="w-5 h-5 text-indigo-600" />
                        <span>Request Time Off</span>
                    </h3>

                    <form onSubmit={handleSubmit} className="space-y-4 text-xs">
                        <div>
                            <label className="block font-semibold mb-1">Leave Type *</label>
                            <select
                                value={form.leave_type_id}
                                onChange={(e) => setForm({ ...form, leave_type_id: e.target.value })}
                                className="w-full rounded-xl border-slate-200"
                                required
                            >
                                {leaveTypes.map((t) => (
                                    <option key={t.id} value={t.id}>{t.name} (Max: {t.max_per_year}/yr)</option>
                                ))}
                            </select>
                        </div>

                        <div>
                            <label className="block font-semibold mb-1">From Date *</label>
                            <input
                                type="date"
                                value={form.from_date}
                                onChange={(e) => setForm({ ...form, from_date: e.target.value })}
                                className="w-full rounded-xl border-slate-200"
                                required
                            />
                        </div>

                        <div>
                            <label className="block font-semibold mb-1">To Date *</label>
                            <input
                                type="date"
                                value={form.to_date}
                                onChange={(e) => setForm({ ...form, to_date: e.target.value })}
                                className="w-full rounded-xl border-slate-200"
                                required
                            />
                        </div>

                        <div>
                            <label className="block font-semibold mb-1">Reason *</label>
                            <textarea
                                value={form.reason}
                                onChange={(e) => setForm({ ...form, reason: e.target.value })}
                                rows="3"
                                className="w-full rounded-xl border-slate-200"
                                placeholder="State reason for absence..."
                                required
                            />
                        </div>

                        <button
                            type="submit"
                            className="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 rounded-xl shadow-md flex items-center justify-center space-x-2"
                        >
                            <Send className="w-4 h-4" />
                            <span>Submit Leave Request</span>
                        </button>
                    </form>
                </div>

                {/* History Table */}
                <div className="lg:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
                    <div className="p-4 border-b border-slate-100 font-bold text-slate-800 text-sm">
                        My Recent Leave History
                    </div>
                    <table className="w-full text-left text-xs text-slate-600">
                        <thead className="bg-slate-50 border-b border-slate-200 font-semibold uppercase">
                            <tr>
                                <th className="p-4">Type</th>
                                <th className="p-4">Dates</th>
                                <th className="p-4">Total</th>
                                <th className="p-4">Status</th>
                            </tr>
                        </thead>
                        <tbody className="divide-y divide-slate-100 font-medium">
                            {myRequests.data.length > 0 ? (
                                myRequests.data.map((req) => (
                                    <tr key={req.id} className="hover:bg-slate-50/80">
                                        <td className="p-4 font-bold text-indigo-700">{req.leave_type?.name}</td>
                                        <td className="p-4 font-mono">{req.from_date} to {req.to_date}</td>
                                        <td className="p-4 font-bold">{req.total_days} days</td>
                                        <td className="p-4">
                                            <span className={`px-2 py-0.5 rounded-full text-[10px] font-bold uppercase ${
                                                req.status === 'approved' ? 'bg-emerald-100 text-emerald-700' :
                                                req.status === 'rejected' ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-700'
                                            }`}>
                                                {req.status}
                                            </span>
                                        </td>
                                    </tr>
                                ))
                            ) : (
                                <tr>
                                    <td colSpan="4" className="p-8 text-center text-slate-400">No leave requests submitted yet.</td>
                                </tr>
                            )}
                        </tbody>
                    </table>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
