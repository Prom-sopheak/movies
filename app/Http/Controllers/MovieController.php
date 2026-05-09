<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use App\Models\History; // ✅ ត្រូវប្រាកដថាបាន Import Model នេះ
use Illuminate\Http\Request;

class MovieController extends Controller
{
    // 1. បង្ហាញតារាងរឿង និង Search + Pagination
    public function index(Request $request) {
        $search = $request->input('search');

        if ($search) {
            $movies = Movie::where('title', 'LIKE', "%{$search}%")
                        ->orWhere('genre', 'LIKE', "%{$search}%")
                        ->latest()
                        ->paginate(8); 
            
            $movies->appends(['search' => $search]);
        } else {
            $movies = Movie::latest()->paginate(8);
        }

        return view('welcome', compact('movies'));
    }

    // 2. បង្ហាញ Form បញ្ចូលរឿង
    public function create() {
        return view('create');
    }

    // 3. រក្សាទុកទិន្នន័យ (Store)
    public function store(Request $request) {
        $request->validate([
            'title' => 'required',
            'poster' => 'required|image',
            'rating' => 'required|numeric|max:10',
        ]);

        $input = $request->except('_token'); 
        
        if ($request->hasFile('poster')) {
            $input['poster'] = $request->file('poster')->store('posters', 'public');
        }

        Movie::create($input);

        return redirect('/')->with('success', 'បានបញ្ចូលរឿងថ្មីដោយជោគជ័យ!');
    }

    // 4. បង្ហាញ Form កែប្រែ (Edit Form)
    public function edit($id) {
        $movie = Movie::findOrFail($id);
        return view('edit', compact('movie'));
    }

    // 5. ធ្វើការកែប្រែទិន្នន័យ (Update Logic)
    public function update(Request $request, $id) {
        $request->validate([
            'title' => 'required',
            'rating' => 'required|numeric|max:10',
        ]);

        $movie = Movie::findOrFail($id);
        $input = $request->except(['_token', '_method']);

        if ($request->hasFile('poster')) {
            $input['poster'] = $request->file('poster')->store('posters', 'public');
        } else {
            unset($input['poster']);
        }

        $movie->update($input);

        return redirect('/')->with('success', 'ទិន្នន័យត្រូវបានកែប្រែជោគជ័យ!');
    }

    // 6. លុបទិន្នន័យ (Delete Logic)
    public function destroy($id) {
        $movie = Movie::findOrFail($id);
        $movie->delete();

        return redirect('/')->with('success', 'រឿងត្រូវបានលុបដោយជោគជ័យ!'); 
    }

    // 7. បង្ហាញព័ត៌មានលម្អិតនៃរឿងនីមួយៗ (Detail Page)
    public function show($id) {
        $movie = Movie::findOrFail($id);
        return view('show', compact('movie'));
    }

    // 8. ស្វែងរកតាមប្រភេទរឿង (Filter by Genre)
    public function filterByGenre($name) {
        $movies = Movie::where('genre', 'LIKE', "%{$name}%")
                        ->latest()
                        ->paginate(8);
        
        return view('welcome', compact('movies'));
    }

    // ✅ 9. ទំព័រមើលវីដេអូ (Watch Page) - រួមបញ្ចូលការកត់ត្រាប្រវត្តិ (History)
    public function watch(Request $request, $id) {
        $movie = Movie::findOrFail($id);

        // 🔒 ឆែកសិទ្ធិមើល (Auth & Purchase)
        if (!auth()->check()) return redirect()->route('login');
        
        $user = auth()->user();
        $hasPurchased = $user->purchases->contains($id);
        $isAdmin = $user->is_admin == 1;

        if (!$hasPurchased && !$isAdmin) {
            return redirect()->route('payment.index', $id)->with('error', 'សូមទិញរឿងនេះជាមុនសិន ដើម្បីទស្សនា!');
        }

        // ✅ កត់ត្រាប្រវត្តិការទស្សនា (Watching History)
        // បើធ្លាប់មើលហើយ វានឹង Update តែម៉ោងមើលចុងក្រោយ (updated_at)
        History::updateOrCreate(
            ['user_id' => $user->id, 'movie_id' => $id],
            ['updated_at' => now()]
        );

        // --- 🔥 ផ្នែកគ្រប់គ្រងរឿងភាគ ---
        $episodes = $movie->episodes()->orderBy('id', 'asc')->get();
        $currentEpisode = null;
        $videoLink = $movie->trailer;

        if ($episodes->count() > 0) {
            if ($request->has('episode')) {
                $currentEpisode = $episodes->where('id', $request->episode)->first();
            }
            if (!$currentEpisode) {
                $currentEpisode = $episodes->first();
            }
            $videoLink = $currentEpisode->video_url;
        }

        // --- 🛠️ សម្រាំងយក YouTube ID ដោយប្រើ Regex ---
        $youtubeId = null;
        if ($videoLink) {
            if (preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})%i', $videoLink, $match)) {
                $youtubeId = $match[1];
            }
        }

        $embedUrl = $youtubeId ? "https://www.youtube.com/embed/" . $youtubeId : null;

        // ✅ រកមើលភាគបន្ទាប់ (Next Episode URL)
        $nextEpisodeUrl = null;
        if ($currentEpisode) {
            $nextEp = $episodes->where('id', '>', $currentEpisode->id)->first();
            if ($nextEp) {
                $nextEpisodeUrl = "?episode=" . $nextEp->id;
            }
        }

        $nextMovie = Movie::where('id', '>', $id)->orderBy('id', 'asc')->first();

        return view('watch', compact('movie', 'embedUrl', 'nextMovie', 'episodes', 'currentEpisode', 'youtubeId', 'nextEpisodeUrl'));
    }

    // ✅ 10. បង្ហាញបញ្ជីប្រវត្តិការទស្សនា (History Page)
    public function history() {
        $histories = History::where('user_id', auth()->id())
                        ->with('movie')
                        ->orderBy('updated_at', 'desc')
                        ->get();

        return view('history', compact('histories'));
    }

    // ✅ 11. Live Search
    public function liveSearch(Request $request) {
        $query = $request->get('query');
        
        $movies = Movie::where('title', 'LIKE', "%{$query}%")
                        ->orWhere('genre', 'LIKE', "%{$query}%")
                        ->select('id', 'title', 'poster', 'year', 'rating')
                        ->limit(5)
                        ->get();

        return response()->json($movies);
    }
}