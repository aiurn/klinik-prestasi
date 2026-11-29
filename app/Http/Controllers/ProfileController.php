<?php

namespace App\Http\Controllers;

use App\Models\Batch;
use App\Models\Faculty;
use App\Models\Major;
use App\Models\Profile;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data['page_title'] = 'Profiles';
        $data['profiles'] = Profile::with([
            'user',
            'batch',
            'faculty',
            'major'
        ])->get();

        return view('profiles.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $data['page_title'] = 'Create Profile';

        // Hanya akun mahasiswa yang belum memiliki profile
        $data['users'] = User::where('role', 'mahasiswa')
            ->whereDoesntHave('profile')
            ->get();

        $data['batches'] = Batch::all();
        $data['faculties'] = Faculty::all();
        $data['majors'] = Major::all();

        return view('profiles.create', $data);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => [
                'required',
                'exists:users,user_id',
                Rule::unique('profiles', 'user_id'),
            ],
            'batch_id' => 'required|exists:batches,batch_id',
            'faculty_id' => 'required|exists:faculties,faculty_id',
            'major_id' => 'required|exists:majors,major_id',
            'nim' => 'required|string|max:20|unique:profiles,nim',
            'portfolio' => 'nullable|string',
        ]);

        DB::beginTransaction();

        try {
            $user = User::where('role', 'mahasiswa')
                ->findOrFail($request->user_id);

            $profile = new Profile();

            $profile->user_id = $user->user_id;
            $profile->code = $this->generateStudentCode($request->batch_id);
            $profile->batch_id = $request->batch_id;
            $profile->faculty_id = $request->faculty_id;
            $profile->major_id = $request->major_id;
            $profile->nim = $request->nim;
            $profile->portfolio = $request->portfolio;

            $profile->save();

            DB::commit();

            return redirect()
                ->route('profiles.show', $profile->profile_id)
                ->with('success', 'Profile successfully added.');
        } catch (\Throwable $e) {
            DB::rollBack();
            report($e);

            return back()->withInput()
                ->with('error', 'Failed to add profile.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $data['profile'] = Profile::with([
            'user',
            'batch',
            'faculty',
            'major'
        ])->findOrFail($id);

        $data['page_title'] = $data['profile']->user->name;

        return view('profiles.show', $data);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $data['page_title'] = 'Edit Profile';

        $data['profile'] = Profile::with('user')
            ->findOrFail($id);

        $data['batches'] = Batch::all();
        $data['faculties'] = Faculty::all();
        $data['majors'] = Major::all();

        return view('profiles.edit', $data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $profile = Profile::findOrFail($id);

        $request->validate([
            'batch_id' => 'required|exists:batches,batch_id',
            'faculty_id' => 'required|exists:faculties,faculty_id',
            'major_id' => 'required|exists:majors,major_id',
            'nim' => [
                'required',
                'string',
                'max:20',
                Rule::unique('profiles', 'nim')
                    ->ignore($profile->profile_id, 'profile_id'),
            ],
            'portfolio' => 'nullable|string',
        ]);

        DB::beginTransaction();

        try {
            $profile->batch_id = $request->batch_id;
            $profile->faculty_id = $request->faculty_id;
            $profile->major_id = $request->major_id;
            $profile->nim = $request->nim;
            $profile->portfolio = $request->portfolio;

            $profile->save();

            DB::commit();

            return redirect()
                ->route('profiles.show', $profile->profile_id)
                ->with('success', 'Profile successfully updated.');
        } catch (\Throwable $e) {
            DB::rollBack();
            report($e);

            return back()->withInput()
                ->with('error', 'Failed to update profile.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $profile = Profile::find($id);

        if (!$profile) {
            return response()->json([
                'success' => false,
                'message' => 'Profile not found.',
            ]);
        }

        try {
            $profile->delete();

            return response()->json([
                'success' => true,
                'message' => 'Profile successfully deleted.',
            ]);
        } catch (\Throwable $e) {
            report($e);

            return response()->json([
                'success' => false,
                'message' => 'Failed to delete profile.',
            ]);
        }
    }


    public function getMajors($faculty_id)
    {
        $majors = Major::where('faculty_id', $faculty_id)
            ->select('major_id', 'name')
            ->get();

        return response()->json($majors);
    }

    private function generateStudentCode($batch_id)
    {
        $batch = Batch::findOrFail($batch_id);

        $totalProfiles = Profile::withTrashed()
            ->where('batch_id', $batch_id)
            ->count();

        $yearCode = $batch->year - 2002;
        $sequence = $totalProfiles + 1;

        return 'F' . sprintf('%02d', $yearCode) . sprintf('%05d', $sequence);
    }

    public function getNextCode($batch_id)
    {
        return response()->json([
            'code' => $this->generateStudentCode($batch_id),
        ]);
    }
}
