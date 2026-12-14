<?php

namespace App\Http\Controllers;

use App\Models\Suggestion;
use Illuminate\Http\Request;

class StaffSuggestionController extends Controller
{
    public function show(Request $request)
    {
        $suggestion = Suggestion::query()->find($request->integer('id'));

        if ($suggestion === null) {
            abort(404);
        }

        return view('staff.suggestion', [
            'suggestion' => $suggestion,
        ]);
    }
}
