import React from 'react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, router } from '@inertiajs/react';
import { Timer, CheckCircle, XCircle } from 'lucide-react';

export default function Index({ requests }) {
    const handleApprove = (id) => {
        router.post(route('overtime.approve', id));
    };

    const handleReject = (id) => {
        router.post(route('overtime.reject', id));
    };

    return (
        <AuthenticatedLayout header="Overtime Request Manager">
            <Head title="Overtime Requests" />

            <div className="space-y-6">
                <div className="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
                    <table className="w-full text-left text-xs text-slate-600">
                        <thead className="bg-slate-50 border-b border-slate-200 font-semibold uppercase">
                            <tr>
                                <th className="p-4">Employee</th>
                                <th className="p-4">Date</th>
                                <th className="p-4">Hours</th>
                                <th className="p-4">Reason</th>
                                <th className="p-4">Status</th>
                                <th className="p-4 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody className="divide-y divide-slate-100 font-medium">
                            {requests.data.length > 0 ? (
                                requests.data.map((req) => (
                                    <tr key={req.id} className="hover:bg-slate-50">
                                        <td className="p-4 font-bold text-slate-800">{req.user?.name}</td>
                                        <td className="p-4 font-mono">{req.overtime_date}</td>
                                        <td className="p-4 font-bold text-purple-600">{req.hours} hrs</td>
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
                                                    <button onClick={() => handleApprove(req.id)} className="px-2.5 py-1 bg-emerald-600 text-white rounded-lg font-bold">Approve</button>
                                                    <button onClick={() => handleReject(req.id)} className="px-2.5 py-1 bg-rose-600 text-white rounded-lg font-bold">Reject</button>
                                                </>
                                            )}
                                        </td>
                                    </tr>
                                ))
                            ) : (
                                <tr>
                                    <td colSpan="6" className="p-8 text-center text-slate-400">No overtime requests.</td>
                                </tr>
                            )}
                        </tbody>
                    </table>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
