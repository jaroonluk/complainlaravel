<?php

namespace App\Services;

use App\Models\Complaint;
use App\Models\Suggestion;
use App\Models\SuggestionRecipient;
use Illuminate\Support\Facades\Mail;
use Throwable;

class ComplaintMailer
{
    public function __construct(
        private EofficeDirectory $directory,
        private ExecutiveMailAccess $access,
    ) {}

    public function notifyNewComplaint(Complaint $complaint): void
    {
        $base = $this->baseUrl();
        $track = $base.'/sciweb/dean-direct_checkstatus_N.php';

        if (filled($complaint->email)) {
            $this->send(
                $complaint->email,
                'แจ้งผลรับเรื่องร้องเรียน',
                "ท่านได้ยื่นข้อร้องเรียนผ่านระบบเรียบร้อยแล้ว และเรื่องถูกส่งไปยังผู้บริหารที่เกี่ยวข้อง\nเลขที่ข้อร้องเรียน: {$complaint->idsearch}\nตรวจสอบสถานะได้ที่ {$track}"
            );
        }

        foreach (array_filter(array_map('trim', explode(',', (string) $complaint->tomaster))) as $username) {
            $user = $this->directory->userByUsername($username);
            if ($user === null || ! filled($user->email ?? null)) {
                continue;
            }

            $link = $this->access->url((int) $complaint->getKey(), $username);
            $this->send(
                $user->email,
                'ขอความอนุเคราะห์พิจารณาข้อร้องเรียน',
                "เรียน ".$this->directory->displayName($user)."\n\nตามที่มีผู้แจ้งข้อร้องเรียนร้องทุกข์ผ่านระบบรับเรื่องร้องเรียน จึงขอความอนุเคราะห์พิจารณาผ่านเว็บไซต์\n{$link}"
            );
        }
    }

    public function notifyNewSuggestion(Suggestion $suggestion): bool
    {
        $recipients = SuggestionRecipient::query()->orderBy('id')->get();
        if ($recipients->isEmpty()) {
            return false;
        }

        $link = $this->baseUrl().'/notification3.php?id='.$suggestion->getKey();
        $sent = false;
        foreach ($recipients as $recipient) {
            $name = $recipient->name ?: $recipient->email;
            $sent = $this->send(
                $recipient->email,
                'แจ้งข้อเสนอแนะ-ติชม ผ่านช่องทางรับเรื่องร้องเรียน',
                "เรียน {$name}\n\nมีผู้ส่งข้อเสนอแนะ-ติชมผ่านระบบรับเรื่องร้องเรียน กรุณาตรวจสอบตามลิงก์\n{$link}"
            ) || $sent;
        }

        return $sent;
    }

    public function send(?string $to, string $subject, string $body): bool
    {
        if (! is_string($to) || filter_var($to, FILTER_VALIDATE_EMAIL) === false) {
            return false;
        }

        try {
            Mail::raw($body, function ($message) use ($to, $subject) {
                $message->to($to)->subject($subject);
            });

            return true;
        } catch (Throwable $exception) {
            report($exception);

            return false;
        }
    }

    private function baseUrl(): string
    {
        return rtrim((string) config('complain.public_url'), '/');
    }
}
