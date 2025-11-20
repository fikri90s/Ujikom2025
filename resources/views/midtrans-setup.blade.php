<!DOCTYPE html>
<html>
<head>
    <title>Setup Midtrans</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h4>Setup Midtrans Payment Gateway</h4>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-warning">
                            <strong>Midtrans belum dikonfigurasi!</strong> Ikuti langkah berikut:
                        </div>
                        
                        <ol>
                            <li><strong>Daftar ke Midtrans Sandbox</strong><br>
                                Buka: <a href="https://dashboard.sandbox.midtrans.com/register" target="_blank">https://dashboard.sandbox.midtrans.com/register</a>
                            </li>
                            <li><strong>Login dan ambil API Keys</strong><br>
                                Setelah login, pergi ke: Settings > Access Keys
                            </li>
                            <li><strong>Copy Server Key dan Client Key</strong></li>
                            <li><strong>Update file .env</strong><br>
                                Ganti baris berikut di file .env:
                                <pre class="bg-light p-3 mt-2">
MIDTRANS_SERVER_KEY=SB-Mid-server-YOUR_REAL_SERVER_KEY_HERE
MIDTRANS_CLIENT_KEY=SB-Mid-client-YOUR_REAL_CLIENT_KEY_HERE</pre>
                            </li>
                            <li><strong>Restart server</strong><br>
                                Jalankan: <code>php artisan config:clear</code>
                            </li>
                        </ol>
                        
                        <div class="mt-4">
                            <a href="{{ url('/') }}" class="btn btn-secondary">Kembali ke Beranda</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>