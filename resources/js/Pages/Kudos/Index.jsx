import React, { useState } from 'react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, router } from '@inertiajs/react';
import { Award, Send, Heart } from 'lucide-react';

export default function Index({ kudos, employees }) {
    const [receiverId, setReceiverId] = useState('');
    const [category, setCategory] = useState('Team Player');
    const [message, setMessage] = useState('');

    const handleSubmit = (e) => {
        e.preventDefault();
        router.post(route('kudos.store'), { receiver_id: receiverId, category, message }, {
            onSuccess: () => { setReceiverId(''); setMessage(''); }
        });
    };

    return (
        <AuthenticatedLayout header="Kudos & Social Recognition Wall">
            <Head title="Kudos Wall" />

            <div className="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div className="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs space-y-4">
                    <h3 className="font-bold text-slate-800 text-sm flex items-center space-x-2">
                        <Award className="w-5 h-5 text-amber-500" />
                        <span>Send Appreciation</span>
                    </h3>
                    <form onSubmit={handleSubmit} className="space-y-3 text-xs">
                        <div>
                            <label className="block font-semibold mb-1">Select Colleague *</label>
                            <select value={receiverId} onChange={(e) => setReceiverId(e.target.value)} className="w-full rounded-xl border-slate-200" required>
                                <option value="">Choose Employee</option>
                                {employees.map((e) => (
                                    <option key={e.id} value={e.id}>{e.name} ({e.employee_code})</option>
                                ))}
                            </select>
                        </div>
                        <div>
                            <label className="block font-semibold mb-1">Category</label>
                            <select value={category} onChange={(e) => setCategory(e.target.value)} className="w-full rounded-xl border-slate-200">
                                <option value="Team Player">🤝 Team Player</option>
                                <option value="Innovation Star">💡 Innovation Star</option>
                                <option value="Problem Solver">⚡ Problem Solver</option>
                                <option value="Above & Beyond">🚀 Above & Beyond</option>
                            </select>
                        </div>
                        <div>
                            <label className="block font-semibold mb-1">Message *</label>
                            <textarea
                                value={message}
                                onChange={(e) => setMessage(e.target.value)}
                                className="w-full rounded-xl border-slate-200"
                                rows="3"
                                placeholder="Thank them for their awesome work..."
                                required
                            />
                        </div>
                        <button type="submit" className="w-full bg-amber-500 hover:bg-amber-600 text-white font-bold py-2.5 rounded-xl flex items-center justify-center space-x-2">
                            <Send className="w-4 h-4" />
                            <span>Send Praise</span>
                        </button>
                    </form>
                </div>

                <div className="md:col-span-2 space-y-4">
                    {kudos.data.map((k) => (
                        <div key={k.id} className="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs flex items-start space-x-4">
                            <div className="w-10 h-10 rounded-full bg-amber-100 text-amber-700 font-bold flex items-center justify-center shrink-0">
                                <Heart className="w-5 h-5" />
                            </div>
                            <div className="space-y-1">
                                <div className="flex items-center space-x-2">
                                    <span className="font-bold text-slate-800 text-sm">{k.sender?.name}</span>
                                    <span className="text-xs text-slate-400">praised</span>
                                    <span className="font-bold text-indigo-600 text-sm">{k.receiver?.name}</span>
                                </div>
                                <span className="inline-block bg-amber-50 text-amber-800 text-[10px] font-bold px-2 py-0.5 rounded-full border border-amber-200">
                                    {k.category}
                                </span>
                                <p className="text-xs text-slate-600 mt-2">{k.message}</p>
                            </div>
                        </div>
                    ))}
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
