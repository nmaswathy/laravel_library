
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LMS PRO | Sign In</title>

    <!-- Google Font Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8fafc;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .login-container {
            width: 100%;
            max-width: 420px;
        }

        .clean-login-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 20px;
            padding: 50px 40px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
            text-align: center;
        }

        .logo-box {
            width: 70px;
            height: 70px;
            background: #10B981;
            color: white;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            margin: 0 auto 25px;
        }

        .form-label {
            display: block;
            text-align: left;
            margin-bottom: 8px;
            font-size: 0.8rem;
            font-weight: 600;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.025em;
        }

        .form-control-custom {
            width: 100%;
            background: #f1f5f9;
            border: 1px solid transparent;
            border-radius: 12px;
            padding: 12px 15px;
            color: #1e293b;
            transition: all 0.2s;
            margin-bottom: 20px;
        }

        .form-control-custom:focus {
            background: white;
            border-color: #10B981;
            box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.1);
            outline: none;
        }

        .btn-login {
            width: 100%;
            padding: 14px;
            background: #10B981;
            border: none;
            border-radius: 12px;
            color: #ffffff;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s;
            margin-top: 10px;
        }

        .btn-login:hover {
            background-color: #059669;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.2);
        }

        .error-msg {
            background: #fef2f2;
            color: #991b1b;
            padding: 12px;
            border-radius: 10px;
            font-size: 0.85rem;
            margin-bottom: 25px;
            border: 1px solid #fecaca;
        }
    </style>
</head>

<body>

    <div class="login-container">
        <div class="clean-login-card">
            <div class="logo-box">
                <i class="fa fa-book"></i>
            </div>
            <h2 class="fw-bold mb-1" style="color: #1e293b;">Book Management System</h2>
            

            <?php if ($error): ?>
                <div class="error-msg">
                    <i class="fa fa-exclamation-circle me-2"></i><?= htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <form method="post">
                <div class="text-start">
                    <label class="form-label">Email Address</label>
                    <input type="email" name="email" class="form-control-custom" placeholder="name@company.com"
                        required>
                </div>

                <div class="text-start">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control-custom" placeholder="••••••••" required>
                </div>

                <button type="submit" class="btn-login">
                    Sign In
                </button>
            </form>

            <div class="mt-5 small text-muted opacity-50">
                &copy; <?= date('Y') ?>
            </div>
        </div>
    </div>

</body>

</html>