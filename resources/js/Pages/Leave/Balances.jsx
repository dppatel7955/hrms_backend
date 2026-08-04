import React from 'react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, router } from '@inertiajs/react';
import { CalendarDays } from 'lucide-react';

export default function Balances({ users, year, leaveTypes }) {
    return (
        <AuthenticatedLayout header="Employee Leave Balances">
            <Head title="Leave Balances" />

            <div className="space-y-6">
                <div className="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs flex justify-between items-center text-xs">
                    <h3 className="font-bold text-slate-800">Leave Balance Matrix ({year})</h3>
                </div>

                <div className="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
                    <table className="w-full text-left text-xs text-slate-600">
                        <thead className="bg-slate-50 border-b border-slate-200 font-semibold text-slate-700 uppercase">
                            <tr>
                                <th className="p-4">Employee</th>
                                {leaveTypes.map((t) => (
                                    <th key={t.id} className="p-4">{t.name}</th>
                                ))}
                            </tr>
                        </thead>
                        <tbody className="divide-y divide-slate-100 font-medium">
                            {users.data.map((u) => (
                                <tr key={u.id} className="hover:bg-slate-50">
                                    <td className="p-4">
                                        <div className="font-bold text-slate-800">{u.name}</div>
                                        <div className="text-[11px] text-slate-400">{u.employee_code}</div>
                                    </td>
                                    {leaveTypes.map((t) => {
                                        const bal = u.leave_balances?.find((b) => b.leave_type_id === t.id);
                                        return (
                                            <td key={t.id} className="p-4 font-mono font-bold text-indigo-600">
                                                {bal ? bal.balance : '--'} / {t.max_per_year}
                                            </td>
                                        );
                                    })}
                                </tr>
                            ))}
                        </tbody>
                    </table>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
