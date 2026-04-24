<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Personal Finance Management - Home</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <style>
        body, html {
            height: 100%;
            margin: 0;
            font-family: 'Poppins', sans-serif;
            overflow: hidden;
        }
        .bg-image {
            background: url('uploads/pic6.jpg');
            background-size: cover;
            height: 100%;
            position: relative;
        }
        .overlay {
            position: absolute;
            height: 100%;
            width: 100%;
            background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6));
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .card-glass {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            padding: 50px;
            text-align: center;
            backdrop-filter: blur(10px);
            animation: fadeIn 2s ease-in-out;
        }
        .card-glass h1 {
            color: #fff;
            font-size: 3rem;
            margin-bottom: 20px;
        }
        .card-glass p {
            color: #ddd;
            font-size: 1.2rem;
            margin-bottom: 30px;
        }
        .btn-login {
            background-color: #28a745;
            color: white;
            padding: 12px 25px;
            font-size: 1.2rem;
            border-radius: 30px;
            border: none;
            transition: all 0.3s ease;
            text-decoration: none;
        }
        .btn-login i {
            margin-right: 10px;
        }
        .btn-login:hover {
            background-color: #218838;
            transform: scale(1.05);
        }

        @keyframes fadeIn {
            from {opacity: 0; transform: translateY(-20px);}
            to {opacity: 1; transform: translateY(0);}
        }
    </style>

</head>
<body>

<div class="bg-image">
    <div class="overlay">
        <div class="card-glass">
            <h1>Welcome to Personal Finance Management</h1>
            <p>Take control of your financial life with smart tracking and insights!</p>
            <a href="login.php" class="btn btn-login">
                <i class="fas fa-sign-in-alt"></i> Login
            </a>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
