import React, { useState } from 'react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, router } from '@inertiajs/react';
import { Plus, Trash2, Edit } from 'lucide-react';

export default function Types({ leaveTypes }) {
    const [name, setName] = useState('');
    const [code, setCode] = useState('');
    const [maxPerYear, setMaxPerYear] = useState('');

    const handleSubmit = (e) => {
        e.preventDefault();
        router.post(route('leave.types.store'), { name, code, max_per_year: maxPerYear }, {
            onSuccess: () => { setName(''); setCode(''); setMaxPerYear(''); }
        });
    };

    const handleDelete = (id) => {
        if (confirm('Delete leave type?')) {
            router.delete(route('leave.types.destroy', id));
        }
    };

    return (
        <AuthenticatedLayout header="Leave Types Configuration">
            <Head title="Leave Types" />

            <div className="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div className="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs space-y-4">
                    <h3 className="font-bold text-slate-800 text-sm">Add New Leave Type</h3>
                    <form onSubmit={handleSubmit} className="space-y-3 text-xs">
                        <div>
                            <label className="block font-semibold mb-1">Leave Name *</label>
                            <input
                                type="text"
                                value={name}
                                onChange={(e) => setName(e.target.value)}
                                className="w-full rounded-xl border-slate-200"
                                placeholder="Casual Leave"
                                required
                            />
                        </div>
                        <div>
                            <label className="block font-semibold mb-1">Code *</label>
                            <input
                                type="text"
                                value={code}
                                onChange={(e) => setCode(e.target.value)}
                                className="w-full rounded-xl border-slate-200 uppercase"
                                placeholder="CL"
                                required
                            />
                        </div>
                        <div>
                            <label className="block font-semibold mb-1">Max Days Per Year *</label>
                            <input
                                type="number"
                                value={maxPerYear}
                                onChange={(e) => setMaxPerYear(e.target.value)}
                                className="w-full rounded-xl border-slate-200"
                                placeholder="12"
                                required
                            />
                        </div>
                        <button type="submit" className="w-full bg-indigo-600 text-white font-bold py-2.5 rounded-xl shadow-xs">
                            Save Leave Type
                        </button>
                    </form>
                </div>

                <div className="md:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
                    <table className="w-full text-left text-xs text-slate-600">
                        <thead className="bg-slate-50 border-b border-slate-200 font-semibold uppercase">
                            <tr>
                                <th className="p-4">Name</th>
                                <th className="p-4">Code</th>
                                <th className="p-4">Max Days / Year</th>
                                <th className="p-4 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody className="divide-y divide-slate-100 font-medium">
                            {leaveTypes.map((t) => (
                                <tr key={t.id} className="hover:bg-slate-50">
                                    <td className="p-4 font-bold text-slate-800">{t.name}</td>
                                    <td className="p-4 font-mono uppercase bg-slate-100 px-2 py-0.5 rounded inline-block my-2">{t.code}</td>
                                    <td className="p-4 font-bold text-indigo-600">{t.max_per_year} days</td>
                                    <td className="p-4 text-right">
                                        <button onClick={() => handleDelete(t.id)} className="text-rose-600 hover:bg-rose-50 p-1 rounded-lg">
                                            <Trash2 className="w-4 h-4" />
                                        </button>
                                    </td>
                                </tr>
                            ))}
                        </tbody>
                    </table>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
