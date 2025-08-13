<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Admin Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />

    <!-- Animate.css for smooth animations -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet" />

    <style>
        body {
            background: linear-gradient(to right, #f8f9fa, #eef1f5);
            font-family: 'Segoe UI', sans-serif;
        }
        .navbar-brand {
            font-weight: bold;
            letter-spacing: 1px;
        }
        .form-section {
            background: #fff;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            transition: all 0.3s ease-in-out;
        }
        .form-section:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 30px rgba(0,0,0,0.12);
        }
        .btn-primary {
            background: linear-gradient(90deg, #007bff, #0056b3);
            border: none;
        }
        .btn-primary:hover {
            background: linear-gradient(90deg, #0056b3, #003d80);
        }
        .table {
            background: white;
            border-radius: 10px;
            overflow: hidden;
        }
        .table th {
            background-color: #f1f3f6;
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
        <div class="container-fluid">
            <a class="navbar-brand animate__animated animate__fadeInLeft" href="#">Admin Panel</a>
            <button
                class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarNav"
                aria-controls="navbarNav"
                aria-expanded="false"
                aria-label="Toggle navigation"
            >
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse animate__animated animate__fadeInRight" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="#">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <form method="POST" action="{{ url('/logout') }}">
                            @csrf
                            <button class="btn btn-link nav-link text-white" type="submit">Logout</button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Form Section -->
    <div class="container my-4">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8">
                <div class="form-section animate__animated animate__fadeInUp">

                    {{-- Success Messages --}}
                    @if (session('success'))
                        <div class="alert alert-success mb-4 animate__animated animate__fadeInDown">
                            {{ session('success') }}
                        </div>
                    @endif

                    {{-- Error Messages --}}
                    @if ($errors->any())
                        <div class="alert alert-danger mb-4 animate__animated animate__fadeInDown">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- Price ranges -->
                    <form action="{{ url('/admin/dashboard/price') }}" method="POST" class="row g-2 align-items-end">
                        @csrf
                        <div class="col-12 col-sm-8">
                            <label class="form-label" for="startDateInput">Price Ranges</label>
                            <input type="text" id="startDateInput" name="price" class="form-control" required />
                        </div>
                        <div class="col-12 col-sm-4">
                            <button type="submit" class="btn btn-primary w-100">
                                Add Price
                            </button>
                        </div>
                    </form>

                    <!-- Delete Price -->
                    <h5 class="mt-4">Delete Existing Price</h5>
                    <ul class="list-group">
                        @forelse($price as $items)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                {{ $items->price }}
                                <form action="{{ url('/admin/dashboard/price/' . $items->id) }}" method="POST" style="display:inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Delete this price?')">Delete</button>
                                </form>
                            </li>
                        @empty
                            <li class="list-group-item text-muted">No prices yet</li>
                        @endforelse
                    </ul>

                    <!-- Add Date Form -->
                    <form action="{{ url('/admin/dashboard/form') }}" method="POST" class="row g-2 align-items-end mt-4">
                        @csrf
                        <div class="col-12 col-sm-8">
                            <label class="form-label" for="startDateInput">Available Boooking Date</label>
                            <input type="text" id="startDateInput" name="name" class="form-control" required />
                        </div>
                        <div class="col-12 col-sm-4">
                            <button type="submit" class="btn btn-primary w-100">
                                Add Date
                            </button>
                        </div>
                    </form>

                    <!-- Dates List -->
                    <table class="table table-bordered mt-4">
                        <thead>
                            <tr>
                                <th>Date Name</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($dates as $date)
                                <tr>
                                    <td>{{ $date->name }}</td>
                                    <td>
                                        <form
                                            action="{{ url('/admin/dashboard/form/' . $date->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Are you sure you want to delete this date?');"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">
                                                Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
