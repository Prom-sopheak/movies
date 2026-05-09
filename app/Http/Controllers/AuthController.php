<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB; // ✅ ចាំបាច់៖ ត្រូវហៅ DB មកប្រើសម្រាប់ការគណនា និង Join Tables
use App\Models\Movie;
use App\Models\User;

class AuthController extends Controller
{
    // --- 1. LOGIN SYSTEM ---
    
    // បង្ហាញ Form Login
    public function showLogin() {
        return view('auth.login');
    }

    // ដំណើរការ Login
    public function login(Request $request) {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // ✅ លក្ខខណ្ឌពិសេស៖
            // 1. បើជា Admin -> ទៅ Dashboard
            if (auth()->user()->is_admin == 1) {
                return redirect()->route('dashboard');
            }
            
            // 2. បើជា User ធម្មតា -> ទៅកន្លែងដែលគាត់ចង់ទៅ (intended) ឬទៅទំព័រដើម
            return redirect()->intended('/'); 
        }

        return back()->withErrors(['email' => 'អ៊ីមែល ឬ ពាក្យសម្ងាត់មិនត្រឹមត្រូវ!']);
    }

    // --- 2. REGISTER SYSTEM ---

    // បង្ហាញ Form ចុះឈ្មោះ
    public function showRegister() {
        return view('auth.register');
    }

    // ដំណើរការចុះឈ្មោះ
    public function register(Request $request) {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6|confirmed',
        ]);

        // បង្កើត User ថ្មី
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'is_admin' => 0 
        ]);

        // Login ឱ្យគាត់ភ្លាមៗបន្ទាប់ពីចុះឈ្មោះ
        Auth::login($user);

        return redirect('/')->with('success', 'ចុះឈ្មោះជោគជ័យ! រីករាយទស្សនា។');
    }

    // --- 3. LOGOUT ---
    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }

    // --- 4. ADMIN DASHBOARD PAGES ---

    // បង្ហាញ Dashboard (កែថ្មី៖ បន្ថែមស្ថិតិលក់)
    public function dashboard() {
        // 1. ស្ថិតិទូទៅ
        $totalMovies = Movie::count();
        $totalUsers = User::where('is_admin', 0)->count();
        
        // 💰 2. គណនាចំណូលសរុប (បូកសរុប field 'price' ក្នុង table 'purchases')
        // ប្រសិនបើ table 'purchases' អត់មាន field 'price' ទេ សូមប្រើតម្លៃថេរគុណនឹងចំនួនក៏បាន
        // ប៉ុន្តែល្អបំផុតគឺគួរមាន field price ក្នុង table purchases
        $totalRevenue = DB::table('purchases')->sum('price');

        // 🧾 3. ទាញយកប្រវត្តិការលក់ (Join 3 tables: purchases, users, movies)
        $sales = DB::table('purchases')
                    ->join('users', 'purchases.user_id', '=', 'users.id')
                    ->join('movies', 'purchases.movie_id', '=', 'movies.id')
                    ->select('purchases.*', 'users.name as user_name', 'movies.title as movie_title')
                    ->orderBy('purchases.created_at', 'desc')
                    ->paginate(10); // បង្ហាញ ១០ ជួរក្នុងមួយទំព័រ

        // រឿងដែលមានស្រាប់ (សម្រាប់បង្ហាញក្នុងតារាង movie list - បង្ហាញតែ 5 រឿងចុងក្រោយបានហើយក្នុង dashboard)
        $movies = Movie::latest()->paginate(5);

        return view('admin.dashboard', compact('movies', 'totalMovies', 'totalUsers', 'totalRevenue', 'sales'));
    }

    // បង្ហាញទំព័រ Users
    public function users() {
        return view('admin.users');
    }

    // បង្ហាញទំព័រ Settings
    public function settings() {
        return view('admin.settings');
    }

    // --- 5. USER PROFILE ---

    // បង្ហាញទំព័រ Profile
    public function showProfile() {
        return view('profile.index');
    }

    // កែប្រែព័ត៌មាន Profile
    public function updateProfile(Request $request) {
        $user = User::find(auth()->id());

        $request->validate([
            'name' => 'required|string|max:255',
            'password' => 'nullable|min:6|confirmed', 
        ]);

        $user->name = $request->name;

        // បើមានការបញ្ចូល Password ថ្មី ចាំដូរ
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();
        return back()->with('success', 'ព័ត៌មានរបស់អ្នកត្រូវបានកែប្រែ!');
    }

    // ✅ បង្ហាញប្រវត្តិការទិញ
    public function purchases() {
        $user = auth()->user();
        
        // ទាញយករឿងដែល User បានទិញ (មានតម្លៃក្នុង Pivot table)
        $purchases = $user->purchases()->orderBy('pivot_created_at', 'desc')->get();
        
        return view('profile.purchases', compact('purchases'));
    }
}