<?php
session_start();

// Require Composer autoload for Vonage
require_once 'vendor/autoload.php';
use Vonage\Client;
use Vonage\Client\Credentials\Basic;
use Vonage\SMS\Message\SMS;

// Database connection
$servername = "localhost";
$dbusername = "root";
$dbpassword = "";
$dbname = "econnect";

$conn = new mysqli($servername, $dbusername, $dbpassword, $dbname);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$error = "";
$success = "";

// Vonage credentials
$vonage_api_key = '7980a169';
$vonage_api_secret = 'ISnASXhxL4ktm50v';
$vonage_from = 'EConnect'; // Must be your virtual number from Vonage

$vonage = new Client(new Basic($vonage_api_key, $vonage_api_secret));

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Step 1: Register button clicked
    if (isset($_POST['register'])) {
        $full_name = trim($_POST['fullname']);
        $email = trim($_POST['email']);
        $contact_number = trim($_POST['contact']);
        $municipality = $_POST['municipality'];
        $barangay = $_POST['barangay'];
        $username = trim($_POST['username']);
        $password = $_POST['password'];
        $confirm_password = $_POST['confirm_password'];

        // Validation
        if (empty($full_name) || empty($email) || empty($contact_number) || empty($municipality) || empty($barangay) || empty($username) || empty($password) || empty($confirm_password)) {
            $error = "Please fill out all required fields.";
        } elseif ($password !== $confirm_password) {
            $error = "Passwords do not match!";
        } else {
            $check = $conn->prepare("SELECT id FROM users WHERE username=? OR email=?");
            $check->bind_param("ss", $username, $email);
            $check->execute();
            $check->store_result();

            if ($check->num_rows > 0) {
                $error = "Username or Email already exists!";
            } else {
                // Generate OTP
                $otp = rand(1000, 9999);
                $_SESSION['otp'] = $otp;

                // Store user data temporarily in session
                $_SESSION['user_data'] = [
                    'full_name' => $full_name,
                    'email' => $email,
                    'contact_number' => $contact_number,
                    'municipality' => $municipality,
                    'barangay' => $barangay,
                    'username' => $username,
                    'password' => password_hash($password, PASSWORD_DEFAULT)
                ];

                try {
                    // Format phone number in E.164 (+63...)
                    $to_number = '+63' . ltrim($contact_number, '0');

                    // Send OTP SMS via Vonage
                    $message = new SMS($to_number, $vonage_from, "Your ECOnnect OTP is: $otp");
                    $response = $vonage->sms()->send($message);

                    $_SESSION['otp_sent'] = true;

                } catch (\Vonage\Client\Exception\Request $e) {
                    $error = "Vonage request error: " . $e->getMessage();
                } catch (\Exception $e) {
                    $error = "Failed to send OTP: " . $e->getMessage();
                }
            }
            $check->close();
        }
    }

    // Step 2: Verify OTP button clicked
    if (isset($_POST['verify_otp'])) {
        $entered_otp = trim($_POST['otp']);
        if (isset($_SESSION['otp']) && $entered_otp == $_SESSION['otp']) {
            $data = $_SESSION['user_data'];
            $stmt = $conn->prepare("INSERT INTO users (full_name, email, contact_number, municipality, barangay, username, password) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("sssssss", $data['full_name'], $data['email'], $data['contact_number'], $data['municipality'], $data['barangay'], $data['username'], $data['password']);
            $stmt->execute();
            $stmt->close();

            unset($_SESSION['otp'], $_SESSION['user_data'], $_SESSION['otp_sent']);
            $success = "Registration successful! You can now log in.";
        } else {
            $error = "Invalid OTP. Please try again.";
            unset($_SESSION['otp_sent']); // close the OTP modal
        }
    }
}

