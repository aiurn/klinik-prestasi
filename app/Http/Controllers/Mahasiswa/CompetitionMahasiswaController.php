<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Competition;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class CompetitionMahasiswaController extends Controller
{
    public function create()
    {
        $data['page_title'] = 'Buat Kompetisi';

        return view('mahasiswa.competitions.create', $data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'competition_name' => 'required|string|max:255',
            'year' => 'required|integer|between:2000,2100',
            'organizing_institution' => 'required|string|max:255',
            'cluster' => 'required|string|max:255',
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

            return redirect()
                ->back()
                ->with('success', 'Competition successfully created and is now available for use.');
        } catch (\Throwable $th) {
            DB::rollBack();

            return redirect()
                ->back()
                ->withInput()
                ->with('failed', 'Failed create competition: ' . $th->getMessage());
        }
    }
}
