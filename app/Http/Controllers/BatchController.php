<?php

namespace App\Http\Controllers;

use App\Models\Batch;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class BatchController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data['page_title'] = 'Batch';
        $data['batches'] = Batch::all();

        return view('batches.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $data['page_title'] = 'Create Batch';

        return view('batches.create', $data);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            // 'year' => 'required|integer|between:2000,2100',
            'cabinet' => 'required',
            'schedule_open' => 'required|date|after_or_equal:2000-01-01|before:2100-01-01',
            'schedule_close' => 'required|date|after:schedule_open|after_or_equal:2000-01-01|before:2100-01-01',
        ]);

        DB::beginTransaction();

        try {
            $batch = new Batch();
            $batch->year = date('Y', strtotime($request->schedule_open));
            $batch->cabinet = $request->cabinet;
            $batch->schedule_open = $request->schedule_open;
            $batch->schedule_close = $request->schedule_close;
            $batch->save();

            DB::commit();

            return redirect()->route('batches.show', $batch->batch_id)
                ->with('success', 'New batch successfully added');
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
        $data['batch'] = Batch::findOrFail($id);
        $data['page_title'] = $data['batch']->cabinet;

        return view('batches.show', $data);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $data['page_title'] = 'Edit Batch';
        $data['batch'] = Batch::findOrFail($id);

        return view('batches.edit', $data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            // 'year' => 'required|integer|between:2000,2100',
            'cabinet' => 'required',
            'schedule_open' => 'required|date|after_or_equal:2000-01-01|before:2100-01-01',
            'schedule_close' => 'required|date|after:schedule_open|after_or_equal:2000-01-01|before:2100-01-01',
        ]);

        DB::beginTransaction();

        try {
            $batch = Batch::findOrFail($id);
            $batch->year = date('Y', strtotime($request->schedule_open));
            $batch->cabinet = $request->cabinet;
            $batch->schedule_open = $request->schedule_open;
            $batch->schedule_close = $request->schedule_close;
            $batch->save();

            DB::commit();

            return redirect()->route('batches.show', $batch->batch_id)
                ->with('success', 'Batch edited successfully');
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
            $batch = Batch::find($id);
            $batch->delete();

            DB::commit();

            return response()->json(['success' => true]);
        } catch (\Throwable $th) {
            DB::rollBack();

            return response()->json(['success' => false]);
        }
    }
}
