<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class ProfilController extends Controller
{
    private function accountConfig(string $role): array
    {
        $configs = [
            'pelapor' => ['table' => 'pelapor_kehilangan', 'key' => 'id_pelapor'],
            'satpam' => ['table' => 'satpam', 'key' => 'id_satpam'],
            'admin_kampus' => ['table' => 'admin', 'key' => 'id_admin'],
            'super_admin' => ['table' => 'super_admin', 'key' => 'id_super_admin'],
        ];

        abort_unless(isset($configs[$role]), 403);

        return $configs[$role];
    }

    private function routePrefix(string $role): string
    {
        return match ($role) {
            'super_admin' => 'super-admin',
            'admin_kampus' => 'admin',
            'satpam' => 'satpam',
            'pelapor' => 'pelapor',
            default => abort(403),
        };
    }

    private function currentAccount(Request $request): object
    {
        $auth = $request->session()->get('auth', []);
        $role = $auth['role'] ?? '';
        $id = $auth['id'] ?? null;

        abort_unless($id && $role, 403);

        $config = $this->accountConfig($role);

        $account = DB::table($config['table'])
            ->where($config['key'], $id)
            ->first();

        abort_unless($account, 404);

        return $account;
    }

    public function show(Request $request)
    {
        $auth = $request->session()->get('auth', []);
        $role = $auth['role'] ?? '';
        $account = $this->currentAccount($request);

        $campus = null;

        if (in_array($role, ['satpam', 'admin_kampus'], true)) {
            $campus = DB::table('kampus')
                ->where('id_kampus', $account->id_kampus)
                ->value('nama_kampus');
        }

        $labels = [
            'pelapor' => 'Pelapor',
            'satpam' => 'Satpam',
            'admin_kampus' => 'Admin',
            'super_admin' => 'Super Admin',
        ];

        return view('shared.profil.index', [
            'layout' => match ($role) {
                'super_admin' => 'super-admin.layouts.app',
                'admin_kampus' => 'admin.layouts.app',
                'satpam' => 'satpam.layouts.app',
                'pelapor' => 'pelapor.layouts.app',
            },
            'account' => $account,
            'campus' => $campus,
            'roleLabel' => $labels[$role],
            'rolePrefix' => $this->routePrefix($role),
            'canEditName' => $role === 'pelapor',
            'canEditIdentity' => $role === 'super_admin',
        ]);
    }

    public function updateNama(Request $request)
    {
        $auth = $request->session()->get('auth', []);
        abort_unless(($auth['role'] ?? null) === 'pelapor', 403);

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
        ], [
            'nama.required' => 'Nama wajib diisi.',
            'nama.string' => 'Nama harus berupa teks.',
            'nama.max' => 'Nama maksimal 100 karakter.',
        ]);

        $config = $this->accountConfig('pelapor');

        DB::table($config['table'])
            ->where($config['key'], $auth['id'])
            ->update(['nama' => trim($validated['nama'])]);

        $request->session()->put('auth.nama', trim($validated['nama']));

        return redirect()
            ->route('pelapor.profil')
            ->with('success', 'Nama akun berhasil diperbarui.');
    }


    public function updateIdentitasSuperAdmin(Request $request)
    {
        $auth = $request->session()->get('auth', []);

        abort_unless(
            ($auth['role'] ?? null) === 'super_admin' && !empty($auth['id']),
            403
        );

        $emailInput = strtolower(trim((string) $request->input('email')));
        $request->merge(['email' => $emailInput]);

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'email' => [
                'required',
                'string',
                'email',
                'max:150',
                new \App\Rules\GunadarmaEmail(),
            ],
        ], [
            'nama.required' => 'Nama wajib diisi.',
            'nama.string' => 'Nama harus berupa teks.',
            'nama.max' => 'Nama maksimal 100 karakter.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'email.max' => 'Alamat email maksimal 150 karakter.',
        ]);

        $nama = trim($validated['nama']);
        $email = strtolower(trim($validated['email']));
        $id = $auth['id'];

        DB::transaction(function () use ($nama, $email, $id, $request) {
            $tables = [
                'super_admin',
                'admin',
                'satpam',
                'pelapor_kehilangan',
            ];

            foreach ($tables as $table) {
                $query = DB::table($table)->where('email', $email);

                if ($table === 'super_admin') {
                    $query->where('id_super_admin', '<>', $id);
                }

                if ($query->exists()) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'email' => 'Email sudah digunakan oleh akun lain. Gunakan email berbeda.',
                    ]);
                }
            }

            $updated = DB::table('super_admin')
                ->where('id_super_admin', $id)
                ->update([
                    'nama' => $nama,
                    'email' => $email,
                ]);

            if (!$updated) {
                $current = DB::table('super_admin')
                    ->where('id_super_admin', $id)
                    ->first();

                abort_unless(
                    $current &&
                    $current->nama === $nama &&
                    strtolower($current->email) === $email,
                    404
                );
            }

            $request->session()->put('auth.nama', $nama);
        });

        return redirect()
            ->route('super-admin.profil')
            ->with('success', 'Identitas akun Super Admin berhasil diperbarui.');
    }
    public function updatePassword(Request $request)
    {
        $auth = $request->session()->get('auth', []);
        $role = $auth['role'] ?? '';
        $account = $this->currentAccount($request);

        $validated = $request->validate([
            'password_sekarang' => ['required', 'string'],
            'password_baru' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'password_sekarang.required' => 'Kata sandi saat ini wajib diisi.',
            'password_baru.required' => 'Kata sandi baru wajib diisi.',
            'password_baru.min' => 'Kata sandi baru minimal 8 karakter.',
            'password_baru.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        if (!Hash::check($validated['password_sekarang'], $account->password_hash)) {
            return back()
                ->withErrors(['password_sekarang' => 'Kata sandi saat ini tidak sesuai.']);
        }

        $config = $this->accountConfig($role);

        DB::table($config['table'])
            ->where($config['key'], $auth['id'])
            ->update([
                'password_hash' => Hash::make($validated['password_baru']),
            ]);

        $request->session()->regenerate();

        return redirect()
            ->route($this->routePrefix($role) . '.profil')
            ->with('success', 'Kata sandi berhasil diperbarui.');
    }
}