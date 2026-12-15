<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use App\Services\ComplaintMailer;
use App\Services\EofficeDirectory;
use App\Services\ExecutiveMailAccess;
use Illuminate\Http\Request;

class StaffComplaintController extends Controller
{
    public function home(Request $request, EofficeDirectory $directory, ExecutiveMailAccess $access)
    {
        $viewer = $access->viewer($request, $directory);
        $complaints = $viewer === null
            ? null
            : Complaint::query()
                ->assignedTo((string) $viewer->username)
                ->with('category')
                ->orderByDesc('write_date')
                ->orderByDesc('Id')
                ->paginate(20);

        return view('staff.home', [
            'viewer' => $viewer,
            'complaints' => $complaints,
            'directory' => $directory,
        ]);
    }

    public function show(Request $request, EofficeDirectory $directory, ExecutiveMailAccess $access)
    {
        $complaint = Complaint::query()->find($request->integer('id'));

        if ($complaint === null) {
            abort(404);
        }

        if ($request->filled('t')) {
            return $access->claim($request, $directory, $complaint);
        }

        if ($request->filled('userid')) {
            return $access->deny();
        }

        $viewer = $access->viewer($request, $directory);
        if ($viewer === null || ! in_array((string) $viewer->username, $complaint->assigneeUsernames(), true)) {
            return redirect()
                ->route('staff.home')
                ->withErrors(['complaint' => $this->accessMessage($viewer !== null)]);
        }

        $responder = filled($complaint->formmaster)
            ? $directory->userByUsername((string) $complaint->formmaster)
            : null;
        $assigned = $complaint->assigneeUsernames();

        return view('staff.complaint', [
            'complaint' => $complaint,
            'userid' => (string) $viewer->username,
            'viewer' => $viewer,
            'responder' => $responder,
            'executives' => (int) ($viewer->extID ?? 0) === 2
                ? $directory->executives()
                : [],
            'assigned' => $assigned,
            'directory' => $directory,
        ]);
    }

    public function update(Request $request, ComplaintMailer $mailer, EofficeDirectory $directory, ExecutiveMailAccess $access)
    {
        $data = $request->validate([
            'id' => ['required', 'integer'],
            'userid' => ['nullable', 'string', 'max:50'],
            'status' => ['required', 'in:1,2,3'],
            'notfi1' => ['required', 'string', 'max:5000'],
            'position_ex' => ['nullable', 'string', 'max:255'],
            'chk' => ['nullable', 'array'],
            'chk.*' => ['string'],
        ], [
            'notfi1.required' => 'กรุณากรอกแจ้งผลการดำเนินการ',
            'status.required' => 'กรุณาเลือกสถานะการดำเนินการ',
        ]);

        $complaint = Complaint::query()->findOrFail($data['id']);
        $note = trim($data['notfi1']);
        $viewer = $access->viewer($request, $directory);
        if ($viewer === null || ! in_array((string) $viewer->username, $complaint->assigneeUsernames(), true)) {
            return redirect()
                ->route('staff.home')
                ->withErrors(['complaint' => $this->accessMessage($viewer !== null)]);
        }
        $userid = (string) $viewer->username;
        $statusLabel = $this->statusChoiceLabel($data['status']);

        if ($note === '') {
            return back()->withInput()->withErrors([
                'notfi1' => 'กรุณากรอกแจ้งผลการดำเนินการ',
            ]);
        }

        $chosen = $this->chosenExecutives($directory, $data['chk'] ?? []);
        $tomaster = $chosen === []
            ? (string) $complaint->tomaster
            : implode(',', array_keys($chosen));

        $complaint->fill([
            'status' => $data['status'],
            'notification_detail_master' => $note,
            'notification_detail' => $note,
            'notification' => 1,
            'formmasterdate' => now(),
            'formmaster' => $userid,
            'tomaster' => $tomaster,
        ])->save();

        $mailed = true;
        if ($data['status'] === '1') {
            $sent = $this->mailAdmin($mailer, $complaint, $note, $userid);
        } elseif (filled($complaint->email)) {
            $sent = $this->mailComplainant($mailer, $complaint, $note, $statusLabel);
        } else {
            $sent = true;
            $mailed = false;
        }

        if (! $sent) {
            return back()->withInput()->withErrors([
                'notfi1' => 'บันทึกสถานะในระบบแล้ว แต่ส่งอีเมลไม่สำเร็จ กรุณาแจ้งผลอีกครั้ง',
            ]);
        }

        if ($data['status'] !== '1') {
            foreach ($chosen as $username => $person) {
                $link = $access->url((int) $complaint->getKey(), $username);
                $mailer->send(
                    (string) ($person->email ?? ''),
                    'ขอความอนุเคราะห์พิจารณาข้อร้องเรียน',
                    'เรียน '.$directory->displayName($person)."\n\nตามที่มีผู้แจ้งข้อร้องเรียนร้องทุกข์ผ่านระบบรับเรื่องร้องเรียน จึงขอความอนุเคราะห์พิจารณาผ่านเว็บไซต์\n{$link}"
                );
            }
        }

        return redirect()->route('staff.complaint.saved', [
            'id' => $complaint->getKey(),
            'mailed' => $mailed ? 1 : 0,
        ]);
    }

