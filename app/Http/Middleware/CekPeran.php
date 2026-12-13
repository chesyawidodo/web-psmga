<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CekPeran
{
    public function handle(
        Request $request,
        Closure $next,
        ...$peran
    ) {
        if (!Auth::check()) {
            return redirect('/login');
        }

        if (!in_array(Auth::user()->peran, $peran)) {
            abort(403, 'Anda tidak memiliki akses.');
        }

        return $next($request);
    }
}