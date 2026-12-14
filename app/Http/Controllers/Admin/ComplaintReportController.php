<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use App\Services\EofficeDirectory;
use App\Support\DateRange;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ComplaintReportController extends Controller
{
    public function index(Request $request)
    {
        $status = (string) $request->query('status', '');
        $range = ($request->filled('from') || $request->filled('to'))
            ? DateRange::fromRequest($request)
            : null;
        $query = $this->visibleComplaints();

        if ($range) {
            $range->apply($query);
        }

        $counts = [
            'all' => (clone $query)->count(),
            Complaint::STATUS_WAITING => (clone $query)->where('status', Complaint::STATUS_WAITING)->count(),
            Complaint::STATUS_WORKING => (clone $query)->where('status', Complaint::STATUS_WORKING)->count(),
            Complaint::STATUS_DONE => (clone $query)->where('status', Complaint::STATUS_DONE)->count(),
        ];

        if (in_array($status, [Complaint::STATUS_WAITING, Complaint::STATUS_WORKING, Complaint::STATUS_DONE], true)) {
            $query->where('status', $status);
        }

        $complaints = $query
            ->with('category')
            ->orderByDesc('write_date')
            ->orderByDesc('Id')
            ->paginate(15)
            ->withQueryString();

        $executiveNames = app(EofficeDirectory::class)->namesForUsernames(
            $complaints->getCollection()->flatMap->assigneeUsernames()->all()
        );

        return view('admin.complaints.index', compact('complaints', 'counts', 'status', 'range', 'executiveNames'));
    }

    public function show(Complaint $complaint)
    {
        $user = Auth::guard('portal')->user();

        if ($user->role === 'executive' && ! $user->categories()->whereKey($complaint->cat_id)->exists()) {
            abort(404);
        }

        $complaint->load('category');
        $directory = app(EofficeDirectory::class);
        $executiveNames = $directory->namesForUsernames($complaint->assigneeUsernames());
        $canReassign = $user->canReassignExecutives();
        $executives = $canReassign ? $directory->executives() : [];

        return view('admin.complaints.show', compact('complaint', 'executiveNames', 'canReassign', 'executives', 'directory'));
    }

    public function updateExecutives(Request $request, Complaint $complaint, EofficeDirectory $directory)
    {
        $user = Auth::guard('portal')->user();

        if ($user === null || ! $user->canReassignExecutives()) {
            abort(403);
        }

        if ($user->role === 'executive' && ! $user->categories()->whereKey($complaint->cat_id)->exists()) {
            abort(404);
        }

        $data = $request->validate([
            'executives' => ['required', 'array', 'min:1'],
            'executives.*' => ['string', 'max:50'],
        ], [
            'executives.required' => 'กรุณาเลือกผู้บริหารอย่างน้อย 1 คน',
            'executives.min' => 'กรุณาเลือกผู้บริหารอย่างน้อย 1 คน',
        ]);

        $allowed = array_map(
            fn ($person) => (string) $person->username,
            $directory->executives()
        );

        if ($allowed === []) {
            return back()->withErrors([
                'executives' => 'ไม่สามารถโหลดรายชื่อผู้บริหารได้',
            ]);
        }

        $chosen = array_values(array_intersect($allowed, $data['executives']));

        if ($chosen === []) {
            return back()->withErrors([
                'executives' => 'กรุณาเลือกผู้บริหารอย่างน้อย 1 คน',
            ]);
        }

        $complaint->tomaster = implode(',', $chosen);
        $complaint->save();

        return redirect()
            ->route('admin.complaints.show', $complaint)
            ->with('status', 'บันทึกผู้บริหารที่ดูแลเรื่องนี้แล้ว');
    }

    private function visibleComplaints()
    {
        $query = Complaint::query();
        $user = Auth::guard('portal')->user();

        if ($user->role === 'executive') {
            $query->whereIn('cat_id', $user->categories()->pluck('title.id'));
        }

        return $query;
    }
}
