<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use Illuminate\Http\Request;

class StatusController extends Controller
{
    public function index(Request $request)
    {
        $complaint = null;
        $searched = false;

        if (! $request->filled('idsearch') && $request->filled('idsearchname')) {
            $request->merge(['idsearch' => $request->input('idsearchname')]);
        }

        if ($request->isMethod('post') || $request->filled('idsearch')) {
            $data = $request->validate([
                'idsearch' => ['required', 'string', 'max:100'],
            ], [
                'idsearch.required' => 'กรุณากรอกเลขที่ข้อร้องเรียน',
            ]);

            $searched = true;
            $complaint = Complaint::query()
                ->where('idsearch', trim($data['idsearch']))
                ->first();
        }

        return view('complaints.status', [
            'complaint' => $complaint,
            'searched' => $searched,
            'idsearch' => $request->input('idsearch', ''),
        ]);
    }
}
