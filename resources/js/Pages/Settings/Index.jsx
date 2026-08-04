import React, { useState } from 'react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, router } from '@inertiajs/react';
import { Settings, Save } from 'lucide-react';

export default function Index({ settings }) {
    const [form, setForm] = useState({
        company_name: settings.company_name || 'Acme HR Solutions',
        company_email: settings.company_email || 'hr@acme.com',
        geofencing_enabled: settings.geofencing_enabled || '0',
        office_latitude: settings.office_latitude || '19.0760',
        office_longitude: settings.office_longitude || '72.8777',
        office_radius: settings.office_radius || '100',
    });

    const handleSubmit = (e) => {
        e.preventDefault();
        router.post(route('settings.update'), form);
    };

    return (
        <AuthenticatedLayout header="System Configuration Settings">
            <Head title="Settings" />

            <div className="max-w-2xl mx-auto bg-white p-6 rounded-2xl border border-slate-200 shadow-xs space-y-6">
                <h3 className="font-bold text-slate-800 text-base flex items-center space-x-2">
                    <Settings className="w-5 h-5 text-indigo-600" />
                    <span>Company & Geo-Fencing Settings</span>
                </h3>

                <form onSubmit={handleSubmit} className="space-y-4 text-xs">
                    <div>
                        <label className="block font-semibold mb-1">Company Name</label>
                        <input
                            type="text"
                            value={form.company_name}
                            onChange={(e) => setForm({ ...form, company_name: e.target.value })}
                            className="w-full rounded-xl border-slate-200"
                        />
                    </div>
                    <div>
                        <label className="block font-semibold mb-1">Company HR Email</label>
                        <input
                            type="email"
                            value={form.company_email}
                            onChange={(e) => setForm({ ...form, company_email: e.target.value })}
                            className="w-full rounded-xl border-slate-200"
                        />
                    </div>

                    <div className="border-t pt-4 space-y-3">
                        <h4 className="font-bold text-slate-800">Attendance Geo-Fencing Configuration</h4>
                        <div className="flex items-center space-x-2">
                            <input
                                type="checkbox"
                                checked={form.geofencing_enabled === '1'}
                                onChange={(e) => setForm({ ...form, geofencing_enabled: e.target.checked ? '1' : '0' })}
                                className="rounded text-indigo-600"
                            />
                            <span className="font-semibold text-slate-700">Enable Office Radius Geo-Fencing Check-in</span>
                        </div>

                        <div className="grid grid-cols-3 gap-2">
                            <div>
                                <label className="block font-semibold mb-1">Office Latitude</label>
                                <input
                                    type="text"
                                    value={form.office_latitude}
                                    onChange={(e) => setForm({ ...form, office_latitude: e.target.value })}
                                    className="w-full rounded-xl border-slate-200 font-mono"
                                />
                            </div>
                            <div>
                                <label className="block font-semibold mb-1">Office Longitude</label>
                                <input
                                    type="text"
                                    value={form.office_longitude}
                                    onChange={(e) => setForm({ ...form, office_longitude: e.target.value })}
                                    className="w-full rounded-xl border-slate-200 font-mono"
                                />
                            </div>
                            <div>
                                <label className="block font-semibold mb-1">Allowed Radius (meters)</label>
                                <input
                                    type="number"
                                    value={form.office_radius}
                                    onChange={(e) => setForm({ ...form, office_radius: e.target.value })}
                                    className="w-full rounded-xl border-slate-200"
                                />
                            </div>
                        </div>
                    </div>

                    <button type="submit" className="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 rounded-xl shadow-md flex items-center justify-center space-x-2">
                        <Save className="w-4 h-4" />
                        <span>Save System Settings</span>
                    </button>
                </form>
            </div>
        </AuthenticatedLayout>
    );
}
