<?php

namespace App\Http\Controllers;

use App\Models\PortalLoginLog;
use App\Models\PortalUser;
use App\Services\EofficeDirectory;
use App\Services\GoogleOAuth;
use App\Services\SuggestionAccess;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Throwable;

class GoogleAuthController extends Controller
{
    public function showLogin()
    {
        $user = Auth::guard('portal')->user();
        if ($user !== null) {
            return $this->homeFor($user);
        }

        return view('admin.login');
    }

    public function redirect(GoogleOAuth $google)
    {
        $state = Str::random(40);
        session(['google_oauth_state' => $state]);

        return redirect()->away($google->authorizationUrl($state));
    }

    public function callback(Request $request, GoogleOAuth $google, EofficeDirectory $directory)
    {
        $state = (string) $request->query('state', '');
        $expected = (string) session()->pull('google_oauth_state', '');

        if ($state === '' || $expected === '' || ! hash_equals($expected, $state)) {
            return redirect()->route('admin.login')->withErrors([
                'google' => 'การยืนยันตัวตนไม่สมบูรณ์ กรุณาลองใหม่',
            ]);
        }

        try {
            $profile = $google->userFromCode((string) $request->query('code', ''));
        } catch (Throwable) {
            return redirect()->route('admin.login')->withErrors([
                'google' => 'ไม่สามารถเข้าสู่ระบบด้วย Google ได้ กรุณาลองใหม่',
            ]);
        }

        $email = Str::lower(trim((string) ($profile['email'] ?? '')));
        $verified = filter_var($profile['email_verified'] ?? false, FILTER_VALIDATE_BOOLEAN);

        if ($email === '' || ! $verified || ! str_ends_with($email, '@kku.ac.th')) {
            return redirect()->route('admin.login')->withErrors([
                'google' => 'ใช้ได้เฉพาะบัญชี Google ของมหาวิทยาลัยขอนแก่นที่ได้รับการยืนยันแล้ว',
            ]);
        }

        $allowlist = array_map('strtolower', config('complain.admin_emails', []));
        $user = PortalUser::query()->where('email', $email)->first();
        $executive = $directory->executiveForEmail($email);

        if (in_array($email, $allowlist, true)) {
            $values = [
                'google_id' => (string) ($profile['sub'] ?? ''),
                'name' => (string) ($profile['name'] ?? $user?->name ?? $email),
                'role' => PortalUser::ROLE_ADMIN,
                'is_active' => true,
            ];
            if ($user === null) {
                $values['password'] = PortalUser::makePassword();
            }
            $user = PortalUser::query()->updateOrCreate(['email' => $email], $values);
        } elseif ($user?->isAdmin() && $user->is_active) {
            $user->forceFill([
                'google_id' => (string) ($profile['sub'] ?? $user->google_id),
                'name' => (string) ($profile['name'] ?? $user->name),
            ])->save();
        } elseif ($executive !== null) {
            $user = $this->executiveAccount($email, $profile, $executive, $user);
        } elseif ($user === null || ! $user->is_active) {
            return redirect()->route('admin.login')->withErrors([
                'google' => 'บัญชีนี้ยังไม่ได้รับสิทธิ์เข้าใช้งานระบบ',
            ]);
        } else {
            $user->forceFill([
                'google_id' => (string) ($profile['sub'] ?? $user->google_id),
                'name' => (string) ($profile['name'] ?? $user->name),
            ])->save();
        }

        Auth::guard('portal')->login($user);
        $request->session()->regenerate();
        $request->session()->forget('executive_impersonator');

        PortalLoginLog::query()->create([
            'portal_user_id' => $user->id,
            'email' => $user->email,
            'name' => $user->name,
            'ip_address' => $request->ip(),
            'user_agent' => Str::limit((string) $request->userAgent(), 255, ''),
            'logged_in_at' => now(),
        ]);

        return $this->homeFor($user);
    }

    private function executiveAccount(string $email, array $profile, object $executive, ?PortalUser $user): PortalUser
    {
        $values = [
            'google_id' => (string) ($profile['sub'] ?? ''),
            'name' => (string) ($profile['name'] ?? $email),
            'role' => PortalUser::ROLE_EXECUTIVE,
            'staff_username' => (string) $executive->username,
            'is_active' => true,
        ];

        if ($user === null) {
            $values['password'] = PortalUser::makePassword();

            return PortalUser::query()->create(['email' => $email] + $values);
        }

        $user->forceFill($values)->save();

        return $user;
    }

    private function homeFor(PortalUser $user)
    {
        if ($user->role === PortalUser::ROLE_EXECUTIVE && filled($user->staff_username)) {
            session([
                'executive_userid' => (string) $user->staff_username,
            ]);

            return $this->intendedReview() ?? redirect()->route('staff.home');
        }

        $executive = app(EofficeDirectory::class)->executiveForEmail((string) $user->email);
        $executiveUsername = trim((string) ($executive->username ?? ''));
        $complaintLink = $executiveUsername !== '' ? $this->intendedReview(false, true) : null;
        if ($complaintLink !== null) {
            session(['executive_userid' => $executiveUsername]);

            return $complaintLink;
        }

        session()->forget('executive_userid');

        if (app(SuggestionAccess::class)->allowed()) {
            return $this->intendedReview(true) ?? redirect()->route('admin.dashboard');
        }

        session()->forget('url.intended');

        return redirect()->route('admin.dashboard');
    }

    private function intendedReview(bool $suggestionsOnly = false, bool $complaintsOnly = false)
    {
        $intended = session('url.intended');
        if (! is_string($intended) || $intended === '') {
            return null;
        }

        $target = parse_url($intended);
        $app = parse_url(url('/'));
        $path = (string) ($target['path'] ?? '');
        $base = (string) ($app['path'] ?? '');
        if (($target['host'] ?? '') !== ($app['host'] ?? '') || ($target['scheme'] ?? '') !== ($app['scheme'] ?? '')) {
            return null;
        }
        if ($base !== '' && $base !== '/' && str_starts_with($path, rtrim($base, '/'))) {
            $path = substr($path, strlen(rtrim($base, '/'))) ?: '/';
        }
        $suggestion = str_starts_with($path, '/review/suggestions')
            || str_starts_with($path, '/notification3.php')
            || str_starts_with($path, '/suggestion/review');
        $complaint = str_starts_with($path, '/notification1.php')
            || str_starts_with($path, '/notification.php')
            || (str_starts_with($path, '/review') && ! str_starts_with($path, '/review/suggestions'));
        $allowed = match (true) {
            $suggestionsOnly => $suggestion,
            $complaintsOnly => $complaint,
            default => $suggestion || $complaint || str_starts_with($path, '/review'),
        };
        if (! $allowed) {
            return null;
        }

        session()->forget('url.intended');

        return redirect()->to($intended);
    }

    public function logout(Request $request)
    {
        Auth::guard('portal')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}
