<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\AdminKampus;
use App\Models\Satpam;

class RoleMiddleware
{
    public function handle(
        Request $request,
        Closure $next,
        string ...$roles
    ): Response {
        $auth = $request->session()->get('auth');

        if (!$auth || !isset($auth['role'], $auth['id'])) {
            return redirect()->route('login');
        }

        if (!in_array($auth['role'], $roles, true)) {
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }

        if ($auth['role'] === 'admin_kampus') {
            $akunAktif = AdminKampus::where('id_admin', $auth['id'])
                ->where('status_aktif', true)
                ->exists();
        } elseif ($auth['role'] === 'satpam') {
            $akunAktif = Satpam::where('id_satpam', $auth['id'])
                ->where('status_aktif', true)
                ->exists();
        } else {
            $akunAktif = true;
        }

        if (!$akunAktif) {
            $request->session()->forget('auth');
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return redirect()->route('login')->withErrors([
                'email' => 'Akun sedang dinonaktifkan. Silakan hubungi administrator.',
            ]);
        }

        return $next($request);
    }
}
