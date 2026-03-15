<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: "Segoe UI", sans-serif;
            background: #f1f2f6;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        /* IMAGE CARD */
        .card {
            width: 900px;
            height: 520px;
            background: url("https://img.freepik.com/premium-photo/top-view-assortment-coffee-beans_23-2148336768.jpg") center/cover no-repeat;
            border-radius: 14px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.25);
            position: relative;
            overflow: hidden;
        }

        /* DARK OVERLAY */
        .card::before {
            content: "";
            position: absolute;
            inset: 0;
            background: rgba(0, 0, 0, 0.35);
        }

        /* FORM */
        .form-box {
            position: relative;
            width: 420px;
            height: 100%;
            padding: 45px;
            background: rgba(0, 0, 0, 0.092);
            backdrop-filter: blur(6px);
            color: #fff;

        }

        /* TITLE */
        .form-box h2 {
            margin-bottom: 25px;
            font-size: 26px;
            margin-left: 130px;
        }

        /* INPUT */
        .input-group {
            margin-bottom: 18px;
            position: relative;
        }

        .input-group i {
            position: absolute;
            top: 50%;
            left: 14px;
            transform: translateY(-50%);
            color: #ddd;
        }

        .input-group input {
            width: 100%;
            padding: 13px 14px 13px 42px;
            border-radius: 6px;
            border: 1px solid rgba(255, 255, 255, 0.4);
            background: transparent;
            color: #fff;
            font-size: 14px;
        }

        .input-group input::placeholder {
            color: #eee;
        }

        .input-group input:focus {
            outline: none;
            border-color: #fff;
        }

        /* BUTTON */
        button {
            width: 100%;
            padding: 13px;
            background: #4070f4;
            border: none;
            border-radius: 6px;
            color: #fff;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover {
            background: #2f5bd3;
        }

        /* LINK BELOW BUTTON */
        .login-link {
            margin-top: 15px;
            /* space below button */
            text-align: center;
            color: #fff;
            /* make text white */
            font-size: 14px;
        }

        .login-link a {
            color: #fff;
            /* make link white */
            font-weight: 600;
            text-decoration: underline;
            margin-left: 5px;
        }



        /* RESPONSIVE */
        @media (max-width: 900px) {
            .card {
                width: 100%;
                height: auto;
            }

            .form-box {
                width: 100%;
            }
        }
    </style>
</head>

<body>

    <div class="card">

        <div class="form-box">
            <h2>Login</h2>

            @if(session('success'))
                <p style="color:#2ecc71;">{{ session('success') }}</p>
            @endif

            <form action="{{ route('login') }}" method="POST">
                @csrf

                <div class="input-group">
                    <i class="fa fa-envelope"></i>
                    <input type="email" name="email" placeholder="Email Address" required>
                </div>
                <div class="input-group">
                    <i class="fa fa-lock"></i>
                    <input type="password" name="password" placeholder="Password" required>
                </div>

                <button type="submit">Login</button>
            </form>

            <div class="login-link">
                Don’t have an account ?
                <a href="{{ route('register.form') }}">Register</a>
            </div>

        </div>

    </div>

</body>

</html>
