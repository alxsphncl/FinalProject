<?php
session_start();

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect form data
    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $contact = trim($_POST['contact']);
    $address = trim($_POST['address']);
    $poblacion = $_POST['poblacion'];
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Validation checks
    if (empty($fullname) || empty($email) || empty($contact) || empty($address) || empty($poblacion) || empty($username) || empty($password) || empty($confirm_password)) {
        $error = "Please fill out all required fields.";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match!";
    } else {
        // Simulate successful registration (will use DB later)
        $_SESSION['registered_user'] = [
            'fullname' => $fullname,
            'email' => $email,
            'contact' => $contact,
            'address' => $address,
            'poblacion' => $poblacion,
            'username' => $username,
            'password' => $password
        ];

        $success = "🎉 Registration Successful! You can now log in.";
        
        // Clear POST data so fields reset
        $_POST = [];

        // Refresh the page after 3 seconds
        echo "<meta http-equiv='refresh' content='3'>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ECOnnect | Register</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-green-50 flex items-center justify-center min-h-screen">

    <div class="bg-white shadow-2xl rounded-2xl p-8 w-full max-w-5xl border border-green-200">
        <h2 class="text-3xl font-bold text-center text-green-700 mb-6">ECOnnect Registration</h2>

        <?php if (!empty($error)): ?>
            <p class="text-red-600 bg-red-50 p-2 rounded-md mb-3 text-sm text-center font-medium"><?php echo $error; ?></p>
        <?php elseif (!empty($success)): ?>
            <p class="text-green-700 bg-green-50 p-3 rounded-md mb-3 text-sm text-center font-semibold border border-green-300 animate-bounce">
                <?php echo $success; ?>
            </p>
        <?php endif; ?>

        <form action="" method="POST" class="grid grid-cols-2 gap-6">
            <!-- Full Name -->
            <div>
                <label class="block text-gray-700 text-sm font-medium">Full Name</label>
                <input type="text" name="fullname" required class="w-full p-2 border border-green-300 rounded-lg" value="<?php echo isset($_POST['fullname']) ? htmlspecialchars($_POST['fullname']) : ''; ?>">
            </div>

            <!-- Email -->
            <div>
                <label class="block text-gray-700 text-sm font-medium">Email Address</label>
                <input type="email" name="email" required class="w-full p-2 border border-green-300 rounded-lg" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
            </div>

            <!-- Contact -->
            <div>
                <label class="block text-gray-700 text-sm font-medium">Contact Number</label>
                <input type="text" name="contact" required pattern="[0-9]{11}" placeholder="e.g. 09123456789"
                    class="w-full p-2 border border-green-300 rounded-lg" value="<?php echo isset($_POST['contact']) ? htmlspecialchars($_POST['contact']) : ''; ?>">
            </div>

            <!-- Address -->
            <div>
                <label class="block text-gray-700 text-sm font-medium">House No. / Street</label>
                <input type="text" name="address" required class="w-full p-2 border border-green-300 rounded-lg" value="<?php echo isset($_POST['address']) ? htmlspecialchars($_POST['address']) : ''; ?>">
            </div>

            <!-- Poblacion -->
            <div>
                <label class="block text-gray-700 text-sm font-medium">Select Poblacion</label>
                <select name="poblacion" required class="w-full p-2 border border-green-300 rounded-lg">
                    <option value="">-- Choose Poblacion --</option>
                    <option value="1" <?php if(isset($_POST['poblacion']) && $_POST['poblacion']=="1") echo "selected"; ?>>Poblacion 1</option>
                    <option value="2" <?php if(isset($_POST['poblacion']) && $_POST['poblacion']=="2") echo "selected"; ?>>Poblacion 2</option>
                    <option value="3" <?php if(isset($_POST['poblacion']) && $_POST['poblacion']=="3") echo "selected"; ?>>Poblacion 3</option>
                    <option value="4" <?php if(isset($_POST['poblacion']) && $_POST['poblacion']=="4") echo "selected"; ?>>Poblacion 4</option>
                </select>
            </div>

            <!-- Username -->
            <div>
                <label class="block text-gray-700 text-sm font-medium">Username</label>
                <input type="text" name="username" required class="w-full p-2 border border-green-300 rounded-lg" value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
            </div>

            <!-- Password -->
            <div>
                <label class="block text-gray-700 text-sm font-medium">Password</label>
                <input type="password" id="password" name="password" required class="w-full p-2 border border-green-300 rounded-lg">
            </div>

            <!-- Confirm Password -->
            <div>
                <label class="block text-gray-700 text-sm font-medium">Confirm Password</label>
                <input type="password" id="confirm_password" name="confirm_password" required
                    class="w-full p-2 border border-green-300 rounded-lg" oninput="checkPasswords()">
            </div>

            <!-- OTP (demo only) -->
            <div id="otpField" class="hidden col-span-2">
                <label class="block text-gray-700 text-sm font-medium">Enter OTP</label>
                <input type="text" name="otp" placeholder="Enter OTP (demo only)"
                    class="w-full p-2 border border-green-300 rounded-lg">
                <p class="text-xs text-gray-500 mt-1">*For demonstration only. OTP not functional yet.</p>
            </div>

            <!-- Terms -->
            <div class="col-span-2 flex items-center">
                <input type="checkbox" name="terms" required class="h-4 w-4 text-green-600 border-gray-300 rounded">
                <label class="ml-2 text-sm text-gray-700">I agree to the 
                    <a href="#" class="text-green-600 hover:underline">Terms and Conditions</a>.
                </label>
            </div>

            <!-- Submit Button -->
            <div class="col-span-2">
                <button type="submit"
                    class="w-full bg-green-600 text-white p-2 rounded-lg font-semibold hover:bg-green-700 transition duration-200">
                    Register
                </button>
                <p class="text-center text-sm text-gray-600 mt-3">
                    Already have an account? <a href="Login.php" class="text-green-600 font-medium hover:underline">Login here</a>.
                </p>
            </div>
        </form>
    </div>

    <script>
        function checkPasswords() {
            const pass = document.getElementById('password').value;
            const confirm = document.getElementById('confirm_password').value;
            const otpField = document.getElementById('otpField');

            if (pass && confirm && pass === confirm) {
                otpField.classList.remove('hidden');
                otpField.classList.add('block');
            } else {
                otpField.classList.remove('block');
                otpField.classList.add('hidden');
            }
        }
    </script>

</body>
</html>
