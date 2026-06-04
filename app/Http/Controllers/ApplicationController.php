<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Category;
use App\Models\Department;
use App\Models\GrievanceHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class ApplicationController extends Controller
{
    public function new(Request $request)
    {
        $data = $this->applicationListData($request, [Application::STATUS_SUBMITTED]);

        return view('content.applications.new', $data);
    }

    public function pending(Request $request)
    {
        $data = $this->applicationListData($request, [
            Application::STATUS_IN_REVIEW,
            Application::STATUS_ASSIGNED,
        ]);

        return view('content.applications.pending', $data);
    }

    public function approved(Request $request)
    {
        $data = $this->applicationListData($request, [
            Application::STATUS_RESOLVED,
            Application::STATUS_CLOSED,
        ]);

        return view('content.applications.approved', $data);
    }

    public function rejected(Request $request)
    {
        $data = $this->applicationListData($request, [Application::STATUS_REJECTED]);

        return view('content.applications.rejected', $data);
    }

    public function show(Application $application)
    {
        $application->load([
            'citizen',
            'category',
            'department',
            'state',
            'district',
            'block',
            'gp',
            'assignedOfficer',
            'histories.updatedBy',
        ]);

        return view('content.applications.show', [
            'application' => $application,
            'statuses' => Application::statuses(),
        ]);
    }

    public function updateStatus(Request $request, Application $application)
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(Application::statuses())],
            'comment' => ['nullable', 'string', 'max:2000'],
        ]);

        $oldStatus = $application->status;

        $application->fill([
            'status' => $validated['status'],
            'resolved_at' => in_array($validated['status'], [
                Application::STATUS_RESOLVED,
                Application::STATUS_CLOSED,
            ], true) ? now() : null,
        ])->save();

        GrievanceHistory::create([
            'application_id' => $application->id,
            'updated_by' => Auth::id(),
            'old_status' => $oldStatus,
            'new_status' => $application->status,
            'comment' => $validated['comment'] ?? null,
        ]);

        return redirect()
            ->route('applications.show', $application)
            ->with('success', 'Application status updated.');
    }

    private function applicationListData(Request $request, array $statuses): array
    {
        $filters = $request->only(['department_id', 'category_id', 'search']);

        return [
            'applications' => $this->applicationsForStatus($statuses, $filters),
            'categories' => Category::orderBy('name')->get(),
            'departments' => Department::orderBy('name')->get(),
            'filters' => $filters,
        ];
    }

    private function applicationsForStatus(array $statuses, array $filters)
    {
        return Application::with([
            'citizen',
            'category',
            'department',
            'assignedOfficer',
        ])
            ->whereIn('status', $statuses)
            ->when($filters['department_id'] ?? null, function ($query, $departmentId) {
                $query->where('department_id', $departmentId);
            })
            ->when($filters['category_id'] ?? null, function ($query, $categoryId) {
                $query->where('category_id', $categoryId);
            })
            ->when($filters['search'] ?? null, function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('reference_no', 'like', "%{$search}%")
                        ->orWhere('title', 'like', "%{$search}%")
                        ->orWhereHas('citizen', function ($query) use ($search) {
                            $query->where('name', 'like', "%{$search}%")
                                ->orWhere('phone', 'like', "%{$search}%");
                        });
                });
            })
            ->latest('submitted_at')
            ->latest()
            ->get();
    }
}
