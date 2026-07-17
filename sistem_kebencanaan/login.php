<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
    body {
        min-height: 100vh;
        margin: 0;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: linear-gradient(135deg, #0f766e 0%, #2563eb 45%, #7c3aed 100%);
        color: #222;
    }

    .login-wrapper {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 2rem 1rem;
    }

    .login-card {
        width: 100%;
        max-width: 420px;
        background: rgba(255,255,255,0.98);
        border-radius: 1.4rem;
        border: none;
        box-shadow: 0 20px 45px rgba(15, 23, 42, 0.18);
        overflow: hidden;
    }

    .card-header {
        background: linear-gradient(135deg, #0f766e, #2563eb) !important;
        padding: 1.4rem 1.5rem;
    }

    .card-header h3 {
        margin: 0;
        font-size: 1.75rem;
        letter-spacing: 0.4px;
    }

    .card-body {
        padding: 2rem 1.8rem;
    }

    .form-label {
        font-weight: 600;
        color: #334155;
    }

    .form-control {
        border-radius: 1rem;
        padding: 0.95rem 1rem;
        border: 1px solid #cbd5e1;
    }

    .form-control:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 0.15rem rgba(37,99,235,0.15);
    }

    .btn-primary {
        width: 100%;
        padding: 0.95rem 1rem;
        background: linear-gradient(135deg, #0f766e, #2563eb);
        border: none;
        border-radius: 1rem;
        font-size: 1rem;
        font-weight: 700;
        box-shadow: 0 12px 24px rgba(37, 99, 235, 0.24);
    }

    .btn-primary:hover {
        background: linear-gradient(135deg, #115e59, #1d4ed8);
        transform: translateY(-1px);
    }

    .footer-text {
        margin-top: 1rem;
        color: #64748b;
        font-size: 0.95rem;
        text-align: center;
    }
</style>

</head>

<body>

<div class="login-wrapper">
    <div class="card login-card">
        <div class="card-header text-white text-center">
            <h3>Login Sistem</h3>
        </div>
        <div class="card-body">
            <?php if(isset($_GET['pesan']) && $_GET['pesan'] == "aksesditolak"){ ?>
                <div class="alert alert-danger">Akses Ditolak! Anda tidak memiliki hak akses ke halaman tersebut.</div>
            <?php } ?>

            <form action="proses/login.php" method="POST">
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary">Login</button>
            </form>
            <p class="footer-text">Masuk untuk lanjut ke dashboard sesuai peran Anda.</p>
        </div>
    </div>
</div>

</body>
</html>