<?php

namespace App\Http\Controllers;

use App\Models\Batch;
use App\Models\Brainstorming;
use App\Models\Mentor;
use App\Models\MentoringRequest;
use App\Models\Team;
use App\Models\WorkReview;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Mail\MentorAssignedMail;
use Illuminate\Support\Facades\Mail;

class MentoringRequestController extends Controller
{
    private function isBatchOpen()
    {
        $batch = Batch::where('year', date('Y'))->first();

        return $batch &&
            date('Y-m-d') >= $batch->schedule_open &&
            date('Y-m-d') <= $batch->schedule_close;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data['mentoringRequests'] = MentoringRequest::with([
            'team',
            'mentor',
            'batch',
            'brainstorming',
            'workReview'
        ])->get();

        $batch = Batch::where('year', date('Y'))->first();

        $data['isBatchOpen'] = $batch &&
            date('Y-m-d') >= $batch->schedule_open &&
            date('Y-m-d') <= $batch->schedule_close;

        $data['page_title'] = 'Mentoring Requests';

        return view('mentoring_requests.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        if (!$this->isBatchOpen()) {
            return redirect()->route('mentoring_requests.index')
                ->with('error', 'Mentoring Request creation is currently closed.');
        }

        $data['teams'] = Team::with([
            'competition',
            'post',
            'teamMembers.profile.user'
        ])->get();

        $data['mentors'] = Mentor::all();

        $data['batches'] = Batch::where('year', date('Y'))->get();

        $data['page_title'] = 'Create Mentoring Request';

        return view('mentoring_requests.create', $data);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        if (!$this->isBatchOpen()) {
            return redirect()->route('mentoring_requests.index')
                ->with('error', 'Mentoring Request creation is currently closed.');
        }

        $batch = Batch::findOrFail($request->batch_id);

        $request->validate([
            'team_id' => 'required|exists:teams,team_id',
            'mentor_id' => 'nullable|exists:mentors,mentor_id',
            'batch_id' => 'nullable|exists:batches,batch_id',
            'deadline' => [
                'required',
                'date',
                'after_or_equal:today',
                'after_or_equal:' . $batch->schedule_open,
                'before_or_equal:' . $batch->schedule_close,
            ],
            'competition_stage' => 'required|string|max:100',
            'mentoring_status' => 'required|in:Diajukan,Sedang dicarikan mentor,Closed',
            'notes' => 'nullable|string',
            'mentoring_type' => 'required|in:Work Review,Brainstorming',
            'work_link' => 'required_if:mentoring_type,Work Review|nullable|url|max:255',
            'topics' => 'required_if:mentoring_type,Brainstorming|nullable|string',
        ]);

        DB::beginTransaction();

        try {
            $mentoringRequest = new MentoringRequest();
            $mentoringRequest->team_id = $request->team_id;
            $mentoringRequest->mentor_id = $request->mentor_id;
            $mentoringRequest->batch_id = $request->batch_id;
            $mentoringRequest->deadline = $request->deadline;
            $mentoringRequest->competition_stage = $request->competition_stage;
            $mentoringRequest->mentoring_status = $request->mentoring_status;
            $mentoringRequest->notes = $request->notes;
            $mentoringRequest->save();

            if ($request->mentoring_type == 'Work Review') {
                $workReview = new WorkReview();
                $workReview->mentoring_request_id = $mentoringRequest->mentoring_request_id;
                $workReview->work_link = $request->work_link;
                $workReview->save();
            } else {
                $brainstorming = new Brainstorming();
                $brainstorming->mentoring_request_id = $mentoringRequest->mentoring_request_id;
                $brainstorming->topics = $request->topics;
                $brainstorming->save();
            }

            DB::commit();

            return redirect()->route('mentoring_requests.show', $mentoringRequest->mentoring_request_id)
                ->with('success', 'Mentoring Request added successfully');
        } catch (\Throwable $th) {
            DB::rollBack();

            return redirect()->back()->withInput()->with('failed', $th->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $data['mentoringRequest'] = MentoringRequest::with([
            'team',
            'mentor',
            'batch',
            'brainstorming',
            'workReview'
        ])->findOrFail($id);

        $data['page_title'] = 'Show Mentoring Request';

        return view('mentoring_requests.show', $data);
    }

    /**
     * Show the form for editing the specified resource.
     */

    public function edit($id)
    {
        $data['mentoringRequest'] = MentoringRequest::with([
            'team.competition',
            'team.teamMembers.profile.user',
            'mentor',
            'batch',
            'brainstorming',
            'workReview'
        ])->findOrFail($id);

        $data['teams'] = Team::with([
            'competition',
            'teamMembers.profile.user'
        ])->get();

        $data['mentors'] = Mentor::all();

        $data['batches'] = Batch::where(
            'batch_id',
            $data['mentoringRequest']->batch_id
        )->get();

        $data['page_title'] = 'Edit Mentoring Request';

        return view('mentoring_requests.edit', $data);
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $mentoringRequest = MentoringRequest::with([
            'brainstorming',
            'workReview'
        ])->findOrFail($id);

        $request->validate([
            'team_id' => 'nullable|exists:teams,team_id',
            'mentor_id' => 'nullable|exists:mentors,mentor_id',
            'batch_id' => 'nullable|exists:batches,batch_id',
            'deadline' => 'required|date',
            'competition_stage' => 'required|string|max:100',
            'mentoring_status' => 'required|in:Diajukan,Sedang dicarikan mentor,Closed',
            'notes' => 'nullable|string',
            'mentoring_type' => 'required|in:Work Review,Brainstorming',
            'work_link' => 'required_if:mentoring_type,Work Review|nullable|url|max:255',
            'topics' => 'required_if:mentoring_type,Brainstorming|nullable|string',
        ]);

        DB::beginTransaction();

        try {
            $mentoringRequest->team_id = $request->team_id;
            $mentoringRequest->mentor_id = $request->mentor_id;
            $mentoringRequest->batch_id = $request->batch_id;
            $mentoringRequest->deadline = $request->deadline;
            $mentoringRequest->competition_stage = $request->competition_stage;
            $mentoringRequest->mentoring_status = $request->mentoring_status;
            $mentoringRequest->notes = $request->notes;
            $mentoringRequest->save();

            if ($request->mentoring_type == 'Work Review') {

                // Hapus brainstorming jika jenis mentoring berubah
                if ($mentoringRequest->brainstorming) {
                    $mentoringRequest->brainstorming->forceDelete();
                }

                // Update Work Review lama atau tambahkan yang baru
                if ($mentoringRequest->workReview) {
                    $workReview = $mentoringRequest->workReview;
                } else {
                    $workReview = new WorkReview();
                    $workReview->mentoring_request_id = $mentoringRequest->mentoring_request_id;
                }

                $workReview->work_link = $request->work_link;
                $workReview->save();
            } else {

                // Hapus Work Review jika jenis mentoring berubah
                if ($mentoringRequest->workReview) {
                    $mentoringRequest->workReview->forceDelete();
                }

                // Update Brainstorming lama atau tambahkan yang baru
                if ($mentoringRequest->brainstorming) {
                    $brainstorming = $mentoringRequest->brainstorming;
                } else {
                    $brainstorming = new Brainstorming();
                    $brainstorming->mentoring_request_id = $mentoringRequest->mentoring_request_id;
                }

                $brainstorming->topics = $request->topics;
                $brainstorming->save();
            }

            DB::commit();

            return redirect()->route('mentoring_requests.show', $mentoringRequest->mentoring_request_id)
                ->with('success', 'Mentoring Request edited successfully');
        } catch (\Throwable $th) {
            DB::rollBack();

            return redirect()->back()->withInput()->with('failed', $th->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        DB::beginTransaction();

        try {
            $mentoringRequest = MentoringRequest::findOrFail($id);

            $brainstorming = Brainstorming::where(
                'mentoring_request_id',
                $mentoringRequest->mentoring_request_id
            )->first();

            if ($brainstorming) {
                $brainstorming->delete();
            }

            $workReview = WorkReview::where(
                'mentoring_request_id',
                $mentoringRequest->mentoring_request_id
            )->first();

            if ($workReview) {
                $workReview->delete();
            }

            $mentoringRequest->delete();

            DB::commit();

            return response()->json(['success' => true]);
        } catch (\Throwable $th) {
            DB::rollBack();

            return response()->json(['success' => false]);
        }
    }

    public function assignMentor($id)
    {
        $mentoringRequest = MentoringRequest::findOrFail($id);

        if ($mentoringRequest->mentor_id !== null) {
            return redirect()->route('mentoring_requests.index')
                ->with('error', 'This Mentoring Request already has an assigned mentor.');
        }

        $data['mentoringRequest'] = $mentoringRequest;
        $data['mentors'] = Mentor::all();
        $data['page_title'] = 'Assign Mentor';

        return view('mentoring_requests.assign_mentor', $data);
    }


    public function storeMentor(Request $request, $id)
    {
        $mentoringRequest = MentoringRequest::with([
            'team.competition',
            'team.teamMembers.profile',
            'mentor',
            'batch',
            'brainstorming',
            'workReview'
        ])->findOrFail($id);

        if ($mentoringRequest->mentor_id !== null) {
            return redirect()->route('mentoring_requests.index')
                ->with('error', 'This Mentoring Request already has an assigned mentor.');
        }

        $data = $request->validate([
            'mentor_id' => 'required|exists:mentors,mentor_id',
        ]);

        // Assign mentor dan update status
        $mentoringRequest->mentor_id = $data['mentor_id'];
        $mentoringRequest->mentoring_status = 'Sedang dicarikan mentor';
        $mentoringRequest->save();

        // Ambil data mentor terbaru
        $mentoringRequest->load('mentor');

        // Ambil email seluruh anggota tim yang masih aktif
        $teamEmails = $mentoringRequest->team?->teamMembers
            ->filter(
                fn($member) =>
                $member->status === 'Active' &&
                    $member->profile?->user?->email
            )
            ->pluck('profile.user.email')
            ->unique()
            ->values()
            ->all() ?? [];

        if (count($teamEmails) === 0) {
            return redirect()->route('mentoring_requests.index')
                ->with('warning', 'Mentor assigned successfully, but no team member email addresses were found.');
        }

        // Informasi kompetisi
        $competition = $mentoringRequest->team?->competition;

        // Informasi batch
        $batch = $mentoringRequest->batch;

        // Informasi anggota tim
        $teamMembers = $mentoringRequest->team?->teamMembers
            ->filter(fn($member) => $member->status === 'Active')
            ->values()
            ->map(function ($member) {
                return [
                    'name' => $member->profile?->user?->name ?? '-',
                    'nim' => $member->profile?->nim ?? '-',
                    'role' => $member->team_role ?? '-',
                ];
            })
            ->all() ?? [];

        // Tentukan jenis mentoring
        $mentoringType = '-';
        $workLink = null;
        $topics = null;

        if ($mentoringRequest->workReview) {
            $mentoringType = 'Work Review';
            $workLink = $mentoringRequest->workReview->work_link;
        } elseif ($mentoringRequest->brainstorming) {
            $mentoringType = 'Brainstorming';
            $topics = $mentoringRequest->brainstorming->topics;
        }

        // Siapkan data untuk template email
        $emailData = [
            'competitionName' => $competition->competition_name ?? '-',
            'competitionYear' => $competition->year ?? '-',
            'organizingInstitution' => $competition->organizing_institution ?? '-',
            'cluster' => $competition->cluster ?? '-',

            'mentorName' => $mentoringRequest->mentor->name,
            'mentorPhone' => $mentoringRequest->mentor->phone_number ?? '-',
            'mentorEmail' => $mentoringRequest->mentor->email ?? '-',

            'mentoringType' => $mentoringType,
            'workLink' => $workLink,
            'topics' => $topics,

            'teamMembers' => $teamMembers,
            'competitionStage' => $mentoringRequest->competition_stage,
            'deadline' => \Carbon\Carbon::parse($mentoringRequest->deadline)->format('F j, Y'),

            'scheduleClose' => $batch?->schedule_close
                ? \Carbon\Carbon::parse($batch->schedule_close)->format('F j, Y')
                : '-',

            'cabinetName' => $batch->cabinet ?? 'Kolaborasi',
        ];

        // Kirim email notifikasi
        try {
            Mail::to($teamEmails)->send(
                new MentorAssignedMail($emailData)
            );

            return redirect()->route('mentoring_requests.index')
                ->with('success', 'Mentor assigned successfully and notification emails have been sent to the team.');
        } catch (\Throwable $e) {
            return redirect()->route('mentoring_requests.index')
                ->with('error', 'Mentor was assigned, but the notification email could not be sent. Please check your email configuration.');
        }
    }

    public function sendEmail($id)
    {
        $mentoringRequest = MentoringRequest::with([
            'team.competition',
            'team.teamMembers.profile',
            'mentor',
            'batch',
            'brainstorming',
            'workReview'
        ])->findOrFail($id);

        // Pastikan mentor sudah ditetapkan
        if (!$mentoringRequest->mentor) {
            return redirect()->back()
                ->with('error', 'Please assign a mentor first.');
        }

        // Ambil email seluruh anggota tim yang masih aktif
        $teamEmails = $mentoringRequest->team?->teamMembers
            ->filter(
                fn($member) =>
                $member->status === 'Active' &&
                    $member->profile?->user?->email
            )
            ->pluck('profile.user.email')
            ->unique()
            ->values()
            ->all() ?? [];

        if (count($teamEmails) === 0) {
            return redirect()->back()
                ->with('error', 'No team member email addresses found.');
        }

        // Informasi kompetisi
        $competition = $mentoringRequest->team?->competition;

        // Informasi batch
        $batch = $mentoringRequest->batch;

        // Informasi anggota tim
        $teamMembers = $mentoringRequest->team?->teamMembers
            ->filter(fn($member) => $member->status === 'Active')
            ->values()
            ->map(function ($member) {
                return [
                    'name' => $member->profile?->user?->name ?? '-',
                    'nim' => $member->profile?->nim ?? '-',
                    'role' => $member->team_role ?? '-',
                ];
            })
            ->all() ?? [];

        // Tentukan jenis mentoring
        $mentoringType = '-';
        $workLink = null;
        $topics = null;

        if ($mentoringRequest->workReview) {
            $mentoringType = 'Work Review';
            $workLink = $mentoringRequest->workReview->work_link;
        } elseif ($mentoringRequest->brainstorming) {
            $mentoringType = 'Brainstorming';
            $topics = $mentoringRequest->brainstorming->topics;
        }

        // Siapkan data untuk template email
        $data = [
            'competitionName' => $competition->competition_name ?? '-',
            'competitionYear' => $competition->year ?? '-',
            'organizingInstitution' => $competition->organizing_institution ?? '-',
            'cluster' => $competition->cluster ?? '-',

            'mentorName' => $mentoringRequest->mentor->name,
            'mentorPhone' => $mentoringRequest->mentor->phone_number ?? '-',
            'mentorEmail' => $mentoringRequest->mentor->email ?? '-',

            'mentoringType' => $mentoringType,
            'workLink' => $workLink,
            'topics' => $topics,

            'teamMembers' => $teamMembers,
            'competitionStage' => $mentoringRequest->competition_stage,
            'deadline' => $mentoringRequest->deadline,

            'scheduleClose' => $batch->schedule_close ?? '-',
            'cabinetName' => $batch->cabinet ?? 'Kolaborasi',
        ];

        // Kirim email ke seluruh anggota tim
        Mail::to($teamEmails)->send(new MentorAssignedMail($data));

        return redirect()->back()
            ->with('success', 'Notification email has been sent successfully.');
    }
}
