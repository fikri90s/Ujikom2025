<!DOCTYPE html>
<html>
<head>
    <title>Debug Booking</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2>Debug Booking Form</h2>
        
        <div class="alert alert-info">
            <strong>Auth Status:</strong> {{ Auth::check() ? 'Logged in as ' . Auth::user()->name : 'Not logged in' }}<br>
            <strong>User ID:</strong> {{ Auth::id() ?? 'N/A' }}<br>
            <strong>Route URL:</strong> {{ route('rooms.booking') }}
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('rooms.booking') }}" method="POST" class="border p-4">
            @csrf
            <input type="hidden" name="kamar_id" value="1">
            <input type="hidden" name="hotel_id" value="1">

            <div class="mb-3">
                <label class="form-label">Check-in</label>
                <input type="date" name="check_in" class="form-control" required min="{{ date('Y-m-d') }}" value="{{ date('Y-m-d') }}">
            </div>

            <div class="mb-3">
                <label class="form-label">Check-out</label>
                <input type="date" name="check_out" class="form-control" required value="{{ date('Y-m-d', strtotime('+1 day')) }}">
            </div>

            <div class="row mb-3">
                <div class="col-6">
                    <label class="form-label">Guests</label>
                    <select name="guests" class="form-select">
                        <option value="2" selected>2</option>
                    </select>
                </div>
                <div class="col-6">
                    <label class="form-label">Rooms</label>
                    <select name="rooms" class="form-select">
                        <option value="1" selected>1</option>
                    </select>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Nama Pemesan</label>
                <input type="text" name="nama_pemesan" class="form-control" required value="Test User">
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" required value="test@example.com">
            </div>

            <div class="mb-3">
                <label class="form-label">No. Telepon</label>
                <input type="tel" name="no_telepon" class="form-control" required value="08123456789">
            </div>

            <button type="submit" class="btn btn-primary">Test Booking</button>
        </form>

        <div class="mt-4">
            <h4>Available Kamars:</h4>
            @php
                $kamars = \App\Models\Kamar::with('hotel')->get();
            @endphp
            <ul>
                @foreach($kamars as $kamar)
                    <li>ID: {{ $kamar->id }} - {{ $kamar->nama_kamar }} (Hotel: {{ $kamar->hotel->nama_hotel ?? 'N/A' }})</li>
                @endforeach
            </ul>
        </div>
    </div>
</body>
</html>