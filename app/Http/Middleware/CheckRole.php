<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if ($user === null) {
            if ($request->wantsJson()) {
                abort(401, 'Najskôr sa prihlás.');
            }

            return redirect()->route('login')->with('error', 'Najskôr sa prihlás.');
        }

        if (! $user->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            if ($request->wantsJson()) {
                return response()->json(['message' => 'Účet je deaktivovaný.'], 403);
            }

            return redirect()->route('login')->with('error', 'Váš účet je deaktivovaný.');
        }

        abort_unless(in_array($user->role, $roles, true), 403, 'Na túto akciu nemáš oprávnenie.');

        return $next($request);
    }
}
