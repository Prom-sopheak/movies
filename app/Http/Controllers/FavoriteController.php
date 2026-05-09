<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Movie;

class FavoriteController extends Controller
{
    // ដាក់/ដក រឿងចេញពី My List (Toggle)
    public function toggle($id) {
        $user = auth()->user();
        $movie = Movie::findOrFail($id);

        // ប្រើ toggle: បើមានហើយវានឹងដកចេញ បើអត់ទាន់មានវានឹងដាក់ចូល
        $user->favorites()->toggle($movie->id);

        return back(); // ត្រឡប់ទៅកន្លែងដើមវិញ
    }

    // បង្ហាញរឿងក្នុង My List
    public function index() {
        $movies = auth()->user()->favorites()->paginate(8);
        return view('profile.favorites', compact('movies'));
    }
}