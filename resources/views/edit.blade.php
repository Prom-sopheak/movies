@extends('layout')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card p-4 bg-dark text-white border-secondary"> {{-- ថែម class ឱ្យត្រូវនឹង Dark Mode --}}
            <h3 class="mb-3 text-center text-warning">កែប្រែទិន្នន័យរឿង</h3>

            <form action="{{ route('movie.update', $movie->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT') 
                
                {{-- 1. Title --}}
                <div class="mb-3">
                    <label class="form-label">ចំណងជើង</label>
                    <input type="text" name="title" value="{{ old('title', $movie->title) }}" 
                           class="form-control bg-dark text-white border-secondary">
                </div>

                <div class="row">
                    {{-- 2. Genre --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Genre</label>
                        <input type="text" name="genre" value="{{ old('genre', $movie->genre) }}" 
                               class="form-control bg-dark text-white border-secondary">
                    </div>
                    {{-- 3. Year --}}
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Year</label>
                        <input type="number" name="year" value="{{ old('year', $movie->year) }}" 
                               class="form-control bg-dark text-white border-secondary">
                    </div>
                </div>

                {{-- 4. Rating --}}
                <div class="mb-3">
                    <label class="form-label">Rating</label>
                    <input type="number" step="0.1" name="rating" value="{{ old('rating', $movie->rating) }}" 
                           class="form-control bg-dark text-white border-secondary">
                </div>

                {{-- ✅ 5. Trailer URL (កន្លែងដាក់ Link ថ្មី) --}}
                <div class="mb-3">
                    <label class="form-label">YouTube Trailer URL</label>
                    <input type="url" name="trailer" value="{{ old('trailer', $movie->trailer) }}" 
                           class="form-control bg-dark text-white border-secondary"
                           placeholder="https://www.youtube.com/watch?v=...">
                </div>

                {{-- 6. Poster --}}
                <div class="mb-4">
                    <label class="form-label">Poster (ទុកចោលបើមិនចង់ប្តូរ)</label>
                    <input type="file" name="poster" class="form-control bg-dark text-white border-secondary">
                    
                    {{-- បង្ហាញរូបចាស់ --}}
                    @if($movie->poster)
                        <div class="mt-2">
                            <small class="text-muted d-block mb-1">រូបភាពបច្ចុប្បន្ន៖</small>
                            <img src="{{ asset('storage/' . $movie->poster) }}" width="100" class="rounded border border-secondary">
                        </div>
                    @endif
                </div>

                <button type="submit" class="btn btn-warning w-100 fw-bold text-dark">រក្សាទុកការកែប្រែ</button>
                <a href="{{ route('dashboard') }}" class="btn btn-link text-secondary w-100 mt-2 text-decoration-none">
                    <i class="fas fa-arrow-left"></i> ត្រឡប់ទៅ Dashboard
                </a>
            </form>
        </div>
    </div>
</div>
@endsection