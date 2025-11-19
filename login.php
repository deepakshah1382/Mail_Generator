<?php
session_start();
require 'db.php';

$message = "";

if (isset($_GET['registered'])) {
    $message = "Registration successful. Please login.";
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email=? LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();

    $res = $stmt->get_result();

    if ($res->num_rows == 1) {
        $row = $res->fetch_assoc();

        if (password_verify($password, $row['password'])) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['user_name'] = $row['name'];

            header("Location: index.php");
            exit();
        } else {
            $message = "Invalid password!";
        }
    } else {
        $message = "Email not found!";
    }
}
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Login — Mail Generator</title>

    <style>
        :root {
            --bg: #0f1724;
            --card: #0b1220;
            --accent: #2563eb;
            --muted: #9aa4b2;
            --glass: rgba(255, 255, 255, 0.03)
        }

        * {
            box-sizing: border-box;
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', Arial
        }

        body {
            margin: 0;
            background: linear-gradient(180deg, #071029 0%, #041021 100%);
            color: #b4bac4ff;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 32px
        }

        .card {
            width: 100%;
            max-width: 420px;
            background: var(--card);
            padding: 28px;
            border-radius: 14px;
            box-shadow: 0 6px 25px rgba(3, 5, 30, 0.6);
            border: 1px solid rgba(255, 255, 255, 0.05)
        }

        h2 {
            margin-top: 0;
            text-align: center;
            color: #eaf3ff;
            font-size: 22px;
            margin-bottom: 18px;
        }

        label {
            font-size: 14px;
            color: var(--muted);
            margin-bottom: 6px;
            display: block;
        }

        .input {
            width: 100%;
            padding: 10px 12px;
            border-radius: 8px;
            border: 1px solid rgba(255, 255, 255, 0.06);
            background: var(--glass);
            color: inherit;
            font-size: 15px;
            margin-bottom: 14px;
        }

        .btn {
            width: 100%;
            background: var(--accent);
            color: white;
            padding: 10px 14px;
            border-radius: 10px;
            border: none;
            cursor: pointer;
            font-weight: 600;
            font-size: 15px;
            margin-top: 6px;
        }

        .btn.secondary {
            background: transparent;
            border: 1px solid rgba(255, 255, 255, 0.08);
            margin-top: 10px;
        }

        .message {
            color: #ff6b6b;
            text-align: center;
            margin-bottom: 12px;
            font-size: 14px;
        }

        p {
            text-align: center;
            margin-top: 16px;
            color: var(--muted);
            font-size: 14px;
        }

        a {
            color: var(--accent);
            text-decoration: none;
        }
    </style>
</head>

<body>

    <div class="card">
        <h2>Login</h2>

        <?php if ($message !== ""): ?>
            <div class="message"><?php echo $message; ?></div>
        <?php endif; ?>

        <form method="POST">
            <label>Email</label>
            <input type="email" class="input" name="email" required>

            <label>Password</label>
            <input type="password" class="input" name="password" required>

            <button type="submit" class="btn">Login</button>
        </form>

        <p>No account? <a href="register.php">Register</a></p>
    </div>

</body>

</html>