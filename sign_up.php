<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up | Education Platform</title>

    <link rel="icon" type="image/jpeg" href="../assets/OIP.jpeg">
    <link rel="stylesheet" href="../assets/css/fontawesome.css">
    <link rel="stylesheet" href="../assets/css/poppins.css">
    <link rel="stylesheet" href="../assets/fontawesome/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }
        body {
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #ffffff;
        }
        .form-container {
            background: #ffffff;
            padding: 50px;
            border-radius: 20px;
            text-align: center;
            width: 600px;
            max-width: 90%;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            border: 1px solid rgba(0, 0, 0, 0.1);
            position: relative;
        }
        .input-group {
            position: relative;
            margin: 15px 0;
        }
        .input-group input, .input-group select {
            width: 100%;
            padding: 12px;
            padding-left: 45px;
            border: 1px solid #ced4da;
            border-radius: 8px;
            background: #f8f9fa;
            font-size: 16px;
            color: #333;
            outline: none;
            appearance: none;
        }
        .input-group i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #6c757d;
        }
        .form-container button {
            width: 100%;
            padding: 12px;
            margin-top: 15px;
            border: none;
            border-radius: 8px;
            background: #28a745;
            color: white;
            font-size: 18px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }
        .form-container button:hover {
            background: #218838;
        }
        .form-container p {
            margin-top: 15px;
            color: #333;
        }
        .form-container a {
            color: #007bff;
            text-decoration: none;
            font-weight: bold;
        }
        .form-container a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <form action="signup.code.php" method="post" enctype="multipart/form-data">
            <h2>Sign Up</h2>

            <div class="input-group">
                <i class="fas fa-user"></i>
                <input type="text" name="firstname" placeholder="First Name" required>
            </div>

            <div class="input-group">
                <i class="fas fa-user"></i>
                <input type="text" name="lastname" placeholder="Last Name" required>
            </div>

            <div class="input-group">
                <i class="fas fa-envelope"></i>
                <input type="email" name="email" placeholder="Email" required>
            </div>

            <div class="input-group">
                <i class="fas fa-phone"></i>
                <input type="tel" name="phone" placeholder="Phone Number" required>
            </div>

            <!-- ✅ GENDER DROPDOWN -->
            <div class="input-group">
                <i class="fas fa-venus-mars"></i>
                <select name="gender" required>
                    <option value="" disabled selected>Select Gender</option>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                </select>
            </div>

            <div class="input-group">
                <i class="fas fa-lock"></i>
                <input type="password" name="password" placeholder="Password" required>
            </div>

            <button type="submit" name="submit_btn"><i class="fas fa-user-plus"></i> Sign Up</button>
        </form>

        <p>Already have an account? 
            <a href="../login/login.php"><i class="fas fa-sign-in-alt"></i> Login</a>
        </p>
    </div>
</body>
</html>
