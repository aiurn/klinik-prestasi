<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Models\Competition;
use App\Models\Post;
use App\Models\RoleRequirement;
use App\Models\Team;
use App\Models\TeamMember;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Response;

class PostMahasiswaController extends Controller
{
    // Menampilkan daftar rekrutmen milik mahasiswa.
    public function index()
    {
        $profile = Auth::user()->profile;

        if (!$profile) {
            abort(403, 'Profil mahasiswa belum tersedia.');
        }

        $posts = Post::with([
            'competition',
            'roleRequirements',
        ])
            ->where('profile_id', $profile->profile_id)
            ->withCount([
                'responses as pending_count' => function ($query) {
                    $query->where('status', 'Pending');
                },
                'responses as accepted_count' => function ($query) {
                    $query->where('status', 'Accepted');
                },
                'responses as rejected_count' => function ($query) {
                    $query->where('status', 'Rejected');
                },
            ])
            ->latest('post_date')
            ->paginate(9);

        return view(
            'mahasiswa.posts.index',
            compact('posts')
        );
    }

    // Menampilkan form pembuatan postingan.
    public function create()
    {
        $competitions = Competition::orderBy(
            'competition_name'
        )->get();

        return view('mahasiswa.posts.create', compact('competitions'));
    }

    // Menyimpan postingan rekrutmen.
    public function store(Request $request)
    {
        $validated = $request->validate([
            'competition_id' => 'required|exists:competitions,competition_id',
            'quota' => 'required|integer|min:1',
            'deadline' => 'required|date|after_or_equal:today',
            'description' => 'nullable|string',

            'requirements' => 'required|array',
            'requirements.*.required_role' => 'required|string|max:255',
            'requirements.*.required_skill' => 'required|string|max:255',
            'requirements.*.portfolio_requirement' => 'required|boolean',
        ]);

        // Jumlah posisi harus sama dengan kuota tambahan.
        if (count($validated['requirements']) != $validated['quota']) {
            return back()
                ->withInput()
                ->withErrors([
                    'requirements' => 'Jumlah posisi harus sama dengan kuota anggota tambahan.'
                ]);
        }

        $profile = Auth::user()->profile;

        if (!$profile) {
            return back()->withErrors([
                'profile' => 'Profil mahasiswa tidak ditemukan.'
            ])->withInput();
        }

        DB::beginTransaction();

        try {
            // 1. Membuat postingan rekrutmen.
            $post = Post::create([
                'profile_id' => $profile->profile_id,
                'competition_id' => $validated['competition_id'],
                'quota' => $validated['quota'],
                'filled_quota' => 0,
                'post_date' => now()->toDateString(),
                'deadline' => $validated['deadline'],
                'description' => $validated['description'] ?? null,
            ]);

            // 2. Membuat posisi yang dibutuhkan.
            foreach ($validated['requirements'] as $requirement) {
                RoleRequirement::create([
                    'post_id' => $post->post_id,
                    'required_role' => $requirement['required_role'],
                    'required_skill' => $requirement['required_skill'],
                    'portfolio_requirement' => $requirement['portfolio_requirement'],
                    'slot_status' => 'Open',
                ]);
            }

            // 3. Membuat tim.
            $team = Team::create([
                'competition_id' => $validated['competition_id'],
                'post_id' => $post->post_id,
            ]);

            // 4. Memasukkan pembuat postingan sebagai ketua tim.
            TeamMember::create([
                'team_id' => $team->team_id,
                'profile_id' => $profile->profile_id,
                'team_role' => 'Ketua Tim',
                'status' => 'Active',
                'joined_at' => now(),
            ]);

            DB::commit();

            return redirect()
                ->route('mahasiswa.posts.index')
                ->with('success', 'Postingan rekrutmen berhasil dibuat.');
        } catch (\Throwable $th) {
            DB::rollBack();

            return back()
                ->withInput()
                ->with('error', 'Gagal membuat postingan: ' . $th->getMessage());
        }
    }


