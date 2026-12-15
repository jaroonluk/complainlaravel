<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Suggestion;
use Carbon\Carbon;
use Illuminate\Http\Request;

class SuggestionManageController extends Controller
{
    public function create()
    {
        return view('admin.suggestions.form', [
            'suggestion' => new Suggestion(['write_date' => now('Asia/Bangkok')]),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        Suggestion::query()->create([
            'name' => $data['name'],
            'tel' => $data['tel'],
            'email' => $data['email'],
            'detail' => $data['detail'],
            'status' => 1,
            'write_date' => $data['write_date'],
        ]);

        return redirect()->route('admin.suggestions.index')->with('status', 'เพิ่มข้อเสนอแนะแล้ว');
    }

    public function edit(Suggestion $suggestion)
    {
        return view('admin.suggestions.form', compact('suggestion'));
    }

    public function update(Request $request, Suggestion $suggestion)
    {
        $suggestion->fill($this->validated($request))->save();

        return redirect()->route('admin.suggestions.index')->with('status', 'แก้ไขข้อเสนอแนะแล้ว');
    }

    public function destroy(Suggestion $suggestion)
    {
        $suggestion->delete();

        return redirect()->route('admin.suggestions.index')->with('status', 'ลบข้อเสนอแนะแล้ว');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'name' => ['nullable', 'string', 'max:255'],
            'tel' => ['nullable', 'string', 'max:100'],
            'email' => ['nullable', 'email', 'max:100'],
            'detail' => ['required', 'string', 'max:5000'],
            'write_date' => ['required', 'date'],
        ], [
            'detail.required' => 'กรุณากรอกข้อความ',
            'email.email' => 'รูปแบบอีเมลไม่ถูกต้อง',
            'write_date.required' => 'กรุณาเลือกวันที่',
            'write_date.date' => 'วันที่ไม่ถูกต้อง',
        ]);

        return [
            'name' => trim((string) ($data['name'] ?? '')),
            'tel' => trim((string) ($data['tel'] ?? '')),
            'email' => trim((string) ($data['email'] ?? '')),
            'detail' => trim($data['detail']),
            'write_date' => Carbon::parse($data['write_date'], 'Asia/Bangkok')->startOfDay(),
        ];
    }
}
