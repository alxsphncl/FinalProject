<?php
include 'db_connect.php';
session_start();

$error = "";
$welcome = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if (empty($username) || empty($password)) {
        $error = "Please fill in both fields.";
    } else {
        $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();

            if (password_verify($password, $user['password'])) {
                $_SESSION['username'] = $user['username'];
                // UPDATED: use 'full_name' column from DB
                $welcome = "Welcome, " . htmlspecialchars($user['full_name']) . "! 🎉";
            } else {
                $error = "Invalid password.";
            }
        } else {
            $error = "Username not found.";
        }

        $stmt->close();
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

        <?php if ($error): ?>
            <p class="text-red-600 bg-red-50 p-2 rounded-md mb-3 text-sm text-center font-medium"><?php echo $error; ?></p>
        <?php elseif ($welcome): ?>
            <p class="text-green-700 bg-green-50 p-3 rounded-md mb-3 text-center font-semibold border border-green-300">
                <?php echo $welcome; ?>
            </p>
        <?php endif; ?>

        <form action="" method="POST" class="space-y-4">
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
                Don’t have an account? <a href="Registration.php" class="text-green-600 font-medium hover:underline">Register here</a>.
            </p>
        </form>
    </div>

</body>
</html>
