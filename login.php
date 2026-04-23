<?php
session_start();
include('config.php');

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $conn->real_escape_string($_POST['email']);
    $password = $_POST['password'];

    // Check if user exists
    $stmt = $conn->prepare("SELECT user_id, first_name, last_name, password_hash, user_type FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($user = $result->fetch_assoc()) {
        // Verify password against hash
        if (password_verify($password, $user['password_hash'])) {
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['user_type'] = $user['user_type'];
            $_SESSION['full_name'] = $user['first_name'] . " " . $user['last_name'];

            header("Location: dashboard.php");
            exit();
        } else {
            $error = "Invalid password.";
        }
    } else {
        $error = "No account found with that email.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>B-Box | Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 flex items-center justify-center min-h-screen p-6">
    <div class="bg-white p-10 rounded-3xl shadow-xl w-full max-w-md border border-gray-100">
        <h2 class="text-3xl font-black text-[#4884f0] text-center uppercase mb-8">Login</h2>
        
        <?php if(!empty($error)) echo "<div class='bg-red-50 text-red-600 p-4 rounded-xl mb-6 text-sm text-center'>$error</div>"; ?>

        <form method="POST" class="space-y-4">
            <input type="email" name="email" placeholder="Email" required class="w-full p-3 bg-gray-50 border rounded-xl outline-none focus:ring-2 focus:ring-[#4884f0]">
            <input type="password" name="password" placeholder="Password" required class="w-full p-3 bg-gray-50 border rounded-xl outline-none focus:ring-2 focus:ring-[#4884f0]">
            <button type="submit" class="w-full bg-[#4884f0] text-white py-4 rounded-xl font-bold hover:opacity-90 shadow-lg">Login</button>
        </form>
        <p class="mt-8 text-center text-gray-600">New here? <a href="register.php" class="text-[#4884f0] font-bold">Register</a></p>
    </div>
</body>
</html>