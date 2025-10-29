<?php
session_start();

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (isset($_SESSION['registered_user'])) {
        $user = $_SESSION['registered_user'];
        if ($username === $user['username'] && $password === $user['password']) {
            $message = "👋 Welcome back, " . htmlspecialchars($user['fullname']) . "!";
        } else {
            $message = "❌ Invalid username or password.";
        }
    } else {
        $message = "⚠️ No registered user found. Please register first.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ECOnnect | Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-green-50 flex items-center justify-center min-h-screen">

    <div class="bg-white shadow-2xl rounded-2xl p-8 w-full max-w-md border border-green-200">
        <h2 class="text-3xl font-bold text-center text-green-700 mb-6">ECOnnect Login</h2>

        <?php if (!empty($message)): ?>
            <p class="text-center text-sm p-2 rounded-md mb-3 
                <?php echo (strpos($message, 'Welcome') !== false) ? 'bg-green-50 text-green-700 border border-green-300' : 'bg-red-50 text-red-600'; ?>">
                <?php echo $message; ?>
            </p>
        <?php endif; ?>

        <form method="POST" class="space-y-4">
            <div>
                <label class="block text-gray-700 text-sm font-medium">Username</label>
                <input type="text" name="username" required class="w-full p-2 border border-green-300 rounded-lg">
            </div>

            <div>
                <label class="block text-gray-700 text-sm font-medium">Password</label>
                <input type="password" name="password" required class="w-full p-2 border border-green-300 rounded-lg">
            </div>

            <button type="submit" class="w-full bg-green-600 text-white p-2 rounded-lg font-semibold hover:bg-green-700 transition duration-200">
                Login
            </button>

            <p class="text-center text-sm text-gray-600 mt-3">
                Don’t have an account? 
                <a href="Register.php" class="text-green-600 font-medium hover:underline">Register here</a>.
            </p>
        </form>
    </div>

</body>
</html>
