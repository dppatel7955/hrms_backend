import React from 'react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, Link, router } from '@inertiajs/react';
import { UserCheck, Plus, Briefcase } from 'lucide-react';

export default function Index({ jobs, departments }) {
    return (
        <AuthenticatedLayout header="Recruitment Job Openings">
            <Head title="Recruitment" />

            <div className="space-y-6">
                <div className="flex justify-between items-center">
                    <h2 className="text-xl font-bold text-slate-800 flex items-center space-x-2">
                        <UserCheck className="w-5 h-5 text-indigo-600" />
                        <span>Active Job Listings</span>
                    </h2>
                    <Link
                        href={route('applicants.index')}
                        className="bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold px-4 py-2.5 rounded-xl shadow-md"
                    >
                        View Applicants Pipeline
                    </Link>
                </div>

                <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    {jobs.data.map((job) => (
                        <div key={job.id} className="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs space-y-4">
                            <div className="flex justify-between items-start">
                                <div>
                                    <h3 className="font-bold text-slate-800 text-base">{job.title}</h3>
                                    <p className="text-xs text-indigo-600 font-semibold">{job.department?.name}</p>
                                </div>
                                <span className="px-2 py-1 bg-emerald-100 text-emerald-700 text-[10px] font-bold rounded-full uppercase">{job.status}</span>
                            </div>
                            <div className="text-xs text-slate-500 space-y-1">
                                <p>Location: {job.location}</p>
                                <p>Type: {job.job_type}</p>
                                <p className="font-bold text-slate-700">{job.applicants_count} Candidates Applied</p>
                            </div>
                            <Link
                                href={route('applicants.index', job.id)}
                                className="block w-full text-center bg-slate-100 hover:bg-slate-200 text-slate-800 text-xs font-bold py-2 rounded-xl"
                            >
                                Manage Applicants
                            </Link>
                        </div>
                    ))}
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
