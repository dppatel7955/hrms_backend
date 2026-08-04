import React, { useState } from 'react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, router } from '@inertiajs/react';
import { Palmtree, Plus, Trash2 } from 'lucide-react';

export default function Index({ holidays, year }) {
    const [name, setName] = useState('');
    const [date, setDate] = useState('');
    const [type, setType] = useState('public');

    const handleSubmit = (e) => {
        e.preventDefault();
        router.post(route('holidays.store'), { name, holiday_date: date, type }, {
            onSuccess: () => { setName(''); setDate(''); }
        });
    };

    const handleDelete = (id) => {
        if (confirm('Delete holiday?')) {
            router.delete(route('holidays.destroy', id));
        }
    };

    return (
        <AuthenticatedLayout header="Public & Company Holidays Calendar">
            <Head title="Holidays" />

            <div className="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div className="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs space-y-4">
                    <h3 className="font-bold text-slate-800 text-sm">Add New Holiday</h3>
                    <form onSubmit={handleSubmit} className="space-y-3 text-xs">
                        <div>
                            <label className="block font-semibold mb-1">Holiday Name *</label>
                            <input
                                type="text"
                                value={name}
                                onChange={(e) => setName(e.target.value)}
                                className="w-full rounded-xl border-slate-200"
                                required
                            />
                        </div>
                        <div>
                            <label className="block font-semibold mb-1">Holiday Date *</label>
                            <input
                                type="date"
                                value={date}
                                onChange={(e) => setDate(e.target.value)}
                                className="w-full rounded-xl border-slate-200"
                                required
                            />
                        </div>
                        <div>
                            <label className="block font-semibold mb-1">Category</label>
                            <select value={type} onChange={(e) => setType(e.target.value)} className="w-full rounded-xl border-slate-200">
                                <option value="public">National / Public Holiday</option>
                                <option value="company">Company Festival Holiday</option>
                                <option value="restricted">Restricted Holiday</option>
                            </select>
                        </div>
                        <button type="submit" className="w-full bg-indigo-600 text-white font-bold py-2.5 rounded-xl">
                            Save Holiday
                        </button>
                    </form>
                </div>

                <div className="md:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
                    <table className="w-full text-left text-xs text-slate-600">
                        <thead className="bg-slate-50 border-b border-slate-200 font-semibold uppercase">
                            <tr>
                                <th className="p-4">Holiday</th>
                                <th className="p-4">Date</th>
                                <th className="p-4">Category</th>
                                <th className="p-4 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody className="divide-y divide-slate-100 font-medium">
                            {holidays.map((h) => (
                                <tr key={h.id} className="hover:bg-slate-50">
                                    <td className="p-4 font-bold text-slate-800">{h.name}</td>
                                    <td className="p-4 font-mono font-bold text-indigo-600">{h.holiday_date}</td>
                                    <td className="p-4 font-semibold capitalize text-slate-500">{h.type || 'public'}</td>
                                    <td className="p-4 text-right">
                                        <button onClick={() => handleDelete(h.id)} className="text-rose-600 hover:bg-rose-50 p-1 rounded-lg">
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
