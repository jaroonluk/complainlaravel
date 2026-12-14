<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use App\Models\Suggestion;
use App\Support\DateRange;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $range = DateRange::fromRequest($request);
        $status = (string) $request->query('status', '');
        $complaints = $this->visibleComplaints();
        $range->apply($complaints);

        $counts = [
            Complaint::STATUS_WAITING => (clone $complaints)->where('status', Complaint::STATUS_WAITING)->count(),
            Complaint::STATUS_WORKING => (clone $complaints)->where('status', Complaint::STATUS_WORKING)->count(),
            Complaint::STATUS_DONE => (clone $complaints)->where('status', Complaint::STATUS_DONE)->count(),
        ];

        if (in_array($status, [Complaint::STATUS_WAITING, Complaint::STATUS_WORKING, Complaint::STATUS_DONE], true)) {
            $complaints->where('status', $status);
        } else {
            $status = '';
        }

        $suggestions = $range->apply(Suggestion::query())->count();

        $rows = $complaints
            ->with('category')
            ->orderByDesc('write_date')
            ->orderByDesc('Id')
            ->paginate(12)
            ->withQueryString();

        return view('admin.dashboard', [
            'range' => $range,
            'status' => $status,
            'counts' => $counts,
            'suggestions' => $suggestions,
            'complaints' => $rows,
        ]);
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
