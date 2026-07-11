<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Sistem Informasi Asuransi</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans&family=Space+Grotesk&display=swap" rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/animate/animate.min.css" rel="stylesheet">
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="css/style.css" rel="stylesheet">


    <style>
        body {
            background: url('img/hero-bg.jpg') no-repeat center center fixed;
            background-size: cover;
            font-family: 'Poppins', sans-serif;
        }

        .login-container {
            max-width: 950px;
            margin: 70px auto;
            display: flex;
            border-radius: 18px;
            overflow: hidden;
            backdrop-filter: blur(12px);
            box-shadow: 0 12px 35px rgba(0, 0, 0, 0.25);
        }

        /* Kiri putih */
        .left-side {
            flex: 1;
            background: #ffffff;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px;
        }

        .left-side img {
            width: 100%;
            max-width: 350px;
            border-radius: 12px;
        }

        /* Kanan hijau */
        .right-side {
            flex: 1;
            background: linear-gradient(135deg, #a2b6c5ff, #75a2b2ff);
            padding: 50px 40px;
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .right-side h2 {
            text-align: center;
            margin-bottom: 30px;
            font-weight: 700;
            font-size: 28px;
            letter-spacing: 1px;
        }

        .form-control {
            border-radius: 30px;
            padding: 12px 20px;
            border: none;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.12);
        }

        .form-control:focus {
            outline: none;
            box-shadow: 0 0 0 3px rgba(76, 175, 80, 0.5);
        }

        .btn-login {
            border-radius: 30px;
            padding: 14px;
            width: 100%;
            font-weight: bold;
            background: #296b77ff;
            border: none;
            color: white;
            font-size: 16px;
            transition: all 0.3s ease;
        }

        .btn-login:hover {
            background: #4d86b1ff;
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.25);
        }

        label {
            font-weight: 500;
            margin-bottom: 6px;
            color: #f4f5f4ff;
        }
    </style>
</head>

<body>
    <!-- Spinner Start -->
    <?php include "komponen/spinner.php"; ?>
    <!-- Spinner End -->

    <!-- Navbar Start -->
    <?php include "komponen/navbar.php"; ?>
    <!-- Navbar End -->

    <div class="login-container">
        <!-- Left Side (Ilustrasi, putih) -->
        <div class="left-side">
            <img src="img/asuransi3.jpg" alt="Login Illustration">
        </div>

        <!-- Right Side (Form Login, hijau) -->
        <div class="right-side">
            <h2>Login</h2>
            <form action="aksilogin.php" method="POST">
                <div class="mb-3">
                    <label for="id_username" class="form-label">Username</label>
                    <input type="text" name="id_username" class="form-control" id="id_username" placeholder="Enter your username" required>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" id="password" placeholder="Enter your password" required>
                </div>
                <div class="d-grid">
                    <button type="submit" class="btn-login">Submit</button>
                </div>
            </form>
        </div>

    </div>

    <!-- Footer Start -->
    <?php include "komponen/footer.php"; ?>
    <!-- Footer End -->

    <!-- JavaScript Libraries -->
    <?php include "komponen/js.php"; ?>
</body>

</html>
