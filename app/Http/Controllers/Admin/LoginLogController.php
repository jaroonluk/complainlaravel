<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PortalLoginLog;

class LoginLogController extends Controller
{
    public function index()
    {
        $logs = PortalLoginLog::query()->orderByDesc('logged_in_at')->paginate(20);

        return view('admin.logins.index', compact('logs'));
    }
}
