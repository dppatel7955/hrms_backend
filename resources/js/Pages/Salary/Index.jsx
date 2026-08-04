import React from 'react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, Link, router } from '@inertiajs/react';
import { CircleDollarSign, Plus, Download, FileText, Trash2 } from 'lucide-react';

export default function Index({ salaries }) {
    const handleDelete = (id) => {
        if (confirm('Delete salary record?')) {
            router.delete(route('salary.destroy', id));
        }
    };

    return (
        <AuthenticatedLayout header="Payroll & Salary Payslip Management">
            <Head title="Payroll" />

            <div className="space-y-6">
                <div className="flex justify-between items-center">
                    <h2 className="text-xl font-bold text-slate-800 flex items-center space-x-2">
                        <CircleDollarSign className="w-5 h-5 text-emerald-600" />
                        <span>Payslips & Salary Structure</span>
                    </h2>
                    <Link
                        href={route('salary.create')}
                        className="bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold px-4 py-2.5 rounded-xl shadow-md flex items-center space-x-2"
                    >
                        <Plus className="w-4 h-4" />
                        <span>Generate Payslip</span>
                    </Link>
                </div>

                <div className="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
                    <table className="w-full text-left text-xs text-slate-600">
                        <thead className="bg-slate-50 border-b border-slate-200 font-semibold uppercase">
                            <tr>
                                <th className="p-4">Employee</th>
                                <th className="p-4">Month</th>
                                <th className="p-4">Base Salary</th>
                                <th className="p-4">Allowances</th>
                                <th className="p-4">Deductions</th>
                                <th className="p-4">Net Salary</th>
                                <th className="p-4 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody className="divide-y divide-slate-100 font-medium">
                            {salaries.data.length > 0 ? (
                                salaries.data.map((s) => (
                                    <tr key={s.id} className="hover:bg-slate-50">
                                        <td className="p-4 font-bold text-slate-800">{s.user?.name}</td>
                                        <td className="p-4 font-mono font-bold">{s.salary_month}</td>
                                        <td className="p-4">₹{numberFormat(s.base_salary)}</td>
                                        <td className="p-4 text-emerald-600">+₹{numberFormat(s.allowance)}</td>
                                        <td className="p-4 text-rose-600">-₹{numberFormat(s.deduction + s.pf_deduction + s.esi_deduction + s.tds_deduction)}</td>
                                        <td className="p-4 font-black text-emerald-700 text-sm">₹{numberFormat(s.net_salary)}</td>
                                        <td className="p-4 text-right space-x-2">
                                            <a
                                                href={route('salary.download', s.id)}
                                                target="_blank"
                                                rel="noreferrer"
                                                className="p-1.5 inline-block text-indigo-600 hover:bg-indigo-50 rounded-lg"
                                                title="Download PDF Payslip"
                                            >
                                                <Download className="w-4 h-4" />
                                            </a>
                                            <button onClick={() => handleDelete(s.id)} className="p-1.5 text-rose-600 hover:bg-rose-50 rounded-lg">
                                                <Trash2 className="w-4 h-4" />
                                            </button>
                                        </td>
                                    </tr>
                                ))
                            ) : (
                                <tr>
                                    <td colSpan="7" className="p-8 text-center text-slate-400">No payslips generated yet.</td>
                                </tr>
                            )}
                        </tbody>
                    </table>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}

function numberFormat(val) {
    return (parseFloat(val) || 0).toLocaleString('en-IN');
}