    public function show($postId)
    {
        $profile = Auth::user()->profile;

        if (!$profile) {
            abort(403, 'Profil mahasiswa belum tersedia.');
        }

        // Hanya pemilik postingan yang boleh melihat detail rekrutmen.
        $post = Post::with([
            'competition',
            'roleRequirements',
            'responses.profile.user',
            'responses.profile.batch',
            'responses.profile.faculty',
            'responses.profile.major',
            'responses.roleRequirement',
            'teams.teamMembers.profile.user',
        ])->where('profile_id', $profile->profile_id)
            ->findOrFail($postId);

        return view('mahasiswa.posts.show', compact('post'));
    }


    // Menampilkan form edit postingan rekrutmen.
    public function edit($postId)
    {
        $profile = Auth::user()->profile;

        if (!$profile) {
            abort(403, 'Profil mahasiswa belum tersedia.');
        }

        // Hanya pemilik postingan yang boleh mengedit.
        $post = Post::with('roleRequirements')
            ->where('profile_id', $profile->profile_id)
            ->findOrFail($postId);

        $competitions = Competition::orderBy('competition_name')->get();

        return view('mahasiswa.posts.edit', compact(
            'post',
            'competitions'
        ));
    }


    // Memperbarui postingan rekrutmen.
    public function update(Request $request, $postId)
    {
        $profile = Auth::user()->profile;

        if (!$profile) {
            abort(403, 'Profil mahasiswa belum tersedia.');
        }

        $validated = $request->validate([
            'competition_id' => 'required|exists:competitions,competition_id',
            'quota' => 'required|integer|min:1',
            'deadline' => 'required|date|after_or_equal:today',
            'description' => 'nullable|string',

            'requirements' => 'required|array|min:1',
            'requirements.*.role_requirement_id' => 'nullable|integer',
            'requirements.*.required_role' => 'required|string|max:255',
            'requirements.*.required_skill' => 'required|string|max:255',
            'requirements.*.portfolio_requirement' => 'required|boolean',
        ]);

        DB::transaction(function () use ($validated, $profile, $postId) {

            // Kunci postingan agar perubahan kuota tidak bertabrakan
            // dengan proses penerimaan pelamar.
            $post = Post::where('profile_id', $profile->profile_id)
                ->lockForUpdate()
                ->findOrFail($postId);

            $roles = RoleRequirement::where('post_id', $post->post_id)
                ->lockForUpdate()
                ->get();

            $filledQuota = (int) $post->filled_quota;
            $quotaTerpenuhi = $filledQuota >= (int) $post->quota;

            $newQuota = (int) $validated['quota'];
            $requirements = $validated['requirements'];

            // Jumlah posisi harus sesuai kuota.
            if (count($requirements) !== $newQuota) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'requirements' => 'Jumlah posisi harus sama dengan kuota anggota tambahan.',
                ]);
            }

