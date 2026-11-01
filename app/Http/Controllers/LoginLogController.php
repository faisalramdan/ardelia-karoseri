<?php

namespace App\Http\Controllers;

use App\Models\LoginLog;
use App\Models\User;
use Illuminate\Http\Request;

class LoginLogController extends Controller
{
    public function index(Request $request)
    {
        $query = LoginLog::with('user')
            ->latest('login_at');

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('login_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('login_at', '<=', $request->date_to);
        }

        $loginLogs = $query->paginate(15)->withQueryString();

        $users = User::orderBy('name')->get();

        return view('login-logs.index', compact(
            'loginLogs',
            'users'
        ));
    }

    public function show(LoginLog $loginLog)
    {
        $loginLog->load('user');

        return view('login-logs.show', compact('loginLog'));
    }
}
