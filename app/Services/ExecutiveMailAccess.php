<?php

namespace App\Services;

use App\Models\Complaint;
use App\Models\ExecutiveMailToken;
use App\Models\PortalUser;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ExecutiveMailAccess
{
    public const COOKIE = 'executive_mail';

    public function url(int $complaintId, string $username): string
    {
        $token = bin2hex(random_bytes(32));

        ExecutiveMailToken::query()->create([
            'complaint_id' => $complaintId,
            'username' => $username,
            'token_hash' => hash('sha256', $token),
            'expires_at' => now()->addDays(30),
        ]);

        return rtrim((string) config('complain.public_url'), '/')
            .'/notification1.php?id='.$complaintId.'&t='.$token;
    }

    public function claim(Request $request, EofficeDirectory $directory, Complaint $complaint): RedirectResponse
    {
        $token = strtolower(trim((string) $request->query('t', '')));
        if (! preg_match('/^[a-f0-9]{64}$/', $token)) {
            return $this->deny();
        }

        $secretForCookie = null;
        $allowed = DB::transaction(function () use ($request, $directory, $complaint, $token, &$secretForCookie) {
            $row = ExecutiveMailToken::query()
                ->where('token_hash', hash('sha256', $token))
                ->where('complaint_id', $complaint->getKey())
                ->lockForUpdate()
                ->first();

            if ($row === null || $row->expires_at->isPast()) {
                return false;
            }

            $viewer = $this->assignee($directory, $complaint, (string) $row->username);
            if ($viewer === null) {
                return false;
            }

            $secret = strtolower(trim((string) $request->cookie(self::COOKIE, '')));
            $secretHash = preg_match('/^[a-f0-9]{64}$/', $secret) ? hash('sha256', $secret) : '';
            $bound = ExecutiveMailToken::query()
                ->where('username', $row->username)
                ->whereNotNull('browser_hash')
                ->where('expires_at', '>', now())
                ->lockForUpdate()
                ->value('browser_hash');
            $sessionUser = trim((string) session('executive_userid', ''));
            $sameAccount = $this->loggedInExecutiveUsername($directory) === (string) $row->username;
            $sameBrowser = $sameAccount || ($sessionUser !== '' && $sessionUser === (string) $row->username);

            if ($row->browser_hash === null) {
                if (is_string($bound) && $bound !== '') {
                    $cookieMatches = $secretHash !== '' && hash_equals($bound, $secretHash);
                    if (! $cookieMatches && ! $sameBrowser) {
                        return false;
                    }
                    $row->browser_hash = $bound;
                } else {
                    $secretForCookie = bin2hex(random_bytes(32));
                    $row->browser_hash = hash('sha256', $secretForCookie);
                }
                $row->save();
            } elseif (($secretHash === '' || ! hash_equals((string) $row->browser_hash, $secretHash)) && ! $sameBrowser) {
                return false;
            }

            session(['executive_userid' => (string) $viewer->username]);

            return true;
        });

        if (! $allowed && $this->bindLoggedInAssignee($directory, $complaint) === null) {
            return $this->deny();
        }

        $redirect = redirect()->route('staff.complaint', ['id' => $complaint->getKey()]);
        if (is_string($secretForCookie)) {
            $redirect->withCookie($this->cookie($secretForCookie, $request));
        }

        return $redirect;
    }

    public function viewer(Request $request, EofficeDirectory $directory): ?object
    {
        $sessionUser = trim((string) session('executive_userid', ''));
        if ($sessionUser !== '') {
            $viewer = $this->knownExecutive($directory, $sessionUser);
            if ($viewer !== null) {
                return $viewer;
            }
            session()->forget('executive_userid');
        }

        $secret = strtolower(trim((string) $request->cookie(self::COOKIE, '')));
        if (! preg_match('/^[a-f0-9]{64}$/', $secret)) {
            return null;
        }

        $username = ExecutiveMailToken::query()
            ->where('browser_hash', hash('sha256', $secret))
            ->where('expires_at', '>', now())
            ->value('username');

        if (! is_string($username) || $username === '') {
            return null;
        }

        $viewer = $this->knownExecutive($directory, $username);
        if ($viewer === null) {
            return null;
        }

        session(['executive_userid' => (string) $viewer->username]);

        return $viewer;
    }

    private function bindLoggedInAssignee(EofficeDirectory $directory, Complaint $complaint): ?object
    {
        $username = $this->loggedInExecutiveUsername($directory);
        if ($username === null) {
            return null;
        }

        $viewer = $this->assignee($directory, $complaint, $username);
        if ($viewer === null) {
            return null;
        }

        session(['executive_userid' => (string) $viewer->username]);

        return $viewer;
    }

    private function loggedInExecutiveUsername(EofficeDirectory $directory): ?string
    {
        $user = Auth::guard('portal')->user();
        if (! $user instanceof PortalUser || ! $user->is_active) {
            return null;
        }

        $match = $directory->executiveForEmail((string) $user->email);
        $username = trim((string) ($match->username ?? ''));
        if ($username !== '') {
            return $username;
        }

        if (filled($user->staff_username) && $directory->executiveUsingUsername((string) $user->staff_username) !== null) {
            return (string) $user->staff_username;
        }

        return null;
    }

    public function deny(): RedirectResponse
    {
        return redirect()
            ->route('staff.home')
            ->withErrors([
                'complaint' => 'เปิดหน้านี้ไม่ได้ ลิงก์นี้ใช้ได้เฉพาะผู้บริหารที่เป็นผู้รับอีเมลจากระบบ',
            ]);
    }

    private function assignee(EofficeDirectory $directory, Complaint $complaint, string $username): ?object
    {
        $viewer = $this->knownExecutive($directory, $username);
        if ($viewer === null || ! in_array((string) $viewer->username, $complaint->assigneeUsernames(), true)) {
            return null;
        }

        return $viewer;
    }

    private function knownExecutive(EofficeDirectory $directory, string $username): ?object
    {
        if ($username === '' || strlen($username) > 50 || strpbrk($username, ", %\r\n\\") !== false) {
            return null;
        }

        $viewer = $directory->userByUsername($username);
        if ($viewer === null || trim((string) ($viewer->username ?? '')) === '') {
            return null;
        }

        return $viewer;
    }

    private function cookie(string $secret, Request $request): \Symfony\Component\HttpFoundation\Cookie
    {
        return cookie(
            self::COOKIE,
            $secret,
            60 * 24 * 30,
            '/',
            null,
            $request->isSecure(),
            true,
            false,
            'lax'
        );
    }
}
