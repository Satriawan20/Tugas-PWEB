<?php
require 'function.php';

session_start();


if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    //mencocokan data dengan database
    $cekDatabase = mysqli_query($conn, "SELECT * FROM login where username= '$username' and password = '$password'");

    $hitung = mysqli_num_rows($cekDatabase);

    if ($hitung>0){
        $_SESSION['log'] = 'true';
        header('location:admin.php');
    } else {
        header('location:login.php');   
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>Login - SB Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }
        .logo-header {
            position: absolute;
            top: 20px;
            left: 20px;
            display: flex;
            align-items: center;
            z-index: 10;
            margin-left: 5em;
        }
        .logo-header img {
            width: 50px;
            height: 50px;
            margin-right: 10px;
        }
        .logo-header h1 {
            color: white;
            font-size: 1.5rem;
            margin: 0;
            font-weight: 600;
            transition: letter-spacing 0.3s ease;
        }
        .logo-header h1:hover {
            letter-spacing: 0.15em;
            cursor: default; /* Pointer mouse tetap normal saat hover */
        }
        .logo-header h1 .dot {
            color: #ff9800; /* Warna orange untuk titik */
        }
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            overflow: hidden;
            background: rgba(255, 255, 255, 0.95); /* Background putih semi-transparan untuk lebih terlihat */
        }
        .card-header {
            background: rgba(0, 123, 255, 0.1); /* Background biru muda untuk header */
            border-bottom: 1px solid rgba(0, 123, 255, 0.2);
            padding: 1.5rem;
        }
        .card-body {
            padding: 2rem;
        }
        .form-floating > .form-control {
            border-radius: 10px;
            border: 1px solid rgba(0, 0, 0, 0.1);
            background: rgba(255, 255, 255, 0.8);
            color: #333;
        }
        .form-floating > .form-control:focus {
            background: rgba(255, 255, 255, 1);
            border-color: #007bff;
            box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
        }
        .form-floating > label {
            color: #666;
        }
        .btn-primary {
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%);
            border: none;
            border-radius: 10px;
            padding: 0.75rem 1.5rem;
            font-weight: 600;
            transition: transform 0.2s;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            background: linear-gradient(135deg, #ee5a24 0%, #ff6b6b 100%);
        }
        .input-group-text {
            background: rgba(0, 123, 255, 0.1);
            border: 1px solid rgba(0, 123, 255, 0.2);
            color: #007bff;
        }
        .footer {
            position: absolute;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            text-align: center;
            color: rgba(255, 255, 255, 0.7);
            font-size: 0.875rem;
        }
    </style>
</head>
<body>
    <div class="logo-header">
        <img src="https://cdn.discordapp.com/attachments/753604450903654431/1429789075958792353/gunadarma.png?ex=68f76a57&is=68f618d7&hm=e6c362adb414042a37ab4539c7af7d1e6ac182b386be2235321b7bbd6adfdb12&" />
        <h1>BukTam<span class="dot">.</span></h1>
    </div>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-4">
                <div class="card">
                    <div class="card-header text-center">
                        <h3 class="text-dark mb-0">Dashboard Admin</h3> <!-- Ubah ke text-dark untuk kontras dengan background putih -->
                    </div>
                    <div class="card-body">
                        <form method="post" action="">
                            <div class="input-group mb-3">
                                <span class="input-group-text"><i class="fas fa-user"></i></span>
                                <div class="form-floating flex-grow-1">
                                    <input class="form-control" name="username" id="inputUsername" type="text" placeholder="Username" required />
                                    <label for="inputUsername">Username</label>
                                </div>
                            </div>
                            <div class="input-group mb-4">
                                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                <div class="form-floating flex-grow-1">
                                    <input class="form-control" name="password" id="inputPassword" type="password" placeholder="Password" required />
                                    <label for="inputPassword">Password</label>
                                </div>
                            </div>
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary" name="login">Login</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="footer">
        Dibuat oleh Kelompok 5
    </div>
   
</body>
</html>
