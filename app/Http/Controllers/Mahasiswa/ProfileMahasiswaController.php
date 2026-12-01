<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Faculty;
use App\Models\Major;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

/**
 * Halaman "Profil Saya" untuk mahasiswa.
 *
 * Mahasiswa hanya dapat mengubah datanya sendiri (diambil dari auth user,
 * bukan dari ID di URL), sehingga tidak ada risiko mengubah profil orang lain.
 * Batch dan kode mahasiswa hanya bisa diubah oleh admin.
 */
class ProfileMahasiswaController extends Controller
{
    public function edit(Request $request)
    {
        $user = $request->user();
        $profile = $user->profile()->with(['batch', 'faculty', 'major'])->first();

        return view('mahasiswa.profile.edit', [
            'user' => $user,
            'profile' => $profile,
            'faculties' => Faculty::orderBy('name')->get(['faculty_id', 'name']),
            'majors' => Major::orderBy('name')->get(['major_id', 'faculty_id', 'name']),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();
        $profile = $user->profile;

        $rules = [
            'name' => ['required', 'string', 'max:150'],
            'username' => [
                'required', 'string', 'max:50', 'alpha_dash:ascii',
                Rule::unique('users', 'username')->ignore($user->user_id, 'user_id'),
            ],
            'email' => [
                'required', 'string', 'email', 'max:254',
                Rule::unique('users', 'email')->ignore($user->user_id, 'user_id'),
            ],
        ];

        // Data akademik hanya divalidasi jika mahasiswa sudah punya profile
        // (profile dibuat oleh admin).
        if ($profile) {
            $rules += [
                'faculty_id' => ['required', 'exists:faculties,faculty_id'],
                'major_id' => [
                    'required',
                    // Prodi harus milik fakultas yang dipilih.
                    Rule::exists('majors', 'major_id')
                        ->where('faculty_id', $request->input('faculty_id')),
                ],
                'nim' => [
                    'required', 'string', 'max:20',
                    Rule::unique('profiles', 'nim')
                        ->ignore($profile->profile_id, 'profile_id'),
                ],
                'portfolio' => ['nullable', 'string', 'max:2000'],
            ];
        }

        $validated = $request->validate($rules, [
            'major_id.exists' => 'Program studi tidak sesuai dengan fakultas yang dipilih.',
            'username.alpha_dash' => 'Username hanya boleh berisi huruf, angka, strip, dan garis bawah.',
        ]);

        try {
            DB::transaction(function () use ($user, $profile, $validated) {
                $user->update([
                    'name' => $validated['name'],
                    'username' => $validated['username'],
                    'email' => $validated['email'],
                ]);

                if ($profile) {
                    $profile->update([
                        'faculty_id' => $validated['faculty_id'],
                        'major_id' => $validated['major_id'],
                        'nim' => $validated['nim'],
                        'portfolio' => $validated['portfolio'] ?? null,
                    ]);
                }
            });
        } catch (\Throwable $e) {
            report($e);

            return back()->withInput()
                ->with('error', 'Profil gagal diperbarui. Silakan coba lagi.');
        }

        return redirect()
            ->route('mahasiswa.profile.edit')
            ->with('success', 'Profil berhasil diperbarui.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        // Error password dipisah ke bag "password" agar tidak bercampur
        // dengan error form profil di halaman yang sama.
        $validated = $request->validateWithBag('password', [
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
        ], [
            'current_password.current_password' => 'Password saat ini tidak sesuai.',
        ]);

        // Cast "hashed" pada model User otomatis meng-hash password.
        $request->user()->update(['password' => $validated['password']]);

        return redirect()
            ->route('mahasiswa.profile.edit')
            ->with('success_password', 'Password berhasil diubah.');
    }
}
