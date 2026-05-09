@extends('layout')

@section('content')
<div class="container mt-4">
    
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="text-white">
            <i class="fas fa-layer-group text-warning me-2"></i> 
            គ្រប់គ្រងភាគរឿង: <span class="text-warning">"{{ $movie->title }}"</span>
        </h3>
        <a href="{{ route('dashboard') }}" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> ត្រឡប់ទៅ Dashboard</a>
    </div>

    {{-- Message Success --}}
    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm mb-4">
            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
        </div>
    @endif

    <div class="row">
        {{-- ផ្នែកខាងឆ្វេង: Form បញ្ចូលភាគថ្មី --}}
        <div class="col-md-4">
            <div class="card bg-dark border-secondary p-3 shadow">
                <h5 class="text-white mb-3"><i class="fas fa-plus-circle text-success"></i> បន្ថែមភាគថ្មី</h5>
                
                <form action="{{ route('episodes.store', $movie->id) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="text-secondary small">លេខភាគ (Episode No.)</label>
                        <input type="text" name="episode_number" class="form-control bg-secondary text-white border-0" placeholder="Ex: EP1" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="text-secondary small">ចំណងជើង (Optional)</label>
                        <input type="text" name="title" class="form-control bg-secondary text-white border-0" placeholder="Ex: The Beginning">
                    </div>

                    <div class="mb-3">
                        <label class="text-secondary small">Video URL (YouTube/Embed)</label>
                        <input type="url" name="video_url" class="form-control bg-secondary text-white border-0" placeholder="https://..." required>
                    </div>

                    <button class="btn btn-success w-100">រក្សាទុក (Save)</button>
                </form>
            </div>
        </div>

        {{-- ផ្នែកខាងស្តាំ: តារាងបញ្ជីភាគ --}}
        <div class="col-md-8">
            <div class="card bg-dark border-secondary p-3 shadow">
                <h5 class="text-white mb-3"><i class="fas fa-list"></i> បញ្ជីភាគដែលមានស្រាប់ ({{ $episodes->count() }})</h5>
                
                @if($episodes->count() > 0)
                <div class="table-responsive">
                    <table class="table table-dark table-hover align-middle">
                        <thead>
                            <tr class="text-secondary">
                                <th>ភាគ</th>
                                <th>ចំណងជើង</th>
                                <th>Link</th>
                                <th class="text-end" style="width: 120px;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($episodes as $ep)
                            <tr>
                                <td><span class="badge bg-primary">{{ $ep->episode_number }}</span></td>
                                <td>{{ $ep->title ?? '-' }}</td>
                                <td><a href="{{ $ep->video_url }}" target="_blank" class="text-info small">Open Link</a></td>
                                <td class="text-end">
                                    
                                    {{-- 🟡 ប៊ូតុង Edit (បើក Modal) --}}
                                    <button class="btn btn-warning btn-sm rounded-circle me-1" data-bs-toggle="modal" data-bs-target="#editModal{{ $ep->id }}">
                                        <i class="fas fa-pen"></i>
                                    </button>

                                    {{-- 🔴 ប៊ូតុង Delete --}}
                                    <form action="{{ route('episodes.delete', $ep->id) }}" method="POST" class="d-inline">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-danger btn-sm rounded-circle" onclick="return confirm('តើអ្នកពិតជាចង់លុបភាគនេះមែនទេ?')">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>

                                </td>
                            </tr>

                            {{-- 🔥 EDIT MODAL (សម្រាប់ភាគនីមួយៗ) --}}
                            <div class="modal fade" id="editModal{{ $ep->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content bg-dark border-secondary text-white">
                                        <div class="modal-header border-secondary">
                                            <h5 class="modal-title text-warning"><i class="fas fa-edit me-2"></i> កែប្រែភាគ: {{ $ep->episode_number }}</h5>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <form action="{{ route('episodes.update', $ep->id) }}" method="POST">
                                                @csrf
                                                @method('PUT')

                                                <div class="mb-3">
                                                    <label class="text-secondary small">លេខភាគ</label>
                                                    <input type="text" name="episode_number" value="{{ $ep->episode_number }}" class="form-control bg-secondary text-white border-0" required>
                                                </div>

                                                <div class="mb-3">
                                                    <label class="text-secondary small">ចំណងជើង</label>
                                                    <input type="text" name="title" value="{{ $ep->title }}" class="form-control bg-secondary text-white border-0">
                                                </div>

                                                <div class="mb-3">
                                                    <label class="text-secondary small">Video URL</label>
                                                    <input type="url" name="video_url" value="{{ $ep->video_url }}" class="form-control bg-secondary text-white border-0" required>
                                                </div>

                                                <div class="text-end">
                                                    <button type="button" class="btn btn-secondary me-2" data-bs-dismiss="modal">បោះបង់</button>
                                                    <button type="submit" class="btn btn-warning fw-bold">រក្សាទុកការកែប្រែ</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            {{-- ចប់ Modal --}}

                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                    <p class="text-secondary text-center py-5">មិនទាន់មានភាគនៅឡើយទេ។</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection