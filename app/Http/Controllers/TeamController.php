<?php

namespace App\Http\Controllers;

use App\Models\Competition;
use App\Models\Post;
use App\Models\Profile;
use App\Models\Team;
use App\Models\TeamMember;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class TeamController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data['page_title'] = 'Team';
        $data['teams'] = Team::with([
            'competition',
            'post'
        ])->get();

        return view('teams.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $data['competitions'] = Competition::all();
        $data['posts'] = Post::all();
        $data['profiles'] = Profile::orderBy('nim')->get();
        $data['page_title'] = 'Create Team';

        return view('teams.create', $data);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'competition_id' => 'required|exists:competitions,competition_id',
            'post_id' => 'nullable|exists:posts,post_id',
            'members' => 'nullable|array',
            'members.*.profile_id' => 'required|distinct|exists:profiles,profile_id',
            'members.*.team_role' => 'nullable|string|max:255',
            'members.*.status' => 'required|in:Active,Exited',
            'members.*.joined_at' => 'nullable|date',
        ]);

        DB::beginTransaction();

        try {
            $team = new Team();
            $team->competition_id = $request->competition_id;
            $team->post_id = $request->post_id;
            $team->save();

            if ($request->members) {
                foreach ($request->members as $member) {
                    $teamMember = new TeamMember();
                    $teamMember->team_id = $team->team_id;
                    $teamMember->profile_id = $member['profile_id'];
                    $teamMember->team_role = $member['team_role'];
                    $teamMember->status = $member['status'];
                    $teamMember->joined_at = $member['joined_at'];
                    $teamMember->save();
                }
            }

            DB::commit();

            return redirect()->route('teams.show', $team->team_id)
                ->with('success', 'Team added successfully');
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
        $data['team'] = Team::with([
            'competition',
            'post.profile.user',
            'teamMembers.profile.user'
        ])->findOrFail($id);

        // dd($data);

        $data['page_title'] = 'Show Team';

        return view('teams.show', $data);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $data['team'] = Team::with('teamMembers')->findOrFail($id);
        $data['competitions'] = Competition::all();
        $data['posts'] = Post::all();
        $data['profiles'] = Profile::orderBy('nim')->get();
        $data['page_title'] = 'Edit Team';

        return view('teams.edit', $data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $team = Team::with('teamMembers')->findOrFail($id);

        $request->validate([
            'competition_id' => 'required|exists:competitions,competition_id',
            'post_id' => 'nullable|exists:posts,post_id',
            'members' => 'required|array|min:1',
            'members.*.team_member_id' => 'nullable|integer|distinct',
            'members.*.profile_id' => 'required|distinct|exists:profiles,profile_id',
            'members.*.team_role' => 'nullable|string|max:255',
            'members.*.status' => 'required|in:Active,Exited',
            'members.*.joined_at' => 'nullable|date',
        ]);

        DB::beginTransaction();

        try {
            $team->competition_id = $request->competition_id;
            $team->post_id = $request->post_id;
            $team->save();

            $submittedMemberIds = [];

            foreach ($request->members as $member) {
                if (!empty($member['team_member_id'])) {
                    // Update member lama
                    $teamMember = $team->teamMembers()
                        ->where('team_member_id', $member['team_member_id'])
                        ->firstOrFail();

                    $submittedMemberIds[] = $teamMember->team_member_id;
                } else {
                    // Tambahkan member baru
                    $teamMember = new TeamMember();
                    $teamMember->team_id = $team->team_id;
                }

                $teamMember->profile_id = $member['profile_id'];
                $teamMember->team_role = $member['team_role'] ?? null;
                $teamMember->status = $member['status'];
                $teamMember->joined_at = $member['joined_at'] ?? null;
                $teamMember->save();
            }

            // Hapus member lama yang tidak dikirim dari form
            foreach ($team->teamMembers as $existingMember) {
                if (!in_array($existingMember->team_member_id, $submittedMemberIds)) {
                    $isSubmitted = collect($request->members)->contains(
                        'team_member_id',
                        (string) $existingMember->team_member_id
                    );

                    if (!$isSubmitted) {
                        $existingMember->delete();
                    }
                }
            }

            DB::commit();

            return redirect()->route('teams.show', $team->team_id)
                ->with('success', 'Team edited successfully');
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
            $team = Team::findOrFail($id);

            $teamMembers = TeamMember::where('team_id', $team->team_id)->get();

            foreach ($teamMembers as $teamMember) {
                $teamMember->delete();
            }

            $team->delete();

            DB::commit();

            return response()->json(['success' => true]);
        } catch (\Throwable $th) {
            DB::rollBack();

            return response()->json(['success' => false]);
        }
    }
}
