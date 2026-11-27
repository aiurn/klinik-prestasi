<?php

namespace App\Http\Controllers;

use App\Models\Mentor;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class MentorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data['page_title'] = 'Mentor';
        $data['mentors'] = Mentor::all();

        return view('mentors.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $data['page_title'] = 'Create Mentor';

        return view('mentors.create', $data);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'phone_number' => 'required|unique:mentors,phone_number',
            'email' => 'required|email|unique:mentors,email',
        ]);

        DB::beginTransaction();

        try {
            $mentor = new Mentor();
            $mentor->name = $request->name;
            $mentor->phone_number = $request->phone_number;
            $mentor->email = $request->email;
            $mentor->save();

            DB::commit();

            return redirect()->route('mentors.show', $mentor->mentor_id)
                ->with('success', 'New mentor successfully added');
        } catch (\Throwable $th) {
            DB::rollBack();

            return redirect()->back()->with('failed', $th->getMessage());
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $data['mentor'] = Mentor::findOrFail($id);
        $data['page_title'] = $data['mentor']->name;

        return view('mentors.show', $data);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $data['page_title'] = 'Edit Mentor';
        $data['mentor'] = Mentor::findOrFail($id);

        return view('mentors.edit', $data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $mentor = Mentor::findOrFail($id);

        $request->validate([
            'name' => 'required',
            'phone_number' => "required|unique:mentors,phone_number,$mentor->mentor_id,mentor_id",
            'email' => "required|email|unique:mentors,email,$mentor->mentor_id,mentor_id",
        ]);

        DB::beginTransaction();

        try {
            $mentor->name = $request->name;
            $mentor->phone_number = $request->phone_number;
            $mentor->email = $request->email;
            $mentor->save();

            DB::commit();

            return redirect()->route('mentors.show', $mentor->mentor_id)
                ->with('success', 'Mentor edited successfully');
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
            $mentor = Mentor::find($id);
            $mentor->delete();

            DB::commit();

            return response()->json(['success' => true]);
        } catch (\Throwable $th) {
            DB::rollBack();

            return response()->json(['success' => false]);
        }
    }
}
