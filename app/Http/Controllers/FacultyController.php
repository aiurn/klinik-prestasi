<?php

namespace App\Http\Controllers;

use App\Models\Faculty;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class FacultyController extends Controller
{
    public function index()
    {
        $data['page_title'] = 'Faculty';
        $data['faculties'] = Faculty::all();

        return view('faculties.index', $data);
    }

    public function create()
    {
        $data['page_title'] = 'Create Faculty';

        return view('faculties.create', $data);
    }


    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|max:3|unique:faculties,code',
            'name' => 'required|unique:faculties,name',
        ]);

        DB::beginTransaction();

        try {
            $faculty = new Faculty();
            $faculty->code = $request->code;
            $faculty->name = $request->name;
            $faculty->save();

            DB::commit();

            return redirect()->route('faculties.show', $faculty->faculty_id)
                ->with('success', 'New faculty successfully added');
        } catch (\Throwable $th) {
            DB::rollBack();

            return redirect()->back()->with('failed', $th->getMessage());
        }
    }

    public function show($id)
    {
        $data['faculty'] = Faculty::findOrFail($id);
        $data['page_title'] = $data['faculty']->name;

        return view('faculties.show', $data);
    }

    public function edit($id)
    {
        $data['page_title'] = 'Edit Faculty';
        $data['faculty'] = Faculty::findOrFail($id);

        return view('faculties.edit', $data);
    }


    public function update(Request $request, $id)
    {
        $faculty = Faculty::findOrFail($id);
        
        $request->validate([
            'code' => "required|max:3|unique:faculties,code,$faculty->faculty_id,faculty_id",
            'name' => 'required|unique:faculties,name,$faculty->faculty_id,faculty_id',
        ]);

        DB::beginTransaction();

        try {
            $faculty->code = $request->code;
            $faculty->name = $request->name;
            $faculty->save();

            DB::commit();

            return redirect()->route('faculties.show', $faculty->faculty_id)
                ->with('success', 'Faculty edited successfully');
        } catch (\Throwable $th) {
            DB::rollBack();

            return redirect()->back()->with('failed', $th->getMessage());
        }
    }


    public function destroy($id)
    {
        DB::beginTransaction();

        try {
            $faculty = Faculty::find($id);
            $faculty->delete();

            DB::commit();

            return response()->json(['success' => true]);
        } catch (\Throwable $th) {
            DB::rollBack();

            return response()->json(['success' => false]);
        }
    }
}
