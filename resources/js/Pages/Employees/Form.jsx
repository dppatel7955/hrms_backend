import React from 'react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, useForm, Link } from '@inertiajs/react';
import { User, Save, ArrowLeft, Building2, Briefcase, DollarSign, Shield } from 'lucide-react';

export default function Form({ employee, departments, designations, shifts, managers, roles, nextEmployeeCode }) {
    const isEdit = !!employee;

    const { data, setData, post, put, processing, errors } = useForm({
        name: employee?.name || '',
        email: employee?.email || '',
        phone: employee?.phone || '',
        password: '',
        employee_code: employee?.employee_code || nextEmployeeCode || '',
        department_id: employee?.department_id || '',
        designation_id: employee?.designation_id || '',
        shift_id: employee?.shift_id || '',
        manager_id: employee?.manager_id || '',
        role: employee?.roles?.[0]?.name || 'employee',
        joining_date: employee?.joining_date || '',
        dob: employee?.dob || '',
        gender: employee?.gender || 'male',
        marital_status: employee?.marital_status || 'single',
        employment_type: employee?.employment_type || 'full-time',
        salary: employee?.salary || '',
        address: employee?.address || '',
        city: employee?.city || '',
        state: employee?.state || '',
        country: employee?.country || 'India',
        bank_name: employee?.bank_name || '',
        bank_account_number: employee?.bank_account_number || '',
        bank_ifsc: employee?.bank_ifsc || '',
        pan_number: employee?.pan_number || '',
        uan_number: employee?.uan_number || '',
        esi_number: employee?.esi_number || '',
        status: employee ? Boolean(employee.status) : true,
    });

    const handleSubmit = (e) => {
        e.preventDefault();
        if (isEdit) {
            put(route('employees.update', employee.id));
        } else {
            post(route('employees.store'));
        }
    };

    return (
        <AuthenticatedLayout header={isEdit ? `Edit Employee: ${employee.name}` : 'Add New Employee'}>
            <Head title={isEdit ? 'Edit Employee' : 'Add Employee'} />

            <div className="max-w-4xl mx-auto space-y-6">
                <div className="flex items-center justify-between">
                    <Link
                        href={route('employees.index')}
                        className="inline-flex items-center space-x-2 text-sm text-slate-600 hover:text-slate-900 font-medium"
                    >
                        <ArrowLeft className="w-4 h-4" />
                        <span>Back to Directory</span>
                    </Link>
                </div>

                <form onSubmit={handleSubmit} className="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-xs space-y-8">
                    {/* Basic Info */}
                    <div className="space-y-4">
                        <h3 className="text-base font-bold text-slate-800 border-b pb-2 flex items-center space-x-2">
                            <User className="w-5 h-5 text-indigo-600" />
                            <span>Personal Information</span>
                        </h3>
                        <div className="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                            <div>
                                <label className="block font-semibold text-slate-700 mb-1">Full Name *</label>
                                <input
                                    type="text"
                                    value={data.name}
                                    onChange={e => setData('name', e.target.value)}
                                    className="w-full rounded-xl border-slate-200 focus:ring-indigo-500 focus:border-indigo-500 text-xs"
                                    required
                                />
                                {errors.name && <p className="text-rose-500 text-[11px] mt-1">{errors.name}</p>}
                            </div>

                            <div>
                                <label className="block font-semibold text-slate-700 mb-1">Email Address *</label>
                                <input
                                    type="email"
                                    value={data.email}
                                    onChange={e => setData('email', e.target.value)}
                                    className="w-full rounded-xl border-slate-200 focus:ring-indigo-500 focus:border-indigo-500 text-xs"
                                    required
                                />
                                {errors.email && <p className="text-rose-500 text-[11px] mt-1">{errors.email}</p>}
                            </div>

                            <div>
                                <label className="block font-semibold text-slate-700 mb-1">Phone Number</label>
                                <input
                                    type="text"
                                    value={data.phone}
                                    onChange={e => setData('phone', e.target.value)}
                                    className="w-full rounded-xl border-slate-200 focus:ring-indigo-500 focus:border-indigo-500 text-xs"
                                />
                            </div>

                            <div>
                                <label className="block font-semibold text-slate-700 mb-1">
                                    Password {isEdit ? '(Leave empty to keep existing)' : '*'}
                                </label>
                                <input
                                    type="password"
                                    value={data.password}
                                    onChange={e => setData('password', e.target.value)}
                                    className="w-full rounded-xl border-slate-200 focus:ring-indigo-500 focus:border-indigo-500 text-xs"
                                    required={!isEdit}
                                />
                            </div>
                        </div>
                    </div>

                    {/* Employment & Organization */}
                    <div className="space-y-4">
                        <h3 className="text-base font-bold text-slate-800 border-b pb-2 flex items-center space-x-2">
                            <Building2 className="w-5 h-5 text-indigo-600" />
                            <span>Employment & Organization</span>
                        </h3>
                        <div className="grid grid-cols-1 sm:grid-cols-3 gap-4 text-xs">
                            <div>
                                <label className="block font-semibold text-slate-700 mb-1">Employee Code</label>
                                <input
                                    type="text"
                                    value={data.employee_code}
                                    onChange={e => setData('employee_code', e.target.value)}
                                    className="w-full rounded-xl border-slate-200 bg-slate-50 text-xs font-mono font-bold"
                                    readOnly={isEdit}
                                />
                            </div>

                            <div>
                                <label className="block font-semibold text-slate-700 mb-1">Department</label>
                                <select
                                    value={data.department_id}
                                    onChange={e => setData('department_id', e.target.value)}
                                    className="w-full rounded-xl border-slate-200 text-xs"
                                >
                                    <option value="">Select Department</option>
                                    {departments.map(d => (
                                        <option key={d.id} value={d.id}>{d.name}</option>
                                    ))}
                                </select>
                            </div>

                            <div>
                                <label className="block font-semibold text-slate-700 mb-1">Designation</label>
                                <select
                                    value={data.designation_id}
                                    onChange={e => setData('designation_id', e.target.value)}
                                    className="w-full rounded-xl border-slate-200 text-xs"
                                >
                                    <option value="">Select Designation</option>
                                    {designations.map(d => (
                                        <option key={d.id} value={d.id}>{d.name}</option>
                                    ))}
                                </select>
                            </div>

                            <div>
                                <label className="block font-semibold text-slate-700 mb-1">Work Shift</label>
                                <select
                                    value={data.shift_id}
                                    onChange={e => setData('shift_id', e.target.value)}
                                    className="w-full rounded-xl border-slate-200 text-xs"
                                >
                                    <option value="">Select Shift</option>
                                    {shifts.map(s => (
                                        <option key={s.id} value={s.id}>{s.name} ({s.start_time} - {s.end_time})</option>
                                    ))}
                                </select>
                            </div>

                            <div>
                                <label className="block font-semibold text-slate-700 mb-1">Reporting Manager</label>
                                <select
                                    value={data.manager_id}
                                    onChange={e => setData('manager_id', e.target.value)}
                                    className="w-full rounded-xl border-slate-200 text-xs"
                                >
                                    <option value="">Select Manager</option>
                                    {managers.map(m => (
                                        <option key={m.id} value={m.id}>{m.name} ({m.employee_code})</option>
                                    ))}
                                </select>
                            </div>

                            <div>
                                <label className="block font-semibold text-slate-700 mb-1">Role / Access Level</label>
                                <select
                                    value={data.role}
                                    onChange={e => setData('role', e.target.value)}
                                    className="w-full rounded-xl border-slate-200 text-xs font-semibold text-indigo-700"
                                >
                                    {roles.map(r => (
                                        <option key={r.id} value={r.name}>{r.name.toUpperCase()}</option>
                                    ))}
                                </select>
                            </div>
                        </div>
                    </div>

                    {/* Payroll & Banking */}
                    <div className="space-y-4">
                        <h3 className="text-base font-bold text-slate-800 border-b pb-2 flex items-center space-x-2">
                            <DollarSign className="w-5 h-5 text-emerald-600" />
                            <span>Salary & Payroll Banking</span>
                        </h3>
                        <div className="grid grid-cols-1 sm:grid-cols-3 gap-4 text-xs">
                            <div>
                                <label className="block font-semibold text-slate-700 mb-1">Monthly Salary (₹)</label>
                                <input
                                    type="number"
                                    value={data.salary}
                                    onChange={e => setData('salary', e.target.value)}
                                    className="w-full rounded-xl border-slate-200 text-xs"
                                    placeholder="e.g. 50000"
                                />
                            </div>

                            <div>
                                <label className="block font-semibold text-slate-700 mb-1">Bank Name</label>
                                <input
                                    type="text"
                                    value={data.bank_name}
                                    onChange={e => setData('bank_name', e.target.value)}
                                    className="w-full rounded-xl border-slate-200 text-xs"
                                />
                            </div>

                            <div>
                                <label className="block font-semibold text-slate-700 mb-1">Bank Account Number</label>
                                <input
                                    type="text"
                                    value={data.bank_account_number}
                                    onChange={e => setData('bank_account_number', e.target.value)}
                                    className="w-full rounded-xl border-slate-200 text-xs font-mono"
                                />
                            </div>
                        </div>
                    </div>

                    {/* Submit Button */}
                    <div className="pt-4 flex justify-end">
                        <button
                            type="submit"
                            disabled={processing}
                            className="bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-sm px-6 py-3 rounded-xl shadow-md shadow-indigo-600/30 transition-all flex items-center space-x-2 disabled:opacity-50"
                        >
                            <Save className="w-4 h-4" />
                            <span>{isEdit ? 'Update Employee' : 'Save Employee'}</span>
                        </button>
                    </div>
                </form>
            </div>
        </AuthenticatedLayout>
    );
}
