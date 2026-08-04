<?php

namespace App\Http\Controllers;

use App\Models\JobListing;
use App\Models\Applicant;
use App\Models\Department;
use Illuminate\Http\Request;
use Inertia\Inertia;

class RecruitmentController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search', '');
        $status = $request->input('status', '');

        $jobs = JobListing::withCount('applicants')
            ->with('department')
            ->when($status, fn($q) => $q->where('status', $status))
            ->when($search, fn($q) => $q->where('title', 'like', "%{$search}%"))
            ->latest()
            ->paginate(10);

        return Inertia::render('Recruitment/Index', [
            'jobs' => $jobs,
            'filters' => ['search' => $search, 'status' => $status],
            'departments' => Department::orderBy('name')->get(),
        ]);
    }

    public function storeJob(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'department_id' => 'required|exists:departments,id',
            'location' => 'required|string',
            'job_type' => 'required|string|in:full-time,part-time,contract,internship',
            'experience' => 'nullable|string',
            'salary_range' => 'nullable|string',
            'description' => 'required|string',
            'requirements' => 'nullable|string',
            'status' => 'required|string|in:active,closed,draft',
        ]);

        JobListing::create($validated);
        return back()->with('success', 'Job posting created successfully!');
    }

    public function updateJob(Request $request, JobListing $jobListing)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'department_id' => 'required|exists:departments,id',
            'location' => 'required|string',
            'job_type' => 'required|string|in:full-time,part-time,contract,internship',
            'experience' => 'nullable|string',
            'salary_range' => 'nullable|string',
            'description' => 'required|string',
            'requirements' => 'nullable|string',
            'status' => 'required|string|in:active,closed,draft',
        ]);

        $jobListing->update($validated);
        return back()->with('success', 'Job posting updated successfully!');
    }

    public function destroyJob(JobListing $jobListing)
    {
        $jobListing->delete();
        return back()->with('success', 'Job posting deleted!');
    }

    public function applicants(Request $request, $job_id = null)
    {
        $search = $request->input('search', '');
        $status = $request->input('status', '');

        $query = Applicant::with('jobListing')
            ->when($job_id, fn($q) => $q->where('job_listing_id', $job_id))
            ->when($status, fn($q) => $q->where('status', $status))
            ->when($search, fn($q) => $q->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%"))
            ->latest();

        return Inertia::render('Recruitment/Applicants', [
            'applicants' => $query->paginate(10)->withQueryString(),
            'jobListing' => $job_id ? JobListing::find($job_id) : null,
            'jobListings' => JobListing::select('id', 'title')->get(),
            'filters' => ['search' => $search, 'status' => $status, 'job_id' => $job_id],
        ]);
    }

    public function updateApplicantStatus(Request $request, Applicant $applicant)
    {
        $validated = $request->validate([
            'status' => 'required|string|in:applied,shortlisted,interviewed,hired,rejected',
        ]);

        $applicant->update(['status' => $validated['status']]);
        return back()->with('success', 'Applicant status updated to ' . ucfirst($validated['status']));
    }
}
