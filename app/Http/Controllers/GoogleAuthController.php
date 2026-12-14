<?php

namespace App\Http\Controllers;

use App\Models\PortalLoginLog;
use App\Models\PortalUser;
use App\Services\GoogleOAuth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Throwable;

class GoogleAuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::guard('portal')->check()) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.login');
    }

    public function redirect(GoogleOAuth $google)
    {
        $state = Str::random(40);
        session(['google_oauth_state' => $state]);

        return redirect()->away($google->authorizationUrl($state));
    }

    public function callback(Request $request, GoogleOAuth $google)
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

        if (in_array($email, $allowlist, true)) {
            $values = [
                'google_id' => (string) ($profile['sub'] ?? ''),
                'name' => (string) ($profile['name'] ?? $email),
                'role' => PortalUser::ROLE_ADMIN,
                'is_active' => true,
            ];
            if ($user === null) {
                $values['password'] = PortalUser::makePassword();
            }
            $user = PortalUser::query()->updateOrCreate(['email' => $email], $values);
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

        PortalLoginLog::query()->create([
            'portal_user_id' => $user->id,
            'email' => $user->email,
            'name' => $user->name,
            'ip_address' => $request->ip(),
            'user_agent' => Str::limit((string) $request->userAgent(), 255, ''),
            'logged_in_at' => now(),
        ]);

        return redirect()->route('admin.dashboard');
    }

    public function logout(Request $request)
    {
        Auth::guard('portal')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}