    public function saved(Request $request, EofficeDirectory $directory, ExecutiveMailAccess $access)
    {
        $complaint = Complaint::query()->find($request->integer('id'));

        if ($complaint === null) {
            abort(404);
        }

        $viewer = $access->viewer($request, $directory);
        if ($viewer === null || ! in_array((string) $viewer->username, $complaint->assigneeUsernames(), true)) {
            return redirect()
                ->route('staff.home')
                ->withErrors(['complaint' => $this->accessMessage($viewer !== null)]);
        }

        return view('staff.complaint-saved', [
            'complaint' => $complaint,
            'statusLabel' => $this->statusChoiceLabel((string) $complaint->status),
            'mailed' => $request->query('mailed', '1') !== '0',
        ]);
    }

    private function chosenExecutives(EofficeDirectory $directory, array $items): array
    {
        $known = [];
        foreach ($directory->executives() as $person) {
            $username = trim((string) ($person->username ?? ''));
            if ($username !== '' && filled($person->email ?? null)) {
                $known[$username] = $person;
            }
        }

        $chosen = [];
        foreach ($items as $item) {
            $parts = explode(':', (string) $item);
            $username = trim((string) ($parts[2] ?? ''));
            if ($username !== '' && isset($known[$username])) {
                $chosen[$username] = $known[$username];
            }
        }

        return $chosen;
    }

    private function accessMessage(bool $knownExecutive): string
    {
        return $knownExecutive
            ? 'เรื่องนี้ไม่ได้มอบหมายให้ท่าน'
            : 'เปิดลิงก์จากอีเมลที่ระบบส่งถึงท่าน ระบบจะเข้าให้ตามสิทธิของอีเมลนั้นโดยไม่ต้องเข้าสู่ระบบซ้ำ';
    }

    private function statusChoiceLabel(string $status): string
    {
        return match ($status) {
            '2' => 'อยู่ระหว่างดำเนินการ',
            '3' => 'ดำเนินการเรียบร้อย',
            default => 'แจ้งกลับผู้ดูแลระบบ',
        };
    }

    private function mailComplainant(ComplaintMailer $mailer, Complaint $complaint, string $note, string $statusLabel): bool
    {
        $track = rtrim((string) config('complain.public_url'), '/').'/status?idsearch='.urlencode((string) $complaint->idsearch);

        return $mailer->send(
            $complaint->email,
            'แจ้งผลการดำเนินการข้อร้องเรียน '.$complaint->idsearch,
            "เลขที่ข้อร้องเรียน: {$complaint->idsearch}\nสถานะ: {$statusLabel}\n\nผลการดำเนินการ:\n{$note}\n\nตรวจสอบสถานะได้ที่ {$track}"
        );
    }

    private function mailAdmin(ComplaintMailer $mailer, Complaint $complaint, string $note, string $userid): bool
    {
        $link = rtrim((string) config('complain.public_url'), '/')
            .'/admin/complaints/'.$complaint->getKey();

        return $mailer->send(
            (string) config('complain.review_admin_email'),
            'แจ้งกลับผู้ดูแลระบบเพื่อตรวจสอบข้อร้องเรียน '.$complaint->idsearch,
            "ผู้บริหารแจ้งกลับข้อร้องเรียนเพื่อให้ผู้ดูแลระบบตรวจสอบ\n\nเลขที่ข้อร้องเรียน: {$complaint->idsearch}\nสถานะ: แจ้งกลับผู้ดูแลระบบ\n\nข้อความจากผู้บริหาร:\n{$note}\n\nเปิดเรื่องนี้ได้ที่ {$link}"
        );
    }
}
