<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Batch;
use App\Models\Brainstorming;
use App\Models\MentoringRequest;
use App\Models\Team;
use App\Models\WorkReview;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class MentoringRequestMahasiswaController extends Controller
{

    public function index()
    {
        $profile = auth()->user()->profile;
        $timSaya = collect();

        $permintaanQuery = MentoringRequest::query();

        if ($profile) {
            $profileId = $profile->profile_id;

            $timSaya = Team::with('competition')
                ->whereHas('teamMembers', function ($query) use ($profileId) {
                    $query->where('profile_id', $profileId)
                        ->where('status', 'Active');
                })
                ->get();

            $permintaanQuery->whereHas('team.teamMembers', function ($query) use ($profileId) {
                $query->where('profile_id', $profileId)
                    ->where('status', 'Active');
            });
        } else {
            $permintaanQuery->whereRaw('1 = 0');
        }

        $permintaan = $permintaanQuery
            ->with(['team.competition', 'batch', 'mentor', 'brainstorming', 'workReview'])
            ->latest()
            ->paginate(10);

        // Pengajuan hanya dibuka pada periode batch yang sedang aktif.
        $batch = Batch::current();

        return view('mahasiswa.mentoring.index', compact(
            'profile',
            'timSaya',
            'permintaan',
            'batch'
        ));
    }


    public function store(Request $request)
    {
        $profile = auth()->user()->profile;

        if (!$profile) {
            return back()->with('error', 'Profil mahasiswa belum tersedia.');
        }

        // Pengajuan hanya boleh pada periode batch aktif
        $batch = Batch::current();

        if (!$batch) {
            return redirect()
                ->route('mahasiswa.mentoring.index')
                ->with('error', 'Pengajuan mentoring sedang ditutup. Periode batch belum dibuka atau sudah berakhir.');
        }

        $open = Carbon::parse($batch->schedule_open)->toDateString();
        $close = Carbon::parse($batch->schedule_close)->toDateString();

        // Validasi input formulir (topik / tautan karya bergantung pada jenis layanan)
        $validated = $request->validate([
            'team_id' => ['required', 'integer'],
            'mentoring_type' => ['required', Rule::in([
                MentoringRequest::TYPE_BRAINSTORMING,
                MentoringRequest::TYPE_WORK_REVIEW,
            ])],
            'competition_stage' => ['required', 'string', 'max:100'],
            'deadline' => [
                'required', 'date',
                'after_or_equal:today',
                'after_or_equal:' . $open,
                'before_or_equal:' . $close,
            ],
            'topics' => ['required_if:mentoring_type,Brainstorming', 'nullable', 'string', 'max:2000'],
            'work_link' => ['required_if:mentoring_type,Work Review', 'nullable', 'url:http,https', 'max:255'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ], [
            'mentoring_type.required' => 'Pilih jenis mentoring terlebih dahulu.',
            'mentoring_type.in' => 'Jenis mentoring tidak valid.',
            'topics.required_if' => 'Topik brainstorming wajib diisi.',
            'work_link.required_if' => 'Tautan karya wajib diisi untuk Work Review.',
            'work_link.url' => 'Tautan karya harus berupa URL yang valid (diawali http:// atau https://).',
            'deadline.after_or_equal' => 'Deadline harus berada dalam periode batch aktif ('
                . Carbon::parse($open)->format('d M Y') . ' - ' . Carbon::parse($close)->format('d M Y')
                . ') dan tidak boleh sebelum hari ini.',
            'deadline.before_or_equal' => 'Deadline harus berada dalam periode batch aktif ('
                . Carbon::parse($open)->format('d M Y') . ' - ' . Carbon::parse($close)->format('d M Y') . ').',
        ]);

        // Pastikan mahasiswa merupakan anggota aktif tim tersebut
        $team = Team::where('team_id', $validated['team_id'])
            ->whereHas('teamMembers', function ($query) use ($profile) {
                $query->where('profile_id', $profile->profile_id)
                    ->where('status', 'Active');
            })
            ->first();

        if (!$team) {
            return back()->withInput()->with('error', 'Kamu tidak memiliki akses ke tim tersebut.');
        }

        try {
            DB::transaction(function () use ($validated, $team, $batch) {
                // Membuat permintaan mentoring baru
                $mentoringRequest = MentoringRequest::create([
                    'team_id' => $team->team_id,
                    'mentor_id' => null,
                    'batch_id' => $batch->batch_id,
                    'deadline' => $validated['deadline'],
                    'competition_stage' => $validated['competition_stage'],
                    'mentoring_status' => MentoringRequest::STATUS_SUBMITTED,
                    'notes' => $validated['notes'] ?? null,
                ]);

                // Detail sesuai jenis layanan (hanya salah satu yang dibuat)
                if ($validated['mentoring_type'] === MentoringRequest::TYPE_WORK_REVIEW) {
                    $workReview = new WorkReview();
                    $workReview->mentoring_request_id = $mentoringRequest->mentoring_request_id;
                    $workReview->work_link = $validated['work_link'];
                    $workReview->save();
                } else {
                    $brainstorming = new Brainstorming();
                    $brainstorming->mentoring_request_id = $mentoringRequest->mentoring_request_id;
                    $brainstorming->topics = $validated['topics'];
                    $brainstorming->save();
                }
            });
        } catch (\Throwable $e) {
            report($e);

            return back()->withInput()
                ->with('error', 'Permintaan gagal dikirim. Silakan coba lagi.');
        }

        return redirect()
            ->route('mahasiswa.mentoring.index')
            ->with('success', 'Permintaan mentoring berhasil dikirim.');
    }
}
