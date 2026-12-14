<?php

namespace App\Http\Controllers;

use App\Models\Suggestion;
use App\Services\ComplaintMailer;
use App\Services\RecaptchaVerifier;
use Illuminate\Http\Request;

class SuggestionController extends Controller
{
    public function create()
    {
        return view('suggestions.create');
    }

    public function store(Request $request, RecaptchaVerifier $recaptcha, ComplaintMailer $mailer)
    {
        $data = $request->validate([
            'name' => ['nullable', 'string', 'max:255'],
            'tel' => ['nullable', 'string', 'max:100'],
            'email' => ['nullable', 'email', 'max:100'],
            'detail' => ['required', 'string', 'max:5000'],
            'g-recaptcha-response' => ['required', 'string'],
        ], [
            'detail.required' => 'กรุณากรอกข้อความ',
            'email.email' => 'รูปแบบอีเมลไม่ถูกต้อง',
            'g-recaptcha-response.required' => 'กรุณายืนยันรหัสป้องกันสแปม',
        ]);

        if (! $recaptcha->passes($request->input('g-recaptcha-response'), $request->ip())) {
            return back()->withInput()->withErrors([
                'g-recaptcha-response' => 'ยืนยันรหัสป้องกันสแปมไม่ผ่าน กรุณาลองใหม่',
            ]);
        }

        $suggestion = Suggestion::query()->create([
            'name' => trim((string) ($data['name'] ?? '')),
            'tel' => trim((string) ($data['tel'] ?? '')),
            'email' => trim((string) ($data['email'] ?? '')),
            'detail' => trim($data['detail']),
            'status' => 1,
            'write_date' => now(),
        ]);

        $sent = $mailer->notifyNewSuggestion($suggestion);

        return redirect()
            ->route('suggestions.sent')
            ->with('mail_sent', $sent);
    }

    public function sent()
    {
        return view('suggestions.sent');
    }
}
