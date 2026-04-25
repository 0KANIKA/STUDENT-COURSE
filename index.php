<!DOCTYPE html>
<html>
<head>
    <title>Login Portal</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #f5f7fa, #e4e8f0);
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            color: #333;
        }

        .center-box {
            width: 360px;
            padding: 35px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.08);
            text-align: center;
        }

        h2 {
            margin-bottom: 8px;
            color: #222;
        }

        .subtitle {
            font-size: 14px;
            color: #777;
            margin-bottom: 25px;
        }

        .main-btn {
            display: block;
            margin: 15px 0;
            padding: 12px;
            background: #2c3e50;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-size: 15px;
            transition: 0.3s;
        }

        .main-btn:hover {
            background: #1f2d3a;
            transform: translateY(-2px);
        }

        .footer {
            margin-top: 20px;
            font-size: 12px;
            color: #aaa;
        }
    </style>

</head>
<body>

<div class="center-box">
    <h2>Course Portal</h2>
    <p class="subtitle">Choose how you want to continue</p>

    <a href="student_login.php" class="main-btn">Student Login</a>
    <a href="faculty_login.php" class="main-btn">Faculty Login</a>
    <a href="admin/admin_login.php" class="main-btn">Admin Login</a>

    <div class="footer">
        Student Course Registration System
    </div>
</div>

</body>
</html>