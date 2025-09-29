<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;

class LoginRedirectController extends Controller
{
    public function redirect(): RedirectResponse
    {
        $user = Auth::user();

        if ($user->hasRole('admin')) {
            return redirect()->route('admin.dashboard');
        } elseif ($user->hasRole('manajer')) {
            return redirect()->route('manajer.dashboard');
        } elseif ($user->hasRole('staf')) {
            return redirect()->route('staf.dashboard');
        } elseif ($user->hasRole('user')) {
            return redirect()->route('user.dashboard');
        }

        // Fallback jika user tidak punya role
        return redirect('/profile');
    }
}
