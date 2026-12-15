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
        if (session('executive_impersonator')) {
            $email = strtolower(trim((string) session('executive_impersonator_email', '')));

            return $email !== '' ? [$email] : [];
        }

        $user = Auth::guard('portal')->user();
        if (! $user instanceof PortalUser || ! $user->is_active || $user->role !== PortalUser::ROLE_EXECUTIVE) {
            return [];
        }

        $emails = [strtolower(trim((string) $user->email))];
        if (filled($user->staff_username)) {
            $person = $this->directory->userByUsername((string) $user->staff_username);
            $office = strtolower(trim((string) ($person->email ?? '')));
            if ($office !== '') {
                $emails[] = $office;
            }
        }

        return array_values(array_unique(array_filter($emails)));
    }
}
