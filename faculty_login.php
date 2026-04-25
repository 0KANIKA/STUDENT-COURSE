<!DOCTYPE html>
<html>
<head>
    <title>Faculty Login</title>

    <style>
        body {
            font-family: "Segoe UI", sans-serif;
            background: linear-gradient(135deg, #eef2f7, #dbeafe);
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .login-box {
            width: 360px;
            padding: 30px 30px 30px 45px; /* 👈 shifted content right */
            background: white;
            border-radius: 14px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            text-align: left;
        }

        h2 {
            text-align: center;
            margin-bottom: 5px;
            color: #111827;
        }

        .sub {
            text-align: center;
            font-size: 14px;
            color: #6b7280;
            margin-bottom: 25px;
        }

        input {
            width: 90%;
            padding: 12px;
            margin: 12px 0;
            border-radius: 8px;
            border: 1px solid #d1d5db;
            outline: none;
            transition: 0.3s;
        }

        input:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37,99,235,0.2);
        }

        button {
            width: 90%;
            padding: 12px;
            background: linear-gradient(90deg, #2563eb, #1d4ed8);
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: 0.3s;
            margin-top: 10px;
        }

        button:hover {
            transform: translateY(-2px);
            background: linear-gradient(90deg, #1d4ed8, #1e40af);
        }

        .back {
            display: block;
            margin-top: 18px;
            font-size: 13px;
            color: #6b7280;
            text-decoration: none;
            text-align: center;
        }

        .back:hover {
            color: #2563eb;
        }
    </style>
</head>

<body>

<div class="login-box">
    <h2>Faculty Login</h2>
    <p class="sub">Access your teaching dashboard</p>

    <form action="faculty_login_process.php" method="POST">
        <input type="text" name="fid" placeholder="Faculty ID" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>

    <a href="index.php" class="back">← Back to Home</a>
</div>

</body>
</html>