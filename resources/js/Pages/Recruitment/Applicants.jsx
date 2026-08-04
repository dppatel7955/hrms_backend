import React from 'react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, router } from '@inertiajs/react';
import { UserCheck } from 'lucide-react';

export default function Applicants({ applicants, jobListings }) {
    const handleStatusChange = (id, newStatus) => {
        router.post(route('applicants.status', id), { status: newStatus });
    };

    return (
        <AuthenticatedLayout header="Recruitment Applicant Pipeline">
            <Head title="Applicants" />

            <div className="space-y-6">
                <div className="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
                    <table className="w-full text-left text-xs text-slate-600">
                        <thead className="bg-slate-50 border-b border-slate-200 font-semibold uppercase">
                            <tr>
                                <th className="p-4">Candidate</th>
                                <th className="p-4">Applied Job</th>
                                <th className="p-4">Phone</th>
                                <th className="p-4">Status</th>
                                <th className="p-4 text-right">Update Status</th>
                            </tr>
                        </thead>
                        <tbody className="divide-y divide-slate-100 font-medium">
                            {applicants.data.length > 0 ? (
                                applicants.data.map((app) => (
                                    <tr key={app.id} className="hover:bg-slate-50">
                                        <td className="p-4">
                                            <div className="font-bold text-slate-800">{app.name}</div>
                                            <div className="text-slate-400 text-[11px]">{app.email}</div>
                                        </td>
                                        <td className="p-4 font-bold text-indigo-700">{app.job_listing?.title}</td>
                                        <td className="p-4 font-mono">{app.phone || '--'}</td>
                                        <td className="p-4">
                                            <span className="px-2 py-1 rounded-full text-[10px] font-bold uppercase bg-indigo-100 text-indigo-700">
                                                {app.status}
                                            </span>
                                        </td>
                                        <td className="p-4 text-right">
                                            <select
                                                value={app.status}
                                                onChange={(e) => handleStatusChange(app.id, e.target.value)}
                                                className="text-xs rounded-xl border-slate-200 py-1"
                                            >
                                                <option value="applied">Applied</option>
                                                <option value="shortlisted">Shortlisted</option>
                                                <option value="interviewed">Interviewed</option>
                                                <option value="hired">Hired</option>
                                                <option value="rejected">Rejected</option>
                                            </select>
                                        </td>
                                    </tr>
                                ))
                            ) : (
                                <tr>
                                    <td colSpan="5" className="p-8 text-center text-slate-400">No job applicants found.</td>
                                </tr>
                            )}
                        </tbody>
                    </table>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
