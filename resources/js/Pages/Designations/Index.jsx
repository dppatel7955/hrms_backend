import React, { useState } from 'react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, router } from '@inertiajs/react';
import { Briefcase, Trash2 } from 'lucide-react';

export default function Index({ designations }) {
    const [name, setName] = useState('');
    const [description, setDescription] = useState('');

    const handleSubmit = (e) => {
        e.preventDefault();
        router.post(route('designations.store'), { name, description }, {
            onSuccess: () => { setName(''); setDescription(''); }
        });
    };

    const handleDelete = (id) => {
        if (confirm('Delete designation?')) {
            router.delete(route('designations.destroy', id));
        }
    };

    return (
        <AuthenticatedLayout header="Designations Master Data">
            <Head title="Designations" />

            <div className="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div className="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs space-y-4">
                    <h3 className="font-bold text-slate-800 text-sm">Add New Designation</h3>
                    <form onSubmit={handleSubmit} className="space-y-3 text-xs">
                        <div>
                            <label className="block font-semibold mb-1">Designation Name *</label>
                            <input
                                type="text"
                                value={name}
                                onChange={(e) => setName(e.target.value)}
                                className="w-full rounded-xl border-slate-200"
                                required
                            />
                        </div>
                        <div>
                            <label className="block font-semibold mb-1">Description</label>
                            <textarea
                                value={description}
                                onChange={(e) => setDescription(e.target.value)}
                                className="w-full rounded-xl border-slate-200"
                                rows="3"
                            />
                        </div>
                        <button type="submit" className="w-full bg-indigo-600 text-white font-bold py-2.5 rounded-xl">
                            Save Designation
                        </button>
                    </form>
                </div>

                <div className="md:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
                    <table className="w-full text-left text-xs text-slate-600">
                        <thead className="bg-slate-50 border-b border-slate-200 font-semibold uppercase">
                            <tr>
                                <th className="p-4">Name</th>
                                <th className="p-4">Description</th>
                                <th className="p-4">Employees</th>
                                <th className="p-4 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody className="divide-y divide-slate-100 font-medium">
                            {designations.map((d) => (
                                <tr key={d.id} className="hover:bg-slate-50">
                                    <td className="p-4 font-bold text-slate-800">{d.name}</td>
                                    <td className="p-4">{d.description || '--'}</td>
                                    <td className="p-4 font-bold text-indigo-600">{d.users_count} employees</td>
                                    <td className="p-4 text-right">
                                        <button onClick={() => handleDelete(d.id)} className="text-rose-600 hover:bg-rose-50 p-1 rounded-lg">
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
