<!DOCTYPE html>
<html>
<head>
    <title>Test Complete System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2>Test Complete System</h2>
        
        <div class="alert alert-info">
            <strong>Auth Status:</strong> {{ Auth::check() ? 'Logged in as ' . Auth::user()->name : 'Not logged in' }}<br>
            <strong>User ID:</strong> {{ Auth::id() ?? 'N/A' }}
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="row">
            <div class="col-md-6">
                <h4>Quick Actions</h4>
                <div class="d-grid gap-2">
                    @if(!Auth::check())
                        <a href="/quick-login" class="btn btn-primary">Quick Login</a>
                    @endif
                    <a href="/test-direct-booking" class="btn btn-success">Test Direct Booking</a>
                    <a href="/debug-booking-form" class="btn btn-warning">Test Booking Form</a>
                    <a href="{{ route('riwayat') }}" class="btn btn-info">View Riwayat</a>
                    <a href="{{ route('rooms.index') }}" class="btn btn-secondary">View Hotels</a>
                </div>
            </div>
            
            <div class="col-md-6">
                <h4>System Status</h4>
                @php
                    $kamars = \App\Models\Kamar::count();
                    $hotels = \App\Models\Hotel::count();
                    $bookings = \App\Models\Booking::count();
                    $users = \App\Models\User::count();
                @endphp
                <ul class="list-group">
                    <li class="list-group-item">Users: {{ $users }}</li>
                    <li class="list-group-item">Hotels: {{ $hotels }}</li>
                    <li class="list-group-item">Kamars: {{ $kamars }}</li>
                    <li class="list-group-item">Bookings: {{ $bookings }}</li>
                </ul>
            </div>
        </div>

        <div class="mt-4">
            <h4>Available Kamars</h4>
            @php
                $allKamars = \App\Models\Kamar::with('hotel')->get();
            @endphp
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nama Kamar</th>
                            <th>Hotel</th>
                            <th>Harga</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($allKamars as $kamar)
                        <tr>
                            <td>{{ $kamar->id }}</td>
                            <td>{{ $kamar->nama_kamar }}</td>
                            <td>{{ $kamar->hotel->nama_hotel ?? 'N/A' }}</td>
                            <td>Rp {{ number_format($kamar->harga_per_malam, 0, ',', '.') }}</td>
                            <td>
                                <a href="{{ route('rooms.detail', $kamar->id) }}" class="btn btn-sm btn-primary">View Detail</a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        @if(Auth::check())
        <div class="mt-4">
            <h4>My Bookings</h4>
            @php
                $myBookings = \App\Models\Booking::where('user_id', Auth::id())->with(['kamar.hotel'])->get();
            @endphp
            @if($myBookings->count() > 0)
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Hotel</th>
                                <th>Kamar</th>
                                <th>Status</th>
                                <th>Total</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($myBookings as $booking)
                            <tr>
                                <td>{{ $booking->id }}</td>
                                <td>{{ $booking->kamar->hotel->nama_hotel ?? 'N/A' }}</td>
                                <td>{{ $booking->kamar->nama_kamar ?? 'N/A' }}</td>
                                <td><span class="badge bg-primary">{{ $booking->status }}</span></td>
                                <td>Rp {{ number_format($booking->total_harga, 0, ',', '.') }}</td>
                                <td>
                                    <a href="{{ route('payment.show', $booking->id) }}" class="btn btn-sm btn-success">Payment</a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-muted">No bookings found</p>
            @endif
        </div>
        @endif
    </div>
</body>
</html>