$conn->close();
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
    <?php endif; ?>
    <?php if (!empty($success)): ?>
        <p class="text-green-700 bg-green-50 p-3 rounded-md mb-3 text-center font-semibold border border-green-300"><?php echo $success; ?></p>
    <?php endif; ?>

    <!-- Registration form -->
    <form action="" method="POST" class="grid grid-cols-2 gap-6">
        <div>
            <label class="block text-gray-700 text-sm font-medium">Full Name</label>
            <input type="text" name="fullname" required class="w-full p-2 border border-green-300 rounded-lg" value="<?php echo isset($_POST['fullname']) ? htmlspecialchars($_POST['fullname']) : ''; ?>">
        </div>
        <div>
            <label class="block text-gray-700 text-sm font-medium">Email Address</label>
            <input type="email" name="email" required class="w-full p-2 border border-green-300 rounded-lg" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
        </div>
        <div>
            <label class="block text-gray-700 text-sm font-medium">Contact Number</label>
            <input type="text" name="contact" required pattern="[0-9]{11}" placeholder="09123456789" class="w-full p-2 border border-green-300 rounded-lg" value="<?php echo isset($_POST['contact']) ? htmlspecialchars($_POST['contact']) : ''; ?>">
        </div>
        <div>
            <label class="block text-gray-700 text-sm font-medium">Municipality / City</label>
            <select name="municipality" id="municipality" required class="w-full p-2 border border-green-300 rounded-lg">
                <option value="">-- Select Municipality --</option>
                <option value="Agoncillo">Agoncillo</option>
                <option value="Alitagtag">Alitagtag</option>
                <option value="Balayan">Balayan</option>
                <option value="Balete">Balete</option>
                <option value="Bauan">Bauan</option>
            </select>
        </div>
        <div>
            <label class="block text-gray-700 text-sm font-medium">Barangay</label>
            <select name="barangay" id="barangay" required class="w-full p-2 border border-green-300 rounded-lg">
                <option value="">-- Select Barangay --</option>
            </select>
        </div>
        <div>
            <label class="block text-gray-700 text-sm font-medium">Username</label>
            <input type="text" name="username" required class="w-full p-2 border border-green-300 rounded-lg" value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
        </div>
        <div>
            <label class="block text-gray-700 text-sm font-medium">Password</label>
            <input type="password" name="password" required class="w-full p-2 border border-green-300 rounded-lg">
        </div>
        <div>
            <label class="block text-gray-700 text-sm font-medium">Confirm Password</label>
            <input type="password" name="confirm_password" required class="w-full p-2 border border-green-300 rounded-lg">
        </div>
        <div class="col-span-2 flex items-center">
            <input type="checkbox" name="terms" required class="h-4 w-4 text-green-600 border-gray-300 rounded">
            <label class="ml-2 text-sm text-gray-700">I agree to the 
                <a href="#" class="text-green-600 hover:underline">Terms and Conditions</a>.
            </label>
        </div>
        <div class="col-span-2">
            <button type="submit" name="register" class="w-full bg-green-600 text-white p-2 rounded-lg font-semibold hover:bg-green-700 transition duration-200">
                Register
            </button>
            <p class="text-center text-sm text-gray-600 mt-3">
                Already have an account? <a href="Login.php" class="text-green-600 font-medium hover:underline">Login here</a>.
            </p>
        </div>
    </form>
</div>

<!-- OTP Modal -->
<?php if(isset($_SESSION['otp_sent'])): ?>
<div id="otpModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-2xl p-8 w-full max-w-md border border-green-200">
        <h2 class="text-2xl font-bold text-green-700 mb-4 text-center">OTP Verification</h2>
        <p class="text-gray-700 mb-4 text-center">We sent an OTP to your contact number. Please verify it.</p>
        <form action="" method="POST" class="space-y-4">
            <input type="text" name="otp" placeholder="Enter OTP" required class="w-full p-2 border border-green-300 rounded-lg text-center">
            <button type="submit" name="verify_otp" class="w-full bg-green-600 text-white p-2 rounded-lg font-semibold hover:bg-green-700 transition duration-200">
                Verify OTP
            </button>
        </form>
    </div>
</div>
<script>document.getElementById('otpModal').style.display = 'flex';</script>
<?php endif; ?>

<script>
// Barangay cascading
const municipalitySelect = document.getElementById("municipality");
const barangaySelect = document.getElementById("barangay");
const barangays = {
    "Agoncillo": ["Barangay A1","Barangay A2","Barangay A3"],
    "Alitagtag": ["Barangay B1","Barangay B2","Barangay B3"],
    "Balayan": ["Barangay C1","Barangay C2","Barangay C3"],
    "Balete": ["Barangay D1","Barangay D2","Barangay D3"],
    "Bauan": ["Barangay E1","Barangay E2","Barangay E3"]
};
municipalitySelect.addEventListener("change", function() {
    barangaySelect.innerHTML = '<option value="">-- Select Barangay --</option>';
    if(barangays[this.value]) {
        barangays[this.value].forEach(b => {
            let opt = document.createElement("option");
            opt.value = b; opt.textContent = b;
            barangaySelect.appendChild(opt);
        });
    }
});
</script>

</body>
</html>
