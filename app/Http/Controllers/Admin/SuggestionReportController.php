<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Suggestion;
use App\Support\DateRange;
use Illuminate\Http\Request;

class SuggestionReportController extends Controller
{
    public function index(Request $request)
    {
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

        return view('admin.suggestions.index', compact('suggestions', 'range'));
    }
}
