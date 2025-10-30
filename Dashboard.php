<?php
session_start();

// If not logged in, redirect to login
if (!isset($_SESSION['username'])) {
    header("Location: Login.php");
    exit();
}

$full_name = $_SESSION['full_name'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ECOnnect | Dashboard</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-green-50 min-h-screen flex flex-col">

    <!-- Header -->
    <header class="bg-green-600 text-white p-4 shadow-md flex justify-between items-center">
        <h1 class="text-xl font-bold">ECOnnect Dashboard</h1>
        <a href="Login.php" class="bg-white text-green-600 px-4 py-1 rounded hover:bg-gray-100">Logout</a>
    </header>

    <!-- Content -->
    <main class="flex-grow p-8">
        <h2 class="text-2xl font-bold text-green-700 mb-4">Welcome, <?php echo htmlspecialchars($full_name); ?>!</h2>

        <div class="grid grid-cols-3 gap-6">
            <!-- Sample Dashboard Cards -->
            <div class="bg-white p-6 rounded-2xl shadow border border-green-200">
                <h3 class="font-semibold text-lg mb-2">Profile</h3>
                <p>View and edit your profile information.</p>
                <a href="#" class="text-green-600 font-medium hover:underline mt-2 inline-block">Go</a>
            </div>
            <div class="bg-white p-6 rounded-2xl shadow border border-green-200">
                <h3 class="font-semibold text-lg mb-2">Messages</h3>
                <p>Check your messages and notifications.</p>
                <a href="#" class="text-green-600 font-medium hover:underline mt-2 inline-block">Go</a>
            </div>
            <div class="bg-white p-6 rounded-2xl shadow border border-green-200">
                <h3 class="font-semibold text-lg mb-2">Settings</h3>
                <p>Adjust your account settings and preferences.</p>
                <a href="#" class="text-green-600 font-medium hover:underline mt-2 inline-block">Go</a>
            </div>
        </div>
    </main>

</body>
</html>
