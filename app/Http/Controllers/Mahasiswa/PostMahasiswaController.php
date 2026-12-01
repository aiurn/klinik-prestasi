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
