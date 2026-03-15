<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
*{
    box-sizing:border-box;
}
body{
    margin:0;
    font-family:"Segoe UI", sans-serif;
    background:#f1f2f6;
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
}

/* IMAGE CARD */
.card{
    width:900px;
    height:520px;
    background:url("https://img.freepik.com/premium-photo/top-view-assortment-coffee-beans_23-2148336768.jpg")
    center/cover no-repeat;
    border-radius:14px;
    box-shadow:0 15px 40px rgba(0,0,0,0.25);
    position:relative;
    overflow:hidden;
}

/* DARK OVERLAY */
.card::before{
    content:"";
    position:absolute;
    inset:0;
    background:rgba(0,0,0,0.35);
}

/* FORM */
.form-box{
    position:relative;
    width:420px;
    height:100%;
    padding:45px;
    background:rgba(0, 0, 0, 0.092);
    backdrop-filter:blur(6px);
    color:#fff;

}

/* TITLE */
.form-box h2{
    margin-bottom:25px;
    font-size:26px;
    margin-left: 65px;
}

/* INPUT */
.input-group{
    margin-bottom:18px;
    position:relative;
}

.input-group i{
    position:absolute;
    top:50%;
    left:14px;
    transform:translateY(-50%);
    color:#ddd;
}

.input-group input{
    width:100%;
    padding:13px 14px 13px 42px;
    border-radius:6px;
    border:1px solid rgba(255,255,255,0.4);
    background:transparent;
    color:#fff;
    font-size:14px;
}

.input-group input::placeholder{
    color:#eee;
}

.input-group input:focus{
    outline:none;
    border-color:#fff;
}

/* BUTTON */
button{
    width:100%;
    padding:13px;
    background:#4070f4;
    border:none;
    border-radius:6px;
    color:#fff;
    font-size:16px;
    cursor:pointer;
}

button:hover{
    background:#2f5bd3;
}

/* LINK */
.login-link{
    margin-top:18px;
    font-size:14px;
    margin-left: 65px;
}

.login-link a{
    color:#fff;
    font-weight:600;
    text-decoration:underline;

}

/* RESPONSIVE */
@media (max-width: 900px){
    .card{
        width:100%;
        height:auto;
    }
    .form-box{
        width:100%;
    }
}
</style>
</head>

<body>

<div class="card">

    <!-- FORM ON SMALL IMAGE -->
    <div class="form-box">
        <h2>Create Account</h2>

        <form action="{{ route('register') }}" method="POST">
            @csrf

            <div class="input-group">
                <i class="fa fa-user"></i>
                <input type="text" name="name" placeholder="Full Name" required>
            </div>

            <div class="input-group">
                <i class="fa fa-envelope"></i>
                <input type="email" name="email" placeholder="Email Address" required>
            </div>

            <div class="input-group">
                <i class="fa fa-lock"></i>
                <input type="password" name="password" placeholder="Password" required>
            </div>

            <div class="input-group">
                <i class="fa fa-lock"></i>
                <input type="password" name="password_confirmation" placeholder="Confirm Password" required>
            </div>

            <button type="submit">Register</button>
        </form>

        <div class="login-link">
            Already have an account ?
            <a href="{{ route('login') }}">Login</a>
        </div>
    </div>

</div>

</body>
</html>