            // Kuota tidak boleh lebih kecil dari jumlah anggota yang diterima.
            if ($newQuota < $filledQuota) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'quota' => "Kuota minimal {$filledQuota}, karena sudah ada {$filledQuota} anggota yang diterima.",
                ]);
            }

            $existingRoleIds = $roles->pluck('role_requirement_id')
                ->map(fn($id) => (int) $id)
                ->all();

            $submittedRoleIds = collect($requirements)
                ->pluck('role_requirement_id')
                ->filter(fn($id) => !empty($id))
                ->map(fn($id) => (int) $id)
                ->values()
                ->all();

            // Pastikan ID posisi yang dikirim memang milik postingan ini.
            foreach ($submittedRoleIds as $roleId) {
                if (!in_array($roleId, $existingRoleIds, true)) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'requirements' => 'Terdapat posisi yang tidak valid.',
                    ]);
                }
            }

            // Posisi yang sudah terisi wajib dipertahankan.
            $filledRoleIds = $roles
                ->where('slot_status', 'Filled')
                ->pluck('role_requirement_id')
                ->map(fn($id) => (int) $id)
                ->all();

            foreach ($filledRoleIds as $filledRoleId) {
                if (!in_array($filledRoleId, $submittedRoleIds, true)) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'requirements' => 'Posisi yang sudah terisi tidak boleh dihapus.',
                    ]);
                }
            }

            // Jika semua kuota sudah terpenuhi, jumlah posisi dan kuota terkunci.
            if ($quotaTerpenuhi) {
                if (
                    $newQuota !== (int) $post->quota ||
                    count($requirements) !== $roles->count() ||
                    count($submittedRoleIds) !== count($existingRoleIds) ||
                    array_diff($existingRoleIds, $submittedRoleIds) ||
                    array_diff($submittedRoleIds, $existingRoleIds)
                ) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'quota' => 'Kuota dan jumlah posisi tidak dapat diubah karena seluruh kuota sudah terpenuhi.',
                    ]);
                }
            }

            // Periksa posisi yang akan dihapus.
            $rolesToDelete = $roles->whereNotIn(
                'role_requirement_id',
                $submittedRoleIds
            );

            foreach ($rolesToDelete as $role) {
                if ($role->slot_status === 'Filled') {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'requirements' => 'Posisi yang sudah terisi tidak boleh dihapus.',
                    ]);
                }

                // Posisi yang sudah memiliki riwayat lamaran tidak dihapus
                // agar relasi data Response tetap aman.
                if (Response::where(
                    'role_requirement_id',
                    $role->role_requirement_id
                )->exists()) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'requirements' => 'Posisi yang sudah memiliki riwayat lamaran tidak dapat dihapus.',
                    ]);
                }
            }

            // Memperbarui informasi utama postingan.
            $post->update([
                'competition_id' => $validated['competition_id'],
                'quota' => $quotaTerpenuhi ? $post->quota : $newQuota,
                'deadline' => $validated['deadline'],
                'description' => $validated['description'] ?? null,
            ]);

            // Memperbarui atau membuat posisi.
            foreach ($requirements as $requirement) {
                if (!empty($requirement['role_requirement_id'])) {
                    $role = $roles->firstWhere(
                        'role_requirement_id',
                        $requirement['role_requirement_id']
                    );

                    $role->update([
                        'required_role' => $requirement['required_role'],
                        'required_skill' => $requirement['required_skill'],
                        'portfolio_requirement' => $requirement['portfolio_requirement'],
                    ]);
                } else {
                    // Posisi baru hanya boleh dibuat jika kuota belum terpenuhi.
                    if ($quotaTerpenuhi) {
                        throw \Illuminate\Validation\ValidationException::withMessages([
                            'requirements' => 'Posisi baru tidak dapat ditambahkan karena kuota sudah terpenuhi.',
                        ]);
                    }

                    RoleRequirement::create([
                        'post_id' => $post->post_id,
                        'required_role' => $requirement['required_role'],
                        'required_skill' => $requirement['required_skill'],
                        'portfolio_requirement' => $requirement['portfolio_requirement'],
                        'slot_status' => 'Open',
                    ]);
                }
            }

            // Menghapus posisi yang tidak lagi digunakan.
            if (!$quotaTerpenuhi) {
                foreach ($rolesToDelete as $role) {
                    $role->delete();
                }
            }

            // Menyesuaikan kompetisi pada tim yang sudah dibuat.
            Team::where('post_id', $post->post_id)->update([
                'competition_id' => $validated['competition_id'],
            ]);
        });

        return redirect()
            ->route('mahasiswa.posts.show', $postId)
            ->with('success', 'Postingan rekrutmen berhasil diperbarui.');
    }


    // Menghapus postingan rekrutmen.
    public function destroy($postId)
    {
        $profile = Auth::user()->profile;

        if (!$profile) {
            abort(403, 'Profil mahasiswa belum tersedia.');
        }

        $berhasilDihapus = DB::transaction(function () use ($postId, $profile) {

            // Memastikan postingan milik mahasiswa yang login.
            $post = Post::where('profile_id', $profile->profile_id)
                ->lockForUpdate()
                ->findOrFail($postId);

            // Postingan tidak boleh dihapus jika sudah memiliki Response.
            $sudahAdaResponse = Response::where('post_id', $post->post_id)
                ->exists();

            if ($sudahAdaResponse) {
                return false;
            }

            // Mengambil ID tim yang terkait dengan postingan.
            $teamIds = Team::where('post_id', $post->post_id)
                ->pluck('team_id');

            // Menghapus anggota tim terlebih dahulu.
            TeamMember::whereIn('team_id', $teamIds)->delete();

            // Menghapus tim.
            Team::where('post_id', $post->post_id)->delete();

            // Menghapus posisi yang dibuka.
            RoleRequirement::where('post_id', $post->post_id)->delete();

            // Menghapus postingan.
            $post->delete();

            return true;
        });

        if (!$berhasilDihapus) {
            return redirect()
                ->route('mahasiswa.posts.show', $postId)
                ->with('error', 'Postingan tidak dapat dihapus karena sudah ada mahasiswa yang mengajukan lamaran.');
        }

        return redirect()
            ->route('mahasiswa.posts.index')
            ->with('success', 'Postingan rekrutmen berhasil dihapus.');
    }



    // Menerima pelamar.
    public function accept($postId, $responseId)
    {
        $profile = Auth::user()->profile;

        if (!$profile) {
            abort(403, 'Profil mahasiswa belum tersedia.');
        }

        DB::transaction(function () use ($postId, $responseId, $profile) {

            // Memastikan postingan milik mahasiswa yang login.
            $post = Post::where('profile_id', $profile->profile_id)
                ->lockForUpdate()
                ->findOrFail($postId);

            // Mengunci data pengajuan agar tidak diproses bersamaan.
            $response = Response::where('post_id', $post->post_id)
                ->lockForUpdate()
                ->findOrFail($responseId);

            if ($response->status !== 'Pending') {
                abort(403, 'Pengajuan ini sudah diproses.');
            }

            if ($post->filled_quota >= $post->quota) {
                abort(422, 'Kuota anggota sudah terpenuhi.');
            }

            $role = RoleRequirement::where(
                'role_requirement_id',
                $response->role_requirement_id
            )->lockForUpdate()->firstOrFail();

            if ($role->post_id != $post->post_id || $role->slot_status !== 'Open') {
                abort(422, 'Posisi ini sudah tidak tersedia.');
            }

            // Mengambil tim yang dibuat bersama postingan.
            $team = Team::where('post_id', $post->post_id)
                ->lockForUpdate()
                ->firstOrFail();

            // Memastikan mahasiswa belum menjadi anggota aktif tim ini.
            $alreadyMember = TeamMember::where('team_id', $team->team_id)
                ->where('profile_id', $response->profile_id)
                ->where('status', 'Active')
                ->exists();

            if ($alreadyMember) {
                abort(422, 'Mahasiswa ini sudah menjadi anggota aktif tim.');
            }

            // Mengubah status pengajuan.
            $response->update([
                'status' => 'Accepted',
            ]);

            // Memasukkan mahasiswa ke dalam tim.
            TeamMember::create([
                'team_id' => $team->team_id,
                'profile_id' => $response->profile_id,
                'team_role' => $role->required_role,
                'status' => 'Active',
                'joined_at' => now(),
            ]);

            // Memperbarui kuota dan status posisi.
            $post->increment('filled_quota');

            $role->update([
                'slot_status' => 'Filled',
            ]);
        });

        return redirect()
            ->route('mahasiswa.posts.show', $postId)
            ->with('success', 'Pelamar berhasil diterima dan ditambahkan ke tim.');
    }


    // Menolak pelamar.
    public function reject($postId, $responseId)
    {
        $profile = Auth::user()->profile;

        if (!$profile) {
            abort(403, 'Profil mahasiswa belum tersedia.');
        }

        DB::transaction(function () use ($postId, $responseId, $profile) {

            // Memastikan postingan milik mahasiswa yang login.
            $post = Post::where('profile_id', $profile->profile_id)
                ->lockForUpdate()
                ->findOrFail($postId);

            $response = Response::where('post_id', $post->post_id)
                ->lockForUpdate()
                ->findOrFail($responseId);

            if ($response->status !== 'Pending') {
                abort(403, 'Pengajuan ini sudah diproses.');
            }

            $response->update([
                'status' => 'Rejected',
            ]);
        });

        return redirect()
            ->route('mahasiswa.posts.show', $postId)
            ->with('success', 'Pengajuan berhasil ditolak.');
    }
}
