<?php

namespace App\Http\Controllers;

use App\Models\Major;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class MajorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data['page_title'] = 'Major';
        $data['majors'] = Major::all();

        return view('majors.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $data['page_title'] = 'Create Major';

        return view('majors.create', $data);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required',
            'name' => 'required',
        ]);

        DB::beginTransaction();

        try {
            $major = new Major();
            $major->code = $request->code;
            $major->name = $request->name;
            $major->save();

            DB::commit();

            return redirect()->route('majors.show', $major->major_id)
                ->with('success', 'New major successfully added');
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
        $data['major'] = Major::findOrFail($id);
        $data['page_title'] = $data['major']->name;

        return view('majors.show', $data);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $data['page_title'] = 'Edit Major';
        $data['major'] = Major::findOrFail($id);

        return view('majors.edit', $data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'code' => 'required',
            'name' => 'required',
        ]);

        DB::beginTransaction();

        try {
            $major = Major::findOrFail($id);
            $major->code = $request->code;
            $major->name = $request->name;
            $major->save();

            DB::commit();

            return redirect()->route('majors.show', $major->major_id)
                ->with('success', 'Major edited successfully');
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
            $major = Major::find($id);
            $major->delete();

            DB::commit();

            return response()->json(['success' => true]);
        } catch (\Throwable $th) {
            DB::rollBack();

            return response()->json(['success' => false]);
        }
    }
}
