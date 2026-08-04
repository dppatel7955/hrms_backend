import React from 'react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head } from '@inertiajs/react';
import { Activity } from 'lucide-react';

export default function Index({ activities }) {
    return (
        <AuthenticatedLayout header="Audit Log Activity Trail">
            <Head title="Activity Log" />

            <div className="space-y-6">
                <div className="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
                    <table className="w-full text-left text-xs text-slate-600">
                        <thead className="bg-slate-50 border-b border-slate-200 font-semibold uppercase">
                            <tr>
                                <th className="p-4">User</th>
                                <th className="p-4">Event</th>
                                <th className="p-4">Description</th>
                                <th className="p-4">Time</th>
                            </tr>
                        </thead>
                        <tbody className="divide-y divide-slate-100 font-medium">
                            {activities.data.length > 0 ? (
                                activities.data.map((act) => (
                                    <tr key={act.id} className="hover:bg-slate-50">
                                        <td className="p-4 font-bold text-slate-800">{act.causer?.name || 'System'}</td>
                                        <td className="p-4 uppercase font-bold text-indigo-600">{act.event || act.log_name}</td>
                                        <td className="p-4">{act.description}</td>
                                        <td className="p-4 font-mono text-slate-400">{new Date(act.created_at).toLocaleString()}</td>
                                    </tr>
                                ))
                            ) : (
                                <tr>
                                    <td colSpan="4" className="p-8 text-center text-slate-400">No activity logs recorded.</td>
                                </tr>
                            )}
                        </tbody>
                    </table>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
