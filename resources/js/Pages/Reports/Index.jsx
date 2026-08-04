import React from 'react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, router } from '@inertiajs/react';
import { FileText, Users, Clock, Calendar, CircleDollarSign } from 'lucide-react';

export default function Index({ month, year, summary }) {
    const handleMonthChange = (e) => {
        router.get(route('reports.index'), { month: e.target.value, year }, { preserveState: true });
    };

    return (
        <AuthenticatedLayout header="HR Management Reports & Analytics">
            <Head title="Reports" />

            <div className="space-y-6">
                <div className="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs flex justify-between items-center text-xs">
                    <h3 className="font-bold text-slate-800 text-sm">Monthly HR Summary Report</h3>
                    <select value={month} onChange={handleMonthChange} className="rounded-xl border-slate-200 py-1.5">
                        {Array.from({ length: 12 }, (_, i) => i + 1).map((m) => (
                            <option key={m} value={m}>{new Date(0, m - 1).toLocaleString('default', { month: 'long' })}</option>
                        ))}
                    </select>
                </div>

                <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                    <div className="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs">
                        <span className="text-slate-500 text-xs font-bold uppercase">Total Workforce</span>
                        <p className="text-3xl font-black text-slate-800 mt-2">{summary.totalEmployees}</p>
                    </div>
                    <div className="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs">
                        <span className="text-slate-500 text-xs font-bold uppercase">Attendance Logs</span>
                        <p className="text-3xl font-black text-indigo-600 mt-2">{summary.totalAttendance}</p>
                    </div>
                    <div className="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs">
                        <span className="text-slate-500 text-xs font-bold uppercase">Leave Days Taken</span>
                        <p className="text-3xl font-black text-amber-600 mt-2">{summary.totalLeaves}</p>
                    </div>
                    <div className="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs">
                        <span className="text-slate-500 text-xs font-bold uppercase">Monthly Payroll</span>
                        <p className="text-3xl font-black text-emerald-600 mt-2">₹{(summary.totalPayroll || 0).toLocaleString('en-IN')}</p>
                    </div>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
