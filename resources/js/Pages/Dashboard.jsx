import React, { useState } from 'react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, router } from '@inertiajs/react';
import {
    Users,
    UserCheck,
    Calendar,
    Clock,
    Sparkles,
    AlertCircle,
    Building,
    Award,
    TrendingUp,
    CheckCircle2,
    XCircle,
    ArrowUpRight,
    MapPin,
    CalendarCheck
} from 'lucide-react';

export default function Dashboard(props) {
    const {
        metrics,
        todaysAttendance,
        activeSession,
        totalWorkedHoursToday,
        departmentsData,
        todayAttendanceList,
        leaveSummary,
        approvalsSummary,
        upcomingHolidays,
        aiInsights,
        announcements,
        leaveBalances,
        recentAttendance
    } = props;

    const [locationLoading, setLocationLoading] = useState(false);

    const handleCheckIn = () => {
        if ("geolocation" in navigator) {
            setLocationLoading(true);
            navigator.geolocation.getCurrentPosition(
                (position) => {
                    router.post(route('dashboard.check-in'), {
                        latitude: position.coords.latitude,
                        longitude: position.coords.longitude,
                    }, {
                        onFinish: () => setLocationLoading(false)
                    });
                },
                (error) => {
                    setLocationLoading(false);
                    router.post(route('dashboard.check-in'));
                }
            );
        } else {
            router.post(route('dashboard.check-in'));
        }
    };

    const handleCheckOut = () => {
        router.post(route('dashboard.check-out'));
    };

    return (
        <AuthenticatedLayout header="Executive HRMS Dashboard">
            <Head title="Dashboard" />

            <div className="space-y-6">
                {/* Check In / Check Out Clock Widget Header */}
                <div className="bg-gradient-to-r from-indigo-900 via-indigo-800 to-slate-900 rounded-2xl p-6 text-white shadow-xl flex flex-col md:flex-row items-center justify-between gap-6 relative overflow-hidden">
                    <div className="space-y-2 max-w-xl z-10">
                        <div className="inline-flex items-center space-x-2 bg-indigo-500/20 text-indigo-200 px-3 py-1 rounded-full text-xs font-semibold uppercase tracking-wider backdrop-blur-md">
                            <Clock className="w-3.5 h-3.5" />
                            <span>Live Attendance Tracker</span>
                        </div>
                        <h2 className="text-2xl sm:text-3xl font-extrabold tracking-tight">
                            Welcome back, {props.auth.user.name}!
                        </h2>
                        <p className="text-indigo-200 text-sm">
                            Today is {new Date().toLocaleDateString('en-US', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' })}
                        </p>
                    </div>

                    <div className="flex flex-col sm:flex-row items-center gap-4 z-10 w-full md:w-auto">
                        {activeSession ? (
                            <button
                                onClick={handleCheckOut}
                                className="w-full sm:w-auto bg-rose-500 hover:bg-rose-600 text-white font-bold px-6 py-3 rounded-xl shadow-lg shadow-rose-500/30 transition-all flex items-center justify-center space-x-2"
                            >
                                <XCircle className="w-5 h-5" />
                                <span>Check Out ({activeSession.check_in})</span>
                            </button>
                        ) : (
                            <button
                                onClick={handleCheckIn}
                                disabled={locationLoading}
                                className="w-full sm:w-auto bg-emerald-500 hover:bg-emerald-600 text-white font-bold px-6 py-3 rounded-xl shadow-lg shadow-emerald-500/30 transition-all flex items-center justify-center space-x-2 disabled:opacity-50"
                            >
                                <CheckCircle2 className="w-5 h-5" />
                                <span>{locationLoading ? 'Locating...' : 'Clock In Now'}</span>
                            </button>
                        )}
                        <div className="text-center sm:text-left bg-white/10 px-4 py-2 rounded-xl backdrop-blur-md">
                            <span className="text-xs text-indigo-200 block uppercase font-semibold">Today's Hours</span>
                            <span className="text-lg font-bold text-white">{totalWorkedHoursToday} hrs</span>
                        </div>
                    </div>
                </div>

                {/* Key Metric KPI Cards Grid */}
                <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                    <div className="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs hover:shadow-md transition-shadow">
                        <div className="flex items-center justify-between">
                            <span className="text-slate-500 text-xs font-semibold uppercase tracking-wider">Total Workforce</span>
                            <div className="p-2.5 bg-indigo-50 text-indigo-600 rounded-xl">
                                <Users className="w-5 h-5" />
                            </div>
                        </div>
                        <p className="text-2xl font-bold text-slate-800 mt-2">{metrics.totalEmployees}</p>
                        <span className="text-xs text-indigo-600 font-medium mt-1 inline-flex items-center">
                            Active Employees
                        </span>
                    </div>

                    <div className="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs hover:shadow-md transition-shadow">
                        <div className="flex items-center justify-between">
                            <span className="text-slate-500 text-xs font-semibold uppercase tracking-wider">Present Today</span>
                            <div className="p-2.5 bg-emerald-50 text-emerald-600 rounded-xl">
                                <UserCheck className="w-5 h-5" />
                            </div>
                        </div>
                        <p className="text-2xl font-bold text-slate-800 mt-2">{metrics.presentToday}</p>
                        <span className="text-xs text-emerald-600 font-medium mt-1 inline-flex items-center">
                            On Time & Active
                        </span>
                    </div>

                    <div className="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs hover:shadow-md transition-shadow">
                        <div className="flex items-center justify-between">
                            <span className="text-slate-500 text-xs font-semibold uppercase tracking-wider">On Leave</span>
                            <div className="p-2.5 bg-amber-50 text-amber-600 rounded-xl">
                                <Calendar className="w-5 h-5" />
                            </div>
                        </div>
                        <p className="text-2xl font-bold text-slate-800 mt-2">{metrics.onLeave}</p>
                        <span className="text-xs text-amber-600 font-medium mt-1 inline-flex items-center">
                            Approved Absences
                        </span>
                    </div>

                    <div className="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs hover:shadow-md transition-shadow">
                        <div className="flex items-center justify-between">
                            <span className="text-slate-500 text-xs font-semibold uppercase tracking-wider">Pending Approvals</span>
                            <div className="p-2.5 bg-purple-50 text-purple-600 rounded-xl">
                                <AlertCircle className="w-5 h-5" />
                            </div>
                        </div>
                        <p className="text-2xl font-bold text-slate-800 mt-2">{metrics.pendingApprovals}</p>
                        <span className="text-xs text-purple-600 font-medium mt-1 inline-flex items-center">
                            Requires Action
                        </span>
                    </div>
                </div>

                {/* AI & HR Insights Section */}
                <div className="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs">
                    <div className="flex items-center space-x-2 mb-4">
                        <Sparkles className="w-5 h-5 text-indigo-600" />
                        <h3 className="font-bold text-slate-800 text-base">HR Insights & Highlights</h3>
                    </div>
                    <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
                        {aiInsights.map((insight, idx) => (
                            <div key={idx} className={`p-4 rounded-xl border flex items-start space-x-3 ${insight.class}`}>
                                <span className="text-xl">{insight.icon}</span>
                                <p className="text-sm font-medium leading-relaxed">{insight.text}</p>
                            </div>
                        ))}
                    </div>
                </div>

                {/* Department Attendance Breakdown & Announcements Grid */}
                <div className="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    {/* Department Attendance */}
                    <div className="lg:col-span-2 bg-white rounded-2xl border border-slate-200 p-6 shadow-xs">
                        <div className="flex items-center justify-between mb-4">
                            <h3 className="font-bold text-slate-800 text-base flex items-center space-x-2">
                                <Building className="w-4 h-4 text-indigo-600" />
                                <span>Department Attendance Overview</span>
                            </h3>
                        </div>
                        <div className="space-y-4">
                            {departmentsData.map((dept, idx) => (
                                <div key={idx} className="space-y-1.5">
                                    <div className="flex justify-between text-xs font-semibold">
                                        <span className="text-slate-700">{dept.name}</span>
                                        <span className="text-indigo-600">{dept.present} / {dept.employees} ({dept.percentage}%)</span>
                                    </div>
                                    <div className="h-2 w-full bg-slate-100 rounded-full overflow-hidden">
                                        <div
                                            className="h-full bg-indigo-600 rounded-full transition-all duration-500"
                                            style={{ width: `${dept.percentage}%` }}
                                        />
                                    </div>
                                </div>
                            ))}
                        </div>
                    </div>

                    {/* Upcoming Holidays & Announcements */}
                    <div className="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-6">
                        <div>
                            <h3 className="font-bold text-slate-800 text-base flex items-center space-x-2 mb-4">
                                <CalendarCheck className="w-4 h-4 text-indigo-600" />
                                <span>Upcoming Holidays</span>
                            </h3>
                            <div className="space-y-3">
                                {upcomingHolidays.map((holiday) => (
                                    <div key={holiday.id} className="flex items-center justify-between p-3 bg-slate-50 rounded-xl border border-slate-100">
                                        <span className="font-semibold text-xs text-slate-800">{holiday.name}</span>
                                        <span className="text-xs text-indigo-600 font-bold bg-indigo-50 px-2.5 py-1 rounded-md">{holiday.holiday_date}</span>
                                    </div>
                                ))}
                            </div>
                        </div>

                        {announcements && announcements.length > 0 && (
                            <div>
                                <h3 className="font-bold text-slate-800 text-base mb-3">Notice Board</h3>
                                <div className="space-y-2">
                                    {announcements.map((ann) => (
                                        <div key={ann.id} className="p-3 bg-amber-50/60 border border-amber-200/60 rounded-xl">
                                            <h4 className="font-semibold text-xs text-amber-900">{ann.title}</h4>
                                            <p className="text-xs text-amber-800 mt-1">{ann.content}</p>
                                        </div>
                                    ))}
                                </div>
                            </div>
                        )}
                    </div>
                </div>
            </div>
        </AuthenticatedLayout>
    );
}
