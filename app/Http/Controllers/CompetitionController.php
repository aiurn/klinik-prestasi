<?php

namespace App\Http\Controllers;

use App\Models\Competition;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class CompetitionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data['page_title'] = 'Competition';

        $data['competitions'] = Competition::orderBy('competition_name', 'asc')->get();

        return view('competitions.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $data['page_title'] = 'Create Competition';

        return view('competitions.create', $data);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'competition_name' => 'required',
            'year' => 'required|integer|between:2000,2100',
            'organizing_institution' => 'required',
            'cluster' => 'required',
            'guidebook_link' => 'nullable|url',
        ]);

        DB::beginTransaction();

        try {
            $competition = new Competition();
            $competition->competition_name = $request->competition_name;
            $competition->year = $request->year;
            $competition->organizing_institution = $request->organizing_institution;
            $competition->cluster = $request->cluster;
            $competition->guidebook_link = $request->guidebook_link;
            $competition->save();

            DB::commit();

            return redirect()->route('competitions.show', $competition->competition_id)
                ->with('success', 'New competition successfully added');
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
        $data['competition'] = Competition::findOrFail($id);
        $data['page_title'] = $data['competition']->competition_name;

        return view('competitions.show', $data);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $data['page_title'] = 'Edit Competition';
        $data['competition'] = Competition::findOrFail($id);

        return view('competitions.edit', $data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'competition_name' => 'required',
            'year' => 'required|integer|between:2000,2100',
            'organizing_institution' => 'required',
            'cluster' => 'required',
            'guidebook_link' => 'nullable|url',
        ]);

        DB::beginTransaction();

        try {
            $competition = Competition::findOrFail($id);
            $competition->competition_name = $request->competition_name;
            $competition->year = $request->year;
            $competition->organizing_institution = $request->organizing_institution;
            $competition->cluster = $request->cluster;
            $competition->guidebook_link = $request->guidebook_link;
            $competition->save();

            DB::commit();

            return redirect()->route('competitions.show', $competition->competition_id)
                ->with('success', 'Competition edited successfully');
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
            $competition = Competition::find($id);
            $competition->delete();

            DB::commit();

            return response()->json(['success' => true]);
        } catch (\Throwable $th) {
            DB::rollBack();

            return response()->json(['success' => false]);
        }
    }
}
