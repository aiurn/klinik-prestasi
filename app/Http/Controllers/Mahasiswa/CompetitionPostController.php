<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\Competition;
use App\Models\Response;

class CompetitionPostController extends Controller
{
    public function index(Request $request)
    {
        // Mengambil profil mahasiswa yang sedang login
        $profileId = auth()->user()->profile->profile_id;

        // Mengambil kata pencarian, filter, dan urutan dari URL
        $search = $request->input('search');
        $cluster = $request->input('cluster');
        $sort = $request->input('sort', 'latest');

        // Query lowongan yang masih tersedia
        // Tidak menampilkan postingan milik mahasiswa yang sedang login
        $query = Post::with('competition')
            ->where('profile_id', '!=', $profileId)
            ->whereDate('deadline', '>=', today())
            ->whereColumn('filled_quota', '<', 'quota');

        // Pencarian berdasarkan nama kompetisi
        if ($search) {
            $query->whereHas('competition', function ($q) use ($search) {
                $q->where('competition_name', 'ilike', '%' . $search . '%');
            });
        }

        // Filter berdasarkan cluster
        if ($cluster) {
            $query->whereHas('competition', function ($q) use ($cluster) {
                $q->where('cluster', $cluster);
            });
        }

        // Pengurutan lowongan
        if ($sort === 'deadline') {
            $query->orderBy('deadline', 'asc');
        } else {
            $query->orderBy('post_date', 'desc');
        }

        // Menampilkan 9 lowongan per halaman
        $competitions = $query->paginate(9)->withQueryString();

        // Mengambil pilihan cluster untuk filter
        $clusters = Competition::whereHas('posts', function ($q) use ($profileId) {
            $q->where('profile_id', '!=', $profileId)
                ->whereDate('deadline', '>=', today())
                ->whereColumn('filled_quota', '<', 'quota');
        })
            ->whereNotNull('cluster')
            ->where('cluster', '!=', '')
            ->distinct()
            ->orderBy('cluster')
            ->pluck('cluster');

        return view('mahasiswa.competitions.index', compact(
            'competitions',
            'clusters',
            'search',
            'cluster',
            'sort'
        ));
    }

    // Menampilkan detail lowongan
    public function show($postId)
    {
        $profile = auth()->user()->profile;

        if (!$profile) {
            abort(403, 'Profil mahasiswa belum tersedia.');
        }

        $post = Post::with([
            'competition',
            'roleRequirements'
        ])->findOrFail($postId);

        // Posisi yang sudah pernah diajukan mahasiswa
        $appliedRoleIds = Response::where('profile_id', $profile->profile_id)
            ->where('post_id', $post->post_id)
            ->whereIn('status', ['Pending', 'Accepted'])
            ->pluck('role_requirement_id')
            ->toArray();

        return view('mahasiswa.competitions.show', compact(
            'post',
            'profile',
            'appliedRoleIds'
        ));
    }

    // Memproses pengajuan mahasiswa
    public function store(Request $request, $postId)
    {
        $profile = auth()->user()->profile;

        if (!$profile) {
            abort(403, 'Profil mahasiswa belum tersedia.');
        }

        $request->validate([
            'role_requirement_id' => ['required', 'integer'],
        ]);

        $post = Post::findOrFail($postId);

        // Memastikan lowongan belum melewati deadline
        if ($post->deadline < today()->toDateString()) {
            return back()->with('error', 'Maaf, deadline pengajuan sudah lewat.');
        }

        // Memastikan kuota lowongan masih tersedia
        if ($post->filled_quota >= $post->quota) {
            return back()->with('error', 'Maaf, kuota lowongan sudah terpenuhi.');
        }

        // Memastikan posisi benar-benar milik lowongan tersebut
        // dan masih berstatus Open
        $role = $post->roleRequirements()
            ->where('role_requirement_id', $request->role_requirement_id)
            ->where('slot_status', 'Open')
            ->first();

        if (!$role) {
            return back()->with('error', 'Posisi ini sudah tidak tersedia.');
        }

        // Mencegah mahasiswa mengajukan posisi yang sama dua kali
        $alreadyApplied = Response::where('profile_id', $profile->profile_id)
            ->where('post_id', $post->post_id)
            ->where('role_requirement_id', $role->role_requirement_id)
            ->whereIn('status', ['Pending', 'Accepted'])
            ->exists();
            
        if ($alreadyApplied) {
            return back()->with('error', 'Kamu sudah pernah mengajukan posisi ini.');
        }

        // Menyimpan pengajuan
        Response::create([
            'post_id' => $post->post_id,
            'role_requirement_id' => $role->role_requirement_id,
            'profile_id' => $profile->profile_id,
            'response_date' => today(),
            'status' => 'Pending',
        ]);

        return redirect()
            ->route('mahasiswa.competitions.show', $post->post_id)
            ->with('success', 'Pengajuan berhasil dikirim!');
    }
}
