<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use App\Models\ComplaintCategory;
use App\Services\ComplaintMailer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class ComplaintManageController extends Controller
{
    public function create()
    {
        return view('admin.complaints.form', [
            'complaint' => new Complaint,
            'categories' => ComplaintCategory::publicList(),
            'senderTypes' => config('complain.sender_types'),
        ]);
    }

    public function store(Request $request, ComplaintMailer $mailer)
    {
        $data = $this->validated($request, true);
        $category = ComplaintCategory::query()->findOrFail($data['cat_id']);
        $approved = $data['entry_mode'] === 'approved';
        $now = now();
        $admin = Auth::guard('portal')->user();
        $note = 'ผู้ดูแลระบบบันทึกเรื่องนี้เป็นเรื่องที่อนุมัติแล้ว';

        $complaint = Complaint::query()->create([
            'cat_id' => $category->id,
            'topic' => $category->title_name,
            'detail' => trim($data['detail']),
            'name' => trim((string) ($data['name'] ?? '')),
            'type_id' => $data['type_id'] ?? null,
            'address' => '',
            'tel' => trim((string) ($data['tel'] ?? '')),
            'email' => trim((string) ($data['email'] ?? '')),
            'status' => $approved ? Complaint::STATUS_DONE : Complaint::STATUS_WAITING,
            'tomaster' => (string) $category->user_ex,
            'write_date' => $now,
            'notification' => $approved ? 1 : 0,
            'notification_detail' => $approved ? $note : null,
            'notification_detail_master' => $approved ? $note : null,
            'file' => null,
            'idsearch' => Complaint::nextTrackingNumber($now),
            'username' => mb_substr((string) $admin->email, 0, 200),
            'formmaster' => $approved ? $admin->email : null,
            'formmasterdate' => $approved ? $now : null,
        ]);

        if (! $approved) {
            $mailer->notifyNewComplaint($complaint);
        }

        return redirect()
            ->route('admin.complaints.show', $complaint)
            ->with('status', $approved
                ? 'บันทึกข้อร้องเรียนเป็นอนุมัติแล้ว และเข้าสู่ระบบเรียบร้อย'
                : 'เพิ่มข้อร้องเรียนแล้ว และส่งให้ผู้บริหารพิจารณา');
    }

    public function edit(Complaint $complaint)
    {
        $categories = ComplaintCategory::publicList();

        if (! $categories->contains('id', $complaint->cat_id)) {
            $current = ComplaintCategory::query()->find($complaint->cat_id);
            if ($current) {
                $categories->prepend($current);
            }
        }

        return view('admin.complaints.form', [
            'complaint' => $complaint,
            'categories' => $categories,
            'senderTypes' => config('complain.sender_types'),
        ]);
    }

    public function update(Request $request, Complaint $complaint)
    {
        $data = $this->validated($request, false);
        $category = ComplaintCategory::query()->findOrFail($data['cat_id']);
        $status = (string) $data['status'];
        $note = trim((string) ($data['notification_detail'] ?? ''));
        $admin = Auth::guard('portal')->user();

        if ($status === Complaint::STATUS_DONE && $note === '') {
            $note = $complaint->notification_detail_master
                ?: 'ผู้ดูแลระบบบันทึกสถานะดำเนินการเรียบร้อย';
        }

        $complaint->fill([
            'cat_id' => $category->id,
            'topic' => $category->title_name,
            'detail' => trim($data['detail']),
            'name' => trim((string) ($data['name'] ?? '')),
            'type_id' => $data['type_id'] ?: null,
            'tel' => trim((string) ($data['tel'] ?? '')),
            'email' => trim((string) ($data['email'] ?? '')),
            'status' => $status,
            'notification_detail' => $note !== '' ? $note : null,
            'notification_detail_master' => $note !== '' ? $note : null,
        ]);

        if ($status === Complaint::STATUS_DONE) {
            $complaint->notification = 1;
            $complaint->formmaster = $complaint->formmaster ?: $admin->email;
            $complaint->formmasterdate = $complaint->formmasterdate ?: now();
        }

        $complaint->save();

        return redirect()
            ->route('admin.complaints.show', $complaint)
            ->with('status', 'บันทึกการแก้ไขข้อร้องเรียนแล้ว');
    }

    public function destroy(Complaint $complaint)
    {
        $complaint->delete();

        return redirect()
            ->route('admin.complaints.index')
            ->with('status', 'ลบข้อร้องเรียนออกจากระบบแล้ว');
    }

    private function validated(Request $request, bool $creating): array
    {
        $rules = [
            'cat_id' => ['required', 'integer', 'exists:title,id'],
            'name' => ['nullable', 'string', 'max:255'],
            'type_id' => ['nullable', 'integer', 'in:1,2,3,4'],
            'tel' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'detail' => ['required', 'string', 'max:5000'],
        ];

        if ($creating) {
            $rules['entry_mode'] = ['required', Rule::in(['review', 'approved'])];
        } else {
            $rules['status'] = ['required', Rule::in([
                Complaint::STATUS_WAITING,
                Complaint::STATUS_WORKING,
                Complaint::STATUS_DONE,
            ])];
            $rules['notification_detail'] = ['nullable', 'string', 'max:5000'];
        }

        return $request->validate($rules, [
            'cat_id.required' => 'กรุณาเลือกประเภทที่ร้องเรียน',
            'detail.required' => 'กรุณากรอกรายละเอียดเรื่องที่เสนอ',
            'email.email' => 'รูปแบบอีเมลไม่ถูกต้อง',
            'entry_mode.required' => 'กรุณาเลือกวิธีนำเรื่องเข้าสู่ระบบ',
            'status.required' => 'กรุณาเลือกสถานะ',
        ]);
    }
}
