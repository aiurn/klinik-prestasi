<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Profile;
use App\Models\Response;
use App\Models\RoleRequirement;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class ResponseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data['page_title'] = 'Response';
        $data['responses'] = Response::with([
            'post',
            'roleRequirement',
            'profile'
        ])->get();

        return view('responses.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // emg dikosongin
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // emg dikosongin
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $data['response'] = Response::with([
            'post',
            'roleRequirement',
            'profile'
        ])->findOrFail($id);

        $data['page_title'] = 'Show Response';

        return view('responses.show', $data);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $data['response'] = Response::findOrFail($id);
        $data['posts'] = Post::all();
        $data['role_requirements'] = RoleRequirement::all();
        $data['profiles'] = Profile::all();
        $data['page_title'] = 'Edit Response';

        return view('responses.edit', $data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $response = Response::findOrFail($id);

        $request->validate([
            'post_id' => 'required|exists:posts,post_id',
            'role_requirement_id' => 'nullable|exists:role_requirements,role_requirement_id',
            'profile_id' => 'required|exists:profiles,profile_id',
            'response_date' => 'required|date',
            'status' => 'required|in:Pending,Accepted,Rejected',
        ]);

        DB::beginTransaction();
        try {
            $response->post_id = $request->post_id;
            $response->role_requirement_id = $request->role_requirement_id;
            $response->profile_id = $request->profile_id;
            $response->response_date = $request->response_date;
            $response->status = $request->status;
            $response->save();

            DB::commit();

            return redirect()->route('responses.show', $response->response_id)
                ->with('success', 'Response edited successfully');
        } catch (\Throwable $th) {
            DB::rollBack();

            return redirect()->back()->with('failed', $th->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        DB::beginTransaction();

        try {
            $response = Response::find($id);
            $response->delete();

            DB::commit();

            return response()->json(['success' => true]);
        } catch (\Throwable $th) {
            DB::rollBack();

            return response()->json(['success' => false]);
        }
    }
}
