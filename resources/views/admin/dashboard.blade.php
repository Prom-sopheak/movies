<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard | K-Movies</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary-color: #e50914; /* Netflix Red */
            --sidebar-bg: #1a1a1a;
            --main-bg: #121212;
            --card-bg: #1e1e1e;
            --text-color: #e0e0e0;
            --border-color: #333;
        }

        body {
            background-color: var(--main-bg);
            color: var(--text-color);
            font-family: 'Poppins', sans-serif;
            overflow-x: hidden;
        }

        /* Sidebar Styling */
        .sidebar {
            min-height: 100vh;
            background-color: var(--sidebar-bg);
            border-right: 1px solid var(--border-color);
            position: fixed;
            top: 0;
            left: 0;
            width: 260px;
            z-index: 1000;
            display: flex;
            flex-direction: column;
        }

        .brand-logo {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--primary-color);
            text-decoration: none;
            display: block;
            text-align: center;
            padding: 30px 0;
            letter-spacing: 1px;
        }
        .brand-logo span { color: #fff; }

        .nav-link {
            color: #b3b3b3;
            padding: 14px 25px;
            font-size: 1rem;
            transition: all 0.3s;
            border-left: 4px solid transparent;
            display: flex;
            align-items: center;
        }
        .nav-link:hover, .nav-link.active {
            color: #fff;
            background-color: rgba(255, 255, 255, 0.05);
            border-left-color: var(--primary-color);
        }
        .nav-link i { width: 30px; }

        .sidebar-footer {
            margin-top: auto;
            padding: 20px;
        }

        /* Main Content */
        .main-content {
            margin-left: 260px;
            padding: 40px;
        }

        /* Stats Cards */
        .stat-card {
            background-color: var(--card-bg);
            border-radius: 12px;
            padding: 25px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 4px 6px rgba(0,0,0,0.2);
            border: 1px solid var(--border-color);
            transition: transform 0.3s;
        }
        .stat-card:hover { transform: translateY(-5px); border-color: var(--primary-color); }
        .stat-icon {
            width: 50px; height: 50px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }
        .bg-icon-primary { background: rgba(229, 9, 20, 0.15); color: var(--primary-color); }
        .bg-icon-warning { background: rgba(255, 193, 7, 0.15); color: #ffc107; }
        .bg-icon-success { background: rgba(40, 167, 69, 0.15); color: #28a745; }

        /* Modern Table Styling */
        .table-container {
            background-color: var(--card-bg);
            border-radius: 16px;
            padding: 25px;
            border: 1px solid var(--border-color);
        }

        .custom-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 12px; /* Gap between rows */
        }
        .custom-table th {
            color: #888;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            padding: 0 15px 10px 15px;
            border-bottom: 1px solid var(--border-color);
        }
        .custom-table tbody tr {
            background-color: #252525;
            transition: 0.3s;
        }
        .custom-table tbody tr:hover {
            background-color: #2a2a2a;
            transform: scale(1.005);
        }
        .custom-table td {
            padding: 15px;
            vertical-align: middle;
            border: none;
        }
        .custom-table td:first-child { border-top-left-radius: 10px; border-bottom-left-radius: 10px; }
        .custom-table td:last-child { border-top-right-radius: 10px; border-bottom-right-radius: 10px; }

        .movie-img {
            width: 45px; height: 65px;
            object-fit: cover;
            border-radius: 6px;
        }

        .genre-badge {
            background: rgba(255, 255, 255, 0.1);
            color: #ccc;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            border: 1px solid #444;
        }

        /* Action Buttons (Icons Only) */
        .btn-icon {
            width: 38px; height: 38px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: 0.2s;
            border: none;
            margin-left: 5px;
            text-decoration: none; /* Add this to remove underline */
        }
        .btn-edit { background: rgba(13, 110, 253, 0.15); color: #4fa1ff; }
        .btn-edit:hover { background: #0d6efd; color: #fff; }
        
        /* ✅ Style សម្រាប់ប៊ូតុង Episodes ថ្មី */
        .btn-episodes { background: rgba(25, 135, 84, 0.15); color: #198754; }
        .btn-episodes:hover { background: #198754; color: #fff; }

        .btn-delete { background: rgba(220, 53, 69, 0.15); color: #ff6b6b; }
        .btn-delete:hover { background: #dc3545; color: #fff; }

        /* Modal */
        .modal-content { background-color: #222; border: 1px solid #444; color: #fff; }
        .modal-header, .modal-footer { border-color: #333; }
        .btn-close { filter: invert(1); }

        /* Pagination Dark Fix */
        .pagination { margin-bottom: 0; }
        .page-link { background-color: #1a1a1a; border-color: #333; color: #fff; }
        .page-item.active .page-link { background-color: var(--primary-color); border-color: var(--primary-color); }
        .page-item.disabled .page-link { background-color: #111; border-color: #333; }
    </style>
</head>
<body>

    <div class="sidebar">
        <a href="/" class="brand-logo">🎬 <span>K-Movies</span></a>
        
        <nav class="nav flex-column mt-4">
            <a href="{{ route('dashboard') }}" class="nav-link active">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>
            <a href="/" class="nav-link">
                <i class="fas fa-globe"></i> Visit Website
            </a>
            <a href="{{ route('admin.users') }}" class="nav-link">
                <i class="fas fa-users"></i> Users
            </a>
            <a href="{{ route('admin.settings') }}" class="nav-link">
                <i class="fas fa-cog"></i> Settings
            </a>
        </nav>

        <div class="sidebar-footer">
            <button class="btn btn-outline-danger w-100 py-2" data-bs-toggle="modal" data-bs-target="#logoutModal">
                <i class="fas fa-sign-out-alt me-2"></i> Log Out
            </button>
        </div>
    </div>

    <div class="main-content">
        
        <div class="d-flex justify-content-between align-items-center mb-5">
            <div>
                <h2 class="fw-bold mb-1">Dashboard Overview</h2>
                <p class="text-secondary m-0">Welcome back, Admin!</p>
            </div>
            <a href="{{ route('movie.create') }}" class="btn btn-danger btn-lg px-4 rounded-pill shadow-lg">
                <i class="fas fa-plus me-2"></i> Add New Movie
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success bg-success text-white border-0 shadow mb-4 alert-dismissible fade show">
                <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- Statistics Cards --}}
        <div class="row mb-5">
            {{-- Total Revenue --}}
            <div class="col-md-4 mb-3">
                <div class="stat-card">
                    <div>
                        <h3 class="fw-bold mb-0">${{ number_format($totalRevenue, 2) }}</h3>
                        <p class="text-secondary m-0">Total Revenue</p>
                    </div>
                    <div class="stat-icon bg-icon-success"><i class="fas fa-dollar-sign"></i></div>
                </div>
            </div>
            {{-- Total Users --}}
            <div class="col-md-4 mb-3">
                <div class="stat-card">
                    <div>
                        <h3 class="fw-bold mb-0">{{ $totalUsers }}</h3>
                        <p class="text-secondary m-0">Total Users</p>
                    </div>
                    <div class="stat-icon bg-icon-primary"><i class="fas fa-users"></i></div>
                </div>
            </div>
            {{-- Total Movies --}}
            <div class="col-md-4 mb-3">
                <div class="stat-card">
                    <div>
                        <h3 class="fw-bold mb-0">{{ $totalMovies }}</h3>
                        <p class="text-secondary m-0">Total Movies</p>
                    </div>
                    <div class="stat-icon bg-icon-warning"><i class="fas fa-film"></i></div>
                </div>
            </div>
        </div>

        {{-- Sales History Table --}}
        <div class="table-container mb-5">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="fw-bold m-0 text-white"><i class="fas fa-history text-info me-2"></i> Recent Sales</h4>
            </div>

            @if($sales->count() > 0)
                <div class="table-responsive">
                    <table class="custom-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Customer (User)</th>
                                <th>Movie Purchased</th>
                                <th>Price</th>
                                <th class="text-end">Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($sales as $sale)
                            <tr>
                                <td class="text-secondary">#{{ $sale->id }}</td>
                                <td class="fw-bold text-white">{{ $sale->user_name }}</td>
                                <td>
                                    <span class="genre-badge">{{ $sale->movie_title }}</span>
                                </td>
                                <td class="text-success fw-bold">+ ${{ number_format($sale->price, 2) }}</td>
                                <td class="text-secondary text-end small">{{ \Carbon\Carbon::parse($sale->created_at)->format('d M Y, h:i A') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="d-flex justify-content-end mt-3">
                    {{ $sales->links() }}
                </div>
            @else
                <p class="text-center text-secondary py-4">No sales records found.</p>
            @endif
        </div>

        {{-- Movies List Table --}}
        <div class="table-container">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="fw-bold m-0 text-white">🎥 Recent Movies</h4>
            </div>

            <div class="table-responsive">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>POSTER</th>
                            <th>TITLE</th>
                            <th>GENRE</th>
                            <th>YEAR</th>
                            <th>RATING</th>
                            <th class="text-end">ACTIONS</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($movies as $movie)
                        <tr>
                            <td>
                                <img src="{{ asset('storage/' . $movie->poster) }}" class="movie-img" alt="Poster">
                            </td>
                            <td>
                                <div class="fw-bold">{{ $movie->title }}</div>
                            </td>
                            <td><span class="genre-badge">{{ $movie->genre }}</span></td>
                            <td class="text-secondary">{{ $movie->year }}</td>
                            <td class="text-warning fw-bold"><i class="fas fa-star me-1"></i> {{ $movie->rating }}</td>
                            <td class="text-end">
                                {{-- Edit Button --}}
                                <a href="{{ route('movie.edit', $movie->id) }}" class="btn-icon btn-edit" title="Edit">
                                    <i class="fas fa-pen"></i>
                                </a>

                                {{-- ✅ New Episodes Button (ប៊ូតុងភាគ) --}}
                                <a href="{{ route('admin.episodes', $movie->id) }}" class="btn-icon btn-episodes" title="Manage Episodes">
                                    <i class="fas fa-layer-group"></i>
                                </a>

                                {{-- Delete Button --}}
                                <button type="button" class="btn-icon btn-delete" title="Delete" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $movie->id }}">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>

                        <div class="modal fade" id="deleteModal{{ $movie->id }}" tabindex="-1">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title fw-bold text-danger">Confirm Deletion</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body text-center py-4">
                                        <div class="fs-1 text-danger mb-3"><i class="fas fa-exclamation-circle"></i></div>
                                        <p>Are you sure you want to delete <strong>"{{ $movie->title }}"</strong>?</p>
                                        <small class="text-muted">This action cannot be undone.</small>
                                    </div>
                                    <div class="modal-footer justify-content-center border-0">
                                        <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">Cancel</button>
                                        <form action="{{ route('movie.delete', $movie->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger px-4">Delete Movie</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-4 d-flex justify-content-end">
                {{ $movies->links() }}
            </div>
        </div>

    </div>

    <div class="modal fade" id="logoutModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Ready to Leave?</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    Select "Logout" below if you are ready to end your current session.
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-danger">Logout</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>