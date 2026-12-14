<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use App\Services\ComplaintMailer;
use Illuminate\Http\Request;

class LegacyMailController extends Controller
{
    public function complaint(Request $request, ComplaintMailer $mailer)
    {
        $email = trim((string) $request->query('email1', ''));
        $idsearch = trim((string) $request->query('idsearch', ''));

        $complaint = Complaint::query()->where('idsearch', $idsearch)->first();

        if ($complaint !== null && $email !== '' && strcasecmp((string) $complaint->email, $email) === 0) {
            $mailer->notifyNewComplaint($complaint);
        }

        return redirect()->route('home');
    }

    public function suggestion(Request $request, ComplaintMailer $mailer)
    {
        $suggestion = \App\Models\Suggestion::query()->find($request->integer('ids'));

        if ($suggestion !== null) {
            $mailer->notifyNewSuggestion($suggestion);
        }

        return redirect()->route('home');
    }
}
