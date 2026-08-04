import React, { useState, useEffect } from 'react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, router } from '@inertiajs/react';
import { CircleDollarSign, Save } from 'lucide-react';

export default function Form({ employees }) {
    const [userId, setUserId] = useState('');
    const [salaryMonth, setSalaryMonth] = useState(new Date().toISOString().slice(0, 7));
    const [baseSalary, setBaseSalary] = useState(0);
    const [allowance, setAllowance] = useState(0);
    const [deduction, setDeduction] = useState(0);
    const [pf, setPf] = useState(0);
    const [esi, setEsi] = useState(0);
    const [tds, setTds] = useState(0);
    const [netSalary, setNetSalary] = useState(0);

    const handleEmployeeChange = (e) => {
        const id = e.target.value;
        setUserId(id);
        const emp = employees.find(x => x.id == id);
        if (emp && emp.salary) {
            setBaseSalary(parseFloat(emp.salary));
        }
    };

    useEffect(() => {
        const totalAdd = parseFloat(baseSalary || 0) + parseFloat(allowance || 0);
        const totalSub = parseFloat(deduction || 0) + parseFloat(pf || 0) + parseFloat(esi || 0) + parseFloat(tds || 0);
        setNetSalary(Math.max(0, totalAdd - totalSub));
    }, [baseSalary, allowance, deduction, pf, esi, tds]);

    const handleSubmit = (e) => {
        e.preventDefault();
        router.post(route('salary.store'), {
            user_id: userId,
            salary_month: salaryMonth,
            base_salary: baseSalary,
            allowance,
            deduction,
            pf_deduction: pf,
            esi_deduction: esi,
            tds_deduction: tds,
            net_salary: netSalary,
        });
    };

    return (
        <AuthenticatedLayout header="Generate Employee Payslip">
            <Head title="Generate Payslip" />

            <div className="max-w-2xl mx-auto bg-white p-6 rounded-2xl border border-slate-200 shadow-xs space-y-6">
                <h3 className="font-bold text-slate-800 text-base flex items-center space-x-2">
                    <CircleDollarSign className="w-5 h-5 text-emerald-600" />
                    <span>Payslip Details</span>
                </h3>

                <form onSubmit={handleSubmit} className="space-y-4 text-xs">
                    <div className="grid grid-cols-2 gap-4">
                        <div>
                            <label className="block font-semibold mb-1">Employee *</label>
                            <select value={userId} onChange={handleEmployeeChange} className="w-full rounded-xl border-slate-200" required>
                                <option value="">Select Employee</option>
                                {employees.map((e) => (
                                    <option key={e.id} value={e.id}>{e.name} ({e.employee_code})</option>
                                ))}
                            </select>
                        </div>
                        <div>
                            <label className="block font-semibold mb-1">Salary Month *</label>
                            <input
                                type="month"
                                value={salaryMonth}
                                onChange={(e) => setSalaryMonth(e.target.value)}
                                className="w-full rounded-xl border-slate-200"
                                required
                            />
                        </div>
                    </div>

                    <div className="grid grid-cols-2 gap-4">
                        <div>
                            <label className="block font-semibold mb-1">Base Salary (₹)</label>
                            <input
                                type="number"
                                value={baseSalary}
                                onChange={(e) => setBaseSalary(e.target.value)}
                                className="w-full rounded-xl border-slate-200 font-bold"
                                required
                            />
                        </div>
                        <div>
                            <label className="block font-semibold mb-1">Allowances (₹)</label>
                            <input
                                type="number"
                                value={allowance}
                                onChange={(e) => setAllowance(e.target.value)}
                                className="w-full rounded-xl border-slate-200"
                            />
                        </div>
                    </div>

                    <div className="grid grid-cols-3 gap-4">
                        <div>
                            <label className="block font-semibold mb-1">PF Deduction (₹)</label>
                            <input type="number" value={pf} onChange={(e) => setPf(e.target.value)} className="w-full rounded-xl border-slate-200" />
                        </div>
                        <div>
                            <label className="block font-semibold mb-1">ESI Deduction (₹)</label>
                            <input type="number" value={esi} onChange={(e) => setEsi(e.target.value)} className="w-full rounded-xl border-slate-200" />
                        </div>
                        <div>
                            <label className="block font-semibold mb-1">TDS Deduction (₹)</label>
                            <input type="number" value={tds} onChange={(e) => setTds(e.target.value)} className="w-full rounded-xl border-slate-200" />
                        </div>
                    </div>

                    <div className="p-4 bg-emerald-50 rounded-xl border border-emerald-200 flex justify-between items-center">
                        <span className="font-bold text-emerald-900 text-sm">Calculated Net Salary:</span>
                        <span className="font-black text-emerald-700 text-xl">₹{netSalary.toLocaleString('en-IN')}</span>
                    </div>

                    <button type="submit" className="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-3 rounded-xl shadow-md flex items-center justify-center space-x-2">
                        <Save className="w-4 h-4" />
                        <span>Save & Create Payslip</span>
                    </button>
                </form>
            </div>
        </AuthenticatedLayout>
    );
}
