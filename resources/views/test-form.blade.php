<!DOCTYPE html>
<html>
<head>
    <title>Test Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2>Test Form Submission</h2>
        
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
        
        @if($errors->any())
            <div class="alert alert-danger">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('rooms.booking') }}" method="POST">
            @csrf
            <input type="hidden" name="kamar_id" value="1">
            <input type="hidden" name="hotel_id" value="1">
            
            <div class="mb-3">
                <label>Check-in</label>
                <input type="date" name="check_in" class="form-control" value="{{ date('Y-m-d') }}" required>
            </div>
            
            <div class="mb-3">
                <label>Check-out</label>
                <input type="date" name="check_out" class="form-control" value="{{ date('Y-m-d', strtotime('+1 day')) }}" required>
            </div>
            
            <div class="mb-3">
                <label>Guests</label>
                <select name="guests" class="form-control" required>
                    <option value="2">2</option>
                </select>
            </div>
            
            <div class="mb-3">
                <label>Rooms</label>
                <select name="rooms" class="form-control" required>
                    <option value="1">1</option>
                </select>
            </div>
            
            <div class="mb-3">
                <label>Nama Pemesan</label>
                <input type="text" name="nama_pemesan" class="form-control" value="Test User" required>
            </div>
            
            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" value="test@example.com" required>
            </div>
            
            <div class="mb-3">
                <label>No. Telepon</label>
                <input type="text" name="no_telepon" class="form-control" value="08123456789" required>
            </div>
            
            <button type="submit" class="btn btn-primary">Submit Test</button>
        </form>
    </div>
</body>
</html>