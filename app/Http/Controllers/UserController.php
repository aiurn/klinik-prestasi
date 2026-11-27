<?php

namespace App\Http\Controllers;

use App\Models\Batch;
use App\Models\Faculty;
use App\Models\Major;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data['page_title'] = 'User';
        $data['users'] = User::with(['batch', 'faculty', 'major'])->get();

        return view('users.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $data['page_title'] = 'Create User';
        $data['batches'] = Batch::all();
        $data['faculties'] = Faculty::all();
        // $data['majors'] = Major::all();

        return view('users.create', $data);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'batch_id' => 'required|exists:batches,batch_id',
            'faculty_id' => 'required|exists:faculties,faculty_id',
            'major_id' => 'required|exists:majors,major_id',

            'name' => 'required|string|max:150',
            'username' => 'required|string|max:50|unique:users,username',
            'email' => 'required|string|email|max:254|unique:users,email',
            'nim' => 'required|string|max:20|unique:users,nim',
            'password' => 'required|string|min:8|max:255|confirmed',
            'portfolio' => 'nullable|string',
        ]);

        DB::beginTransaction();

        try {
            $user = new User();

            // Generate Student Code berdasarkan Batch
            $user->code = $this->generateStudentCode($request->batch_id);

            $user->batch_id = $request->batch_id;
            $user->faculty_id = $request->faculty_id;
            $user->major_id = $request->major_id;
            $user->name = $request->name;
            $user->username = $request->username;
            $user->email = $request->email;
            $user->nim = $request->nim;
            $user->password = $request->password;
            $user->portfolio = $request->portfolio;

            $user->save();

            DB::commit();

            return redirect()
                ->route('users.show', $user->user_id)
                ->with('success', 'User successfully added.');
        } catch (\Exception $e) {
            DB::rollBack();

            report($e);

            return back()->withInput()
                ->with('error', 'Failed to add user.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $data['user'] = User::with(['batch', 'faculty', 'major'])
            ->findOrFail($id);

        $data['page_title'] = $data['user']->name;

        return view('users.show', $data);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $data['page_title'] = 'Edit User';
        $data['user'] = User::findOrFail($id);
        $data['batches'] = Batch::all();
        $data['faculties'] = Faculty::all();
        $data['majors'] = Major::all();

        return view('users.edit', $data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'code' => "required|string|max:15|unique:users,code,$user->user_id,user_id",
            'batch_id' => 'required|exists:batches,batch_id',
            'faculty_id' => 'required|exists:faculties,faculty_id',
            'major_id' => 'required|exists:majors,major_id',
            'name' => 'required|string|max:150',
            'username' => "required|string|max:50|unique:users,username,$user->user_id,user_id",
            'email' => "required|string|email|max:254|unique:users,email,$user->user_id,user_id",
            'nim' => "required|string|max:20|unique:users,nim,$user->user_id,user_id",
            'password' => 'nullable|string|min:8|max:255|confirmed',
            'portfolio' => 'nullable|string',
        ]);

        DB::beginTransaction();

        try {
            $user->code = $request->code;
            $user->batch_id = $request->batch_id;
            $user->faculty_id = $request->faculty_id;
            $user->major_id = $request->major_id;
            $user->name = $request->name;
            $user->username = $request->username;
            $user->email = $request->email;
            $user->nim = $request->nim;
            $user->portfolio = $request->portfolio;

            // password hanya diubah jika admin mengisi password baru
            if ($request->filled('password')) {
                $user->password = $request->password;
            }

            $user->save();

            DB::commit();

            return redirect()
                ->route('users.show', $user->user_id)
                ->with('success', 'Student successfully updated.');
        } catch (\Exception $e) {
            DB::rollBack();

            return back()->with('error', 'Failed to update student.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Student not found.',
            ]);
        }

        DB::beginTransaction();

        try {
            $user->delete();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Student successfully deleted.',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Failed to delete student.',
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

        $totalUsers = User::withTrashed()
            ->where('batch_id', $batch_id)
            ->count();

        $yearCode = $batch->year - 2002;
        $sequence = $totalUsers + 1;

        return 'F' . sprintf('%02d', $yearCode) . sprintf('%05d', $sequence);
    }

    public function getNextCode($batch_id)
    {
        return response()->json([
            'code' => $this->generateStudentCode($batch_id),
        ]);
    }
}
