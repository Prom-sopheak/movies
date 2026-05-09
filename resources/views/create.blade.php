@extends('layout')

@section('content')

<style>
    /* 🔥 Custom Styles for Add Movie Page */
    
    /* 1. Glassmorphism Card (ផ្ទៃថ្លាៗមើលទៅទំនើប) */
    .glass-card {
        background: rgba(30, 30, 30, 0.6); /* ពណ៌ខ្មៅស្រអាប់ */
        backdrop-filter: blur(15px); /* ធ្វើឱ្យផ្ទៃខាងក្រោយព្រាល */
        border: 1px solid rgba(255, 255, 255, 0.1); /* បន្ទាត់ស្តើងៗ */
        border-radius: 20px;
        box-shadow: 0 20px 50px rgba(0,0,0,0.5); /* ស្រមោលធំ */
        overflow: hidden;
    }

    /* 2. Custom Input Fields (ប្រអប់សរសេរ) */
    .modern-input {
        background-color: #0f0f0f !important; /* ពណ៌ផ្ទៃក្នុងប្រអប់ */
        border: 1px solid #333 !important;
        color: #e0e0e0 !important;
        border-radius: 12px;
        padding: 12px 15px;
        transition: all 0.3s ease;
        font-size: 1rem;
    }

    /* Effect ពេលចុចសរសេរ (Neon Glow) */
    .modern-input:focus {
        border-color: #e50914 !important; /* ពណ៌ក្រហម */
        box-shadow: 0 0 15px rgba(229, 9, 20, 0.4) !important; /* ពន្លឺសាយ */
        outline: none;
    }

    /* 3. Custom File Input (ប្រអប់ដាក់រូប) */
    .modern-input[type="file"]::file-selector-button {
        background-color: #333;
        color: #fff;
        border: none;
        padding: 8px 15px;
        border-radius: 8px;
        margin-right: 15px;
        transition: 0.3s;
        cursor: pointer;
    }
    .modern-input[type="file"]::file-selector-button:hover {
        background-color: #e50914;
    }

    /* 4. Labels */
    .form-label {
        font-weight: 600;
        color: #bbb;
        margin-bottom: 8px;
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    /* 5. Save Button (ប៊ូតុងរក្សាទុក) */
    .btn-glow {
        background: linear-gradient(45deg, #e50914, #ff4b5c);
        border: none;
        color: white;
        padding: 12px;
        border-radius: 12px;
        font-weight: bold;
        text-transform: uppercase;
        letter-spacing: 1px;
        transition: all 0.4s ease;
        box-shadow: 0 5px 15px rgba(229, 9, 20, 0.4);
    }
    .btn-glow:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(229, 9, 20, 0.6);
        color: white;
    }

    /* Dropdown Arrow Customization */
    select.modern-input {
        appearance: none;
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%23e50914' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M2 5l6 6 6-6'/%3e%3c/svg%3e");
        background-repeat: no-repeat;
        background-position: right 1rem center;
        background-size: 16px 12px;
    }
</style>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-lg-7 col-md-9">
            
            <div class="glass-card p-5">
                <div class="text-center mb-5">
                    <h2 class="fw-bold text-white mb-1">🎬 ADD NEW MOVIE</h2>
                    <p class="text-secondary small">ចែករំលែករឿងថ្មីៗទៅកាន់ពិភពលោក</p>
                    <hr class="mx-auto border-danger opacity-100" style="width: 60px; height: 3px;">
                </div>
                
                <form action="{{ route('movie.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    {{-- 1. Title Input --}}
                    <div class="mb-4">
                        <label class="form-label"><i class="fas fa-heading me-2 text-danger"></i> ចំណងជើងរឿង (Title)</label>
                        <input type="text" name="title" value="{{ old('title') }}" 
                               class="form-control modern-input @error('title') is-invalid @enderror" 
                               placeholder="ឧទាហរណ៍: Avengers: Endgame">
                        @error('title') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                    </div>

                    <div class="row">
                        {{-- 2. Genre Input --}}
                        <div class="col-md-6 mb-4">
                            <label class="form-label"><i class="fas fa-theater-masks me-2 text-danger"></i> ប្រភេទ (Genre)</label>
                            <select name="genre" class="form-select modern-input" required>
                                <option value="" selected disabled>ជ្រើសរើសប្រភេទ...</option>
                                <option value="Action" {{ old('genre') == 'Action' ? 'selected' : '' }}>Action</option>
                                <option value="Comedy" {{ old('genre') == 'Comedy' ? 'selected' : '' }}>Comedy</option>
                                <option value="Romance" {{ old('genre') == 'Romance' ? 'selected' : '' }}>Romance</option>
                                <option value="Horror" {{ old('genre') == 'Horror' ? 'selected' : '' }}>Horror</option>
                                <option value="Drama" {{ old('genre') == 'Drama' ? 'selected' : '' }}>Drama</option>
                                <option value="Sci-Fi" {{ old('genre') == 'Sci-Fi' ? 'selected' : '' }}>Sci-Fi</option>
                                <option value="Anime" {{ old('genre') == 'Anime' ? 'selected' : '' }}>Anime</option>
                            </select>
                        </div>

                        {{-- 3. Year Input --}}
                        <div class="col-md-6 mb-4">
                            <label class="form-label"><i class="fas fa-calendar-alt me-2 text-danger"></i> ឆ្នាំចេញផ្សាយ</label>
                            <input type="number" name="year" value="{{ old('year', date('Y')) }}" 
                                   class="form-control modern-input">
                        </div>
                    </div>

                    {{-- 4. Rating & Trailer --}}
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label class="form-label"><i class="fas fa-star me-2 text-danger"></i> ពិន្ទុ (0-10)</label>
                            <input type="number" step="0.1" name="rating" value="{{ old('rating') }}" 
                                   class="form-control modern-input" placeholder="8.5">
                        </div>
                        <div class="col-md-6 mb-4">
                            <label class="form-label"><i class="fab fa-youtube me-2 text-danger"></i> Trailer URL</label>
                            <input type="url" name="trailer" value="{{ old('trailer') }}" 
                                   class="form-control modern-input" placeholder="https://youtube.com/...">
                        </div>
                    </div>

                    {{-- Description --}}
                    <div class="mb-4">
                        <label class="form-label"><i class="fas fa-align-left me-2 text-danger"></i> ការបរិយាយ (Description)</label>
                        <textarea name="description" rows="3" class="form-control modern-input" placeholder="សរសេរអំពីសាច់រឿងសង្ខេប..."></textarea>
                    </div>

                    {{-- 5. Poster Input --}}
                    <div class="mb-5">
                        <label class="form-label"><i class="fas fa-image me-2 text-danger"></i> រូបភាព Poster</label>
                        <input type="file" name="poster" class="form-control modern-input">
                    </div>

                    {{-- Action Buttons --}}
                    <button type="submit" class="btn btn-glow w-100 mb-3">
                        <i class="fas fa-save me-2"></i> រក្សាទុកទិន្នន័យ (SAVE MOVIE)
                    </button>
                    
                    <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary w-100 border-0" style="background: transparent; color: #aaa;">
                        <i class="fas fa-arrow-left me-2"></i> ត្រឡប់ទៅ Dashboard វិញ
                    </a>
                </form>
            </div>

        </div>
    </div>
</div>

@endsection