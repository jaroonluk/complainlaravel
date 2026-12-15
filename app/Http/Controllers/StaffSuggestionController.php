<?php

namespace App\Http\Controllers;

use App\Models\Suggestion;
use App\Services\SuggestionAccess;
use App\Support\DateRange;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StaffSuggestionController extends Controller
{
    public function index(Request $request, SuggestionAccess $access)
    {
        if (! Auth::guard('portal')->check()) {
            return redirect()->guest(route('admin.login'));
        }

        if (! $access->allowed()) {
            return redirect()->route('staff.home')->withErrors([
                'complaint' => 'บัญชีนี้ไม่ได้รับสิทธิ์ดูข้อเสนอแนะ',
            ]);
        }

        $range = ($request->filled('from') || $request->filled('to'))
            ? DateRange::fromRequest($request)
            : null;
        $query = Suggestion::query();
        if ($range) {
            $range->apply($query);
        }

        $suggestions = $query
            ->orderByDesc('write_date')
            ->orderByDesc('ids')
            ->paginate(15)
            ->withQueryString();

        return view('staff.suggestions', compact('suggestions', 'range'));
    }

    public function show(Request $request, SuggestionAccess $access)
    {
        if (! Auth::guard('portal')->check()) {
            return redirect()->guest(route('admin.login'));
        }

        if (! $access->allowed()) {
            abort(404);
        }

        $suggestion = Suggestion::query()->find($request->integer('id'));

        if ($suggestion === null) {
            abort(404);
        }

        return view('staff.suggestion', [
            'suggestion' => $suggestion,
        ]);
    }
}
