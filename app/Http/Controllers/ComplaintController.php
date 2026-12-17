<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use App\Models\ComplaintCategory;
use App\Services\ComplaintMailer;
use App\Services\RecaptchaVerifier;
use Illuminate\Http\Request;

class ComplaintController extends Controller
{
    public function create()
    {
        return view('complaints.create', [
            'categories' => ComplaintCategory::publicList(),
            'senderTypes' => config('complain.sender_types'),
        ]);
    }

    public function store(Request $request, RecaptchaVerifier $recaptcha, ComplaintMailer $mailer)
    {
        $data = $request->validate([
            'cat_id' => ['required', 'integer', 'exists:title,id'],
            'name' => ['nullable', 'string', 'max:255'],
            'type_id' => ['nullable', 'integer', 'in:1,2,3,4'],
            'tel' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'detail' => ['required', 'string', 'max:5000'],
            'g-recaptcha-response' => ['required', 'string'],
        ], [
            'cat_id.required' => 'กรุณาเลือกประเภทคำร้อง',
            'detail.required' => 'กรุณากรอกรายละเอียดเรื่องที่เสนอ',
            'email.email' => 'รูปแบบอีเมลไม่ถูกต้อง',
            'g-recaptcha-response.required' => 'กรุณายืนยันรหัสป้องกันสแปม',
        ]);

        if (! $recaptcha->passes($request->input('g-recaptcha-response'), $request->ip())) {
            return back()->withInput()->withErrors([
                'g-recaptcha-response' => 'ยืนยันรหัสป้องกันสแปมไม่ผ่าน กรุณาลองใหม่',
            ]);
        }

        $category = ComplaintCategory::publicList()->firstWhere('id', (int) $data['cat_id']);
        if ($category === null) {
            return back()->withInput()->withErrors([
                'cat_id' => 'กรุณาเลือกประเภทคำร้อง',
            ]);
        }
        $now = now();
        $idsearch = Complaint::nextTrackingNumber($now);

        $complaint = Complaint::query()->create([
            'cat_id' => $category->id,
            'topic' => $category->title_name,
            'detail' => trim($data['detail']),
            'name' => trim((string) ($data['name'] ?? '')),
            'type_id' => $data['type_id'] ?? null,
            'address' => '',
            'tel' => trim((string) ($data['tel'] ?? '')),
            'email' => trim((string) ($data['email'] ?? '')),
            'status' => Complaint::STATUS_WAITING,
            'tomaster' => $category->user_ex,
            'write_date' => $now,
            'notification' => 0,
            'file' => null,
            'idsearch' => $idsearch,
        ]);

        $mailer->notifyNewComplaint($complaint);
        $request->session()->put('recent_complaint', $complaint->idsearch);

        return redirect()
            ->route('complaints.sent', ['idsearch' => $complaint->idsearch])
            ->with('status', 'ส่งเรื่องเรียบร้อยแล้ว');
    }

    public function sent(Request $request, string $idsearch)
    {
        $recent = (string) $request->session()->get('recent_complaint', '');
        if ($recent === '' || ! hash_equals($recent, $idsearch)) {
            abort(404);
        }

        $complaint = Complaint::query()->where('idsearch', $idsearch)->firstOrFail();

        return view('complaints.sent', compact('complaint'));
    }
}
