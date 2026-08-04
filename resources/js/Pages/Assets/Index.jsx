import React, { useState } from 'react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, router } from '@inertiajs/react';
import { HardDrive, Plus, Trash2, UserCheck } from 'lucide-react';

export default function Index({ assets, employees }) {
    const [name, setName] = useState('');
    const [code, setCode] = useState('');
    const [category, setCategory] = useState('laptop');

    const handleSubmit = (e) => {
        e.preventDefault();
        router.post(route('assets.store'), { name, asset_code: code, category, status: 'available' }, {
            onSuccess: () => { setName(''); setCode(''); }
        });
    };

    const handleDelete = (id) => {
        if (confirm('Delete asset?')) {
            router.delete(route('assets.destroy', id));
        }
    };

    return (
        <AuthenticatedLayout header="Company Assets Register">
            <Head title="Assets" />

            <div className="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div className="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs space-y-4">
                    <h3 className="font-bold text-slate-800 text-sm">Add New Asset</h3>
                    <form onSubmit={handleSubmit} className="space-y-3 text-xs">
                        <div>
                            <label className="block font-semibold mb-1">Asset Name *</label>
                            <input
                                type="text"
                                value={name}
                                onChange={(e) => setName(e.target.value)}
                                className="w-full rounded-xl border-slate-200"
                                required
                            />
                        </div>
                        <div>
                            <label className="block font-semibold mb-1">Asset Tag Code *</label>
                            <input
                                type="text"
                                value={code}
                                onChange={(e) => setCode(e.target.value)}
                                className="w-full rounded-xl border-slate-200 uppercase"
                                required
                            />
                        </div>
                        <div>
                            <label className="block font-semibold mb-1">Category</label>
                            <select value={category} onChange={(e) => setCategory(e.target.value)} className="w-full rounded-xl border-slate-200">
                                <option value="laptop">Laptop / PC</option>
                                <option value="mobile">Mobile Phone</option>
                                <option value="furniture">Desk / Furniture</option>
                                <option value="accessory">Accessory</option>
                            </select>
                        </div>
                        <button type="submit" className="w-full bg-indigo-600 text-white font-bold py-2.5 rounded-xl">
                            Save Asset
                        </button>
                    </form>
                </div>

                <div className="md:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
                    <table className="w-full text-left text-xs text-slate-600">
                        <thead className="bg-slate-50 border-b border-slate-200 font-semibold uppercase">
                            <tr>
                                <th className="p-4">Asset</th>
                                <th className="p-4">Code</th>
                                <th className="p-4">Category</th>
                                <th className="p-4">Status</th>
                                <th className="p-4 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody className="divide-y divide-slate-100 font-medium">
                            {assets.data.map((a) => (
                                <tr key={a.id} className="hover:bg-slate-50">
                                    <td className="p-4 font-bold text-slate-800">{a.name}</td>
                                    <td className="p-4 font-mono font-bold">{a.asset_code}</td>
                                    <td className="p-4 capitalize">{a.category}</td>
                                    <td className="p-4">
                                        <span className={`px-2 py-0.5 rounded-full text-[10px] font-bold uppercase ${
                                            a.status === 'available' ? 'bg-emerald-100 text-emerald-700' : 'bg-purple-100 text-purple-700'
                                        }`}>
                                            {a.status}
                                        </span>
                                    </td>
                                    <td className="p-4 text-right">
                                        <button onClick={() => handleDelete(a.id)} className="text-rose-600 hover:bg-rose-50 p-1 rounded-lg">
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
