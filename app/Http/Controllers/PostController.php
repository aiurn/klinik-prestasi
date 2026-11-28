<?php

namespace App\Http\Controllers;

use App\Models\Competition;
use App\Models\Post;
use App\Models\Profile;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data['page_title'] = 'Post';
        $data['posts'] = Post::with(['profile', 'competition'])->get();

        return view('posts.index', $data);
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
        $data['post'] = Post::with(['profile', 'competition'])
            ->findOrFail($id);

        $data['page_title'] = 'Show Post';

        return view('posts.show', $data);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $data['post'] = Post::findOrFail($id);
        $data['profiles'] = Profile::all();
        $data['competitions'] = Competition::all();
        $data['page_title'] = 'Edit Post';

        return view('posts.edit', $data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $post = Post::findOrFail($id);

        $request->validate([
            'profile_id' => 'required|exists:profiles,profile_id',
            'competition_id' => 'required|exists:competitions,competition_id',
            'quota' => 'required|integer|min:1',
            'filled_quota' => 'required|integer|min:0|lte:quota',
            'post_date' => 'required|date',
            'deadline' => 'required|date|after:post_date',
            'description' => 'nullable',
        ]);

        DB::beginTransaction();
        try {
            $post->profile_id = $request->profile_id;
            $post->competition_id = $request->competition_id;
            $post->quota = $request->quota;
            $post->filled_quota = $request->filled_quota;
            $post->deadline = $request->deadline;
            $post->post_date = $request->post_date;
            $post->description = $request->description;
            $post->save();

            DB::commit();

            return redirect()->route('posts.show', $post->post_id)
                ->with('success', 'Post edited successfully');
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
            $post = Post::find($id);
            $post->delete();

            DB::commit();

            return response()->json(['success' => true]);
        } catch (\Throwable $th) {
            DB::rollBack();

            return response()->json(['success' => false]);
        }
    }
}
