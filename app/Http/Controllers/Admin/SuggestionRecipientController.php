<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SuggestionRecipient;
use App\Services\EofficeDirectory;
use Illuminate\Http\Request;
use Throwable;

class SuggestionRecipientController extends Controller
{
    public function index(EofficeDirectory $directory)
    {
        try {
            $people = $this->people($directory);
            $unavailable = false;
        } catch (Throwable $exception) {
            report($exception);
            $people = [];
            $unavailable = true;
        }

        return view('admin.suggestions.recipients', [
            'recipients' => SuggestionRecipient::query()->orderBy('name')->orderBy('email')->get(),
            'people' => $people,
            'unavailable' => $unavailable,
        ]);
    }

    public function store(Request $request, EofficeDirectory $directory)
    {
        $data = $request->validate([
            'username' => ['required', 'string', 'max:100'],
        ], [
            'username.required' => 'กรุณาเลือกบุคลากร',
        ]);

        $person = $directory->userByUsername(trim($data['username']));
        $email = strtolower(trim((string) ($person->email ?? '')));
        if ($person === null || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            return back()->withErrors([
                'username' => 'ไม่พบอีเมลของบุคลากรคนนี้ จึงกำหนดให้รับอีเมลไม่ได้',
            ]);
        }

        if (SuggestionRecipient::query()->where('email', $email)->exists()) {
            return back()->withErrors([
                'username' => 'บุคลากรคนนี้รับอีเมลข้อเสนอแนะอยู่แล้ว',
            ]);
        }

        SuggestionRecipient::query()->create([
            'email' => $email,
            'name' => $directory->displayName($person) ?: $email,
        ]);

        return redirect()
            ->route('admin.suggestions.recipients')
            ->with('status', 'เพิ่มผู้รับอีเมลข้อเสนอแนะแล้ว');
    }

    public function destroy(SuggestionRecipient $recipient)
    {
        $recipient->delete();

        return redirect()
            ->route('admin.suggestions.recipients')
            ->with('status', 'นำผู้รับอีเมลออกแล้ว');
    }

    private function people(EofficeDirectory $directory): array
    {
        $people = [];
        foreach ($directory->personnelChoices() as $person) {
            $label = $directory->personnelLabel($person);
            if ($label === '') {
                continue;
            }
            $people[] = [
                'username' => (string) $person->username,
                'label' => $label,
            ];
        }

        return $people;
    }
}
