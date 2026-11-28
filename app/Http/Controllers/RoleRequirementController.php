<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\RoleRequirement;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class RoleRequirementController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data['page_title'] = 'Role Requirements';
        $data['role_requirements'] = RoleRequirement::with('post')->get();

        return view('role_requirements.index', $data);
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
        //
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $data['role_requirement'] = RoleRequirement::with('post')->findOrFail($id);
        $data['page_title'] = 'Show Role Requirement';

        return view('role_requirements.show', $data);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $data['role_requirement'] = RoleRequirement::findOrFail($id);
        $data['posts'] = Post::all();
        $data['page_title'] = 'Edit Role Requirement';

        return view('role_requirements.edit', $data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $role_requirement = RoleRequirement::findOrFail($id);

        $request->validate([
            'post_id' => 'nullable|exists:posts,post_id',
            'required_role' => 'required|string',
            'required_skill' => 'required|string',
            'slot_status' => 'required|in:Open,Filled,Closed',
            'portfolio_requirement' => 'required|boolean',
        ]);

        DB::beginTransaction();

        try {
            $role_requirement->post_id = $request->post_id;
            $role_requirement->required_role = $request->required_role;
            $role_requirement->required_skill = $request->required_skill;
            $role_requirement->slot_status = $request->slot_status;
            $role_requirement->portfolio_requirement = $request->portfolio_requirement;
            $role_requirement->save();

            DB::commit();

            return redirect()->route('role_requirements.show', $role_requirement->role_requirement_id)
                ->with('success', 'Role Requirement edited successfully');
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
            $role_requirement = RoleRequirement::find($id);
            $role_requirement->delete();

            DB::commit();

            return response()->json(['success' => true]);
        } catch (\Throwable $th) {
            DB::rollBack();

            return response()->json(['success' => false]);
        }
    }
}
