<?php

namespace App\Services;

use App\Models\PortalUser;
use App\Models\SuggestionRecipient;
use Illuminate\Support\Facades\Auth;

class SuggestionAccess
{
    public function __construct(private EofficeDirectory $directory) {}

    public function allowed(): bool
    {
        return $this->email() !== null;
    }

    public function email(): ?string
    {
        foreach ($this->candidates() as $email) {
            if (SuggestionRecipient::includes($email)) {
                return $email;
            }
        }

        return null;
    }

    private function candidates(): array
    {
        $emails = [];
        $user = Auth::guard('portal')->user();
        if ($user instanceof PortalUser && $user->is_active) {
            $emails[] = strtolower(trim((string) $user->email));
            if (filled($user->staff_username)) {
                $emails[] = $this->officeEmail((string) $user->staff_username);
            }
        }

        $acting = trim((string) session('executive_userid', ''));
        if ($acting !== '') {
            $emails[] = $this->officeEmail($acting);
        }

        $emails[] = strtolower(trim((string) session('executive_impersonator_email', '')));

        return array_values(array_unique(array_filter($emails)));
    }

    private function officeEmail(string $username): string
    {
        $person = $this->directory->userByUsername($username);

        return strtolower(trim((string) ($person->email ?? '')));
    }
}
