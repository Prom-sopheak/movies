<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Movie;
use App\Models\Episode;

class EpisodeController extends Controller
{
    // 1. បង្ហាញទំព័រ Manage Episodes របស់រឿងមួយ
    public function index($id) {
        $movie = Movie::findOrFail($id);
        // ទាញយកភាគទាំងអស់របស់រឿងនេះ
        $episodes = $movie->episodes()->orderBy('id', 'asc')->get();
        
        return view('admin.episodes', compact('movie', 'episodes'));
    }

    // 2. រក្សាទុកភាគថ្មី (Store Episode)
    public function store(Request $request, $id) {
        $request->validate([
            'episode_number' => 'required', // ឧ. EP1
            'video_url' => 'required', // Link YouTube
        ]);

        Episode::create([
            'movie_id' => $id,
            'episode_number' => $request->episode_number,
            'title' => $request->title,
            'video_url' => $request->video_url,
        ]);

        return back()->with('success', 'បានបន្ថែមភាគថ្មីជោគជ័យ!');
    }

    // ✅ 4. កែប្រែភាគ (Update Episode) - បន្ថែមថ្មី
    public function update(Request $request, $id) {
        $request->validate([
            'episode_number' => 'required',
            'video_url' => 'required',
        ]);

        $episode = Episode::findOrFail($id);
        
        $episode->update([
            'episode_number' => $request->episode_number,
            'title' => $request->title,
            'video_url' => $request->video_url,
        ]);

        return back()->with('success', 'បានកែប្រែភាគនេះជោគជ័យ!');
    }

    // 3. លុបភាគ (Delete Episode)
    public function destroy($id) {
        $episode = Episode::findOrFail($id);
        $episode->delete();

        return back()->with('success', 'បានលុបភាគនេះជោគជ័យ!');
    }
}