import React from 'react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, router } from '@inertiajs/react';
import { Clock, Calendar, CheckCircle2, AlertCircle } from 'lucide-react';

export default function MyAttendance({ attendances, stats, month, year }) {
    const handleMonthChange = (e) => {
        const selectedMonth = e.target.value;
        router.get(route('attendance.my'), { month: selectedMonth, year }, { preserveState: true });
    };

    return (
        <AuthenticatedLayout header="My Personal Attendance Log">
            <Head title="My Attendance" />

            <div className="space-y-6">
                {/* Stats Summary */}
                <div className="grid grid-cols-1 sm:grid-cols-4 gap-4">
                    <div className="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs">
                        <span className="text-xs text-slate-500 font-bold uppercase">Present Days</span>
                        <p className="text-2xl font-black text-emerald-600 mt-1">{stats.present}</p>
                    </div>
                    <div className="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs">
                        <span className="text-xs text-slate-500 font-bold uppercase">Late Arrivals</span>
                        <p className="text-2xl font-black text-amber-600 mt-1">{stats.late}</p>
                    </div>
                    <div className="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs">
                        <span className="text-xs text-slate-500 font-bold uppercase">Half Days</span>
                        <p className="text-2xl font-black text-purple-600 mt-1">{stats.half_day}</p>
                    </div>
                    <div className="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs">
                        <span className="text-xs text-slate-500 font-bold uppercase">Total Worked Hours</span>
                        <p className="text-2xl font-black text-indigo-600 mt-1">{stats.total_hours} hrs</p>
                    </div>
                </div>

                {/* Attendance Table */}
                <div className="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
                    <div className="p-4 border-b border-slate-100 flex justify-between items-center">
                        <h3 className="font-bold text-slate-800 text-sm">Monthly Attendance History</h3>
                        <select
                            value={month}
                            onChange={handleMonthChange}
                            className="text-xs border-slate-200 rounded-xl py-1.5 px-3"
                        >
                            {Array.from({ length: 12 }, (_, i) => i + 1).map((m) => (
                                <option key={m} value={m}>
                                    {new Date(0, m - 1).toLocaleString('default', { month: 'long' })}
                                </option>
                            ))}
                        </select>
                    </div>
                    <table className="w-full text-left text-xs text-slate-600">
                        <thead className="bg-slate-50 border-b border-slate-200 font-semibold text-slate-700 uppercase">
                            <tr>
                                <th className="p-4">Date</th>
                                <th className="p-4">Clock In</th>
                                <th className="p-4">Clock Out</th>
                                <th className="p-4">Working Hours</th>
                                <th className="p-4">Status</th>
                            </tr>
                        </thead>
                        <tbody className="divide-y divide-slate-100 font-medium">
                            {attendances.length > 0 ? (
                                attendances.map((att) => (
                                    <tr key={att.id} className="hover:bg-slate-50/80">
                                        <td className="p-4 font-mono font-bold text-slate-800">{att.attendance_date}</td>
                                        <td className="p-4">{att.check_in || '--'}</td>
                                        <td className="p-4">{att.check_out || '--'}</td>
                                        <td className="p-4 font-bold text-indigo-600">{att.working_hours || 0} hrs</td>
                                        <td className="p-4">
                                            <span className={`px-2.5 py-1 rounded-full text-[10px] font-bold uppercase ${
                                                att.status === 'present' ? 'bg-emerald-100 text-emerald-700' :
                                                att.status === 'late' ? 'bg-amber-100 text-amber-700' : 'bg-rose-100 text-rose-700'
                                            }`}>
                                                {att.status}
                                            </span>
                                        </td>
                                    </tr>
                                ))
                            ) : (
                                <tr>
                                    <td colSpan="5" className="p-8 text-center text-slate-400">No attendance records for this month.</td>
                                </tr>
                            )}
                        </tbody>
                    </table>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
