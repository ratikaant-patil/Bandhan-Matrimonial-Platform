
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Bandhan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
          rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            background: linear-gradient(135deg, #fff1f2, #fff8f0);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .login-container {
            width: 100%;
            max-width: 950px;
            background: #fff;
            display: flex;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 40px rgba(100, 50, 60, 0.12);
        }

        .login-left {
            width: 50%;
            background: linear-gradient(
                rgba(90, 30, 50, 0.35),
                rgba(90, 30, 50, 0.55)
            ),
            url('https://images.unsplash.com/photo-1519741497674-611481863552')
            center/cover;
            min-height: 570px;
            display: flex;
            align-items: flex-end;
            padding: 40px;
            color: white;
        }

        .login-left h2 {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 12px;
        }

        .login-left p {
            font-size: 14px;
            line-height: 1.8;
        }

        .login-right {
            width: 50%;
            padding: 55px 45px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .brand {
            color: #b34e69;
            font-size: 27px;
            font-weight: 700;
            margin-bottom: 35px;
        }

        .brand span {
            color: #d6a44d;
        }

        .login-right h3 {
            font-weight: 700;
            color: #333;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #888;
            font-size: 13px;
            margin-bottom: 30px;
        }

        .form-label {
            font-size: 13px;
            font-weight: 500;
            color: #444;
        }

        .form-control {
            height: 48px;
            border-radius: 9px;
            border: 1px solid #e5e5e5;
            font-size: 13px;
            padding: 12px 15px;
        }

        .form-control:focus {
            border-color: #bd6178;
            box-shadow: 0 0 0 3px rgba(189, 97, 120, 0.1);
        }

        .login-btn {
            width: 100%;
            height: 48px;
            background: #b34e69;
            color: white;
            border: none;
            border-radius: 9px;
            font-weight: 600;
            margin-top: 15px;
            transition: 0.3s;
        }

        .login-btn:hover {
            background: #963c55;
            color: white;
        }

        .signup-text {
            text-align: center;
            font-size: 13px;
            color: #777;
            margin-top: 25px;
        }

        .signup-text a {
            color: #b34e69;
            font-weight: 600;
            text-decoration: none;
        }

        .signup-text a:hover {
            text-decoration: underline;
        }

        .forgot {
            text-align: right;
            margin-top: 8px;
        }

        .forgot a {
            font-size: 12px;
            color: #b34e69;
            text-decoration: none;
        }

        @media (max-width: 768px) {
            .login-container {
                max-width: 450px;
            }

            .login-left {
                display: none;
            }

            .login-right {
                width: 100%;
                padding: 40px 25px;
            }

            .brand {
                margin-bottom: 25px;
            }
        }

        @media (max-width: 380px) {
            .login-right {
                padding: 30px 18px;
            }
        }
    </style>
</head>

<body>

<div class="login-container">

    <!-- Left Image Section -->
    <div class="login-left">
        <div>
            <h2>Two Hearts,<br>One Beautiful Journey.</h2>
            <p>
                Discover meaningful connections and find
                someone special to share your life with.
            </p>
        </div>
    </div>

    <!-- Right Login Section -->
    <div class="login-right">

        <div class="brand">
            Marriage<span>.</span>Bureau
        </div>

        <h3>Welcome Back!</h3>
        <p class="subtitle">
            Login to continue your journey towards happiness.
        </p>


        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success">
                <?= esc(session()->getFlashdata('success')) ?>
            </div>
        <?php endif; ?>
                
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger">
                <?= esc(session()->getFlashdata('error')) ?>
            </div>
        <?php endif; ?>

        <form action="<?= base_url('/login') ?>" method="post">

            <?= csrf_field() ?>

            <div class="mb-3">
                <label class="form-label">Mobile Number</label>
                <input type="text"
                       name="mobile"
                       class="form-control"
                       placeholder="Enter your mobile"
                       required>
            </div>

            <div class="mb-2">
                <label class="form-label">Password</label>
                <input type="password"
                       name="password"
                       class="form-control"
                       placeholder="Enter your password"
                       required>
            </div>

            <div class="forgot">
                <a href="<?= base_url('forgot-password') ?>">
                    Forgot Password?
                </a>
            </div>

            <button type="submit" class="login-btn">
                Login
            </button>

        </form>

        <div class="signup-text">
            Don't have an account?
            <a href="<?= base_url('register') ?>">Sign Up</a>
        </div>

    </div>

</div>

</body>
</html>
