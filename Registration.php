<?php
session_start();

// Database connection
$servername = "localhost";
$dbusername = "root";
$dbpassword = "";
$dbname = "econnect";

$conn = new mysqli($servername, $dbusername, $dbpassword, $dbname);
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$error = "";
$success = "";

// Insert after OTP verification
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['finalRegister'])) {
    $full_name = $_POST['fullname'];
    $email = $_POST['email'];
    $contact_number = $_POST['contact'];
    $municipality = $_POST['municipality'];
    $barangay = $_POST['barangay'];
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $otp = $_POST['otp'];

    // Dummy OTP verification
    if ($otp === '1234') {
        $stmt = $conn->prepare("INSERT INTO users (full_name,email,contact_number,municipality,barangay,username,password,otp) VALUES (?,?,?,?,?,?,?,?)");
        $stmt->bind_param("ssssssss", $full_name, $email, $contact_number, $municipality, $barangay, $username, $password, $otp);
        if ($stmt->execute()) $success = "Registration successful! You can now log in.";
        else $error = "Database error: " . $stmt->error;
        $stmt->close();
    } else {
        $error = "Invalid OTP. Please try again.";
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
<body class="bg-green-50 flex items-center justify-center min-h-screen relative">

<div class="bg-white shadow-2xl rounded-2xl p-8 w-full max-w-5xl border border-green-200">
    <h2 class="text-3xl font-bold text-center text-green-700 mb-6">ECOnnect Registration</h2>

    <?php if($error): ?>
        <p class="text-red-600 bg-red-50 p-2 rounded-md mb-3 text-sm text-center font-medium"><?= $error ?></p>
    <?php elseif($success): ?>
        <p class="text-green-700 bg-green-50 p-3 rounded-md mb-3 text-sm text-center font-semibold border border-green-300"><?= $success ?></p>
    <?php endif; ?>

    <form id="registrationForm" class="grid grid-cols-2 gap-6">
        <div>
            <label class="block text-gray-700 text-sm font-medium">Full Name</label>
            <input type="text" name="fullname" required class="w-full p-2 border border-green-300 rounded-lg">
        </div>
        <div>
            <label class="block text-gray-700 text-sm font-medium">Email</label>
            <input type="email" name="email" required class="w-full p-2 border border-green-300 rounded-lg">
        </div>
        <div>
            <label class="block text-gray-700 text-sm font-medium">Contact Number</label>
            <input type="text" name="contact" required pattern="[0-9]{11}" placeholder="09123456789" class="w-full p-2 border border-green-300 rounded-lg">
        </div>
        <div>
            <label class="block text-gray-700 text-sm font-medium">Municipality / City</label>
            <select name="municipality" id="municipality" required class="w-full p-2 border border-green-300 rounded-lg">
                <option value="">-- Select Municipality --</option>
                <option value="Agoncillo">Agoncillo</option>
                <option value="Alitagtag">Alitagtag</option>
                <option value="Balayan">Balayan</option>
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
            <input type="text" name="username" required class="w-full p-2 border border-green-300 rounded-lg">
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
            <button type="button" id="registerBtn" class="w-full bg-green-600 text-white p-2 rounded-lg font-semibold hover:bg-green-700 transition duration-200">Register</button>
        </div>
    </form>
</div>

<!-- OTP Modal -->
<div id="otpModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-2xl p-6 w-full max-w-md border border-green-200 shadow-xl">
        <h3 class="text-xl font-semibold text-green-700 mb-4">OTP Verification</h3>
        <p class="text-gray-600 mb-4">We sent an OTP to your Contact Number. Please enter it below:</p>
        <form method="POST" class="space-y-4" id="otpForm">
            <input type="hidden" name="fullname" value="">
            <input type="hidden" name="email" value="">
            <input type="hidden" name="contact" value="">
            <input type="hidden" name="municipality" value="">
            <input type="hidden" name="barangay" value="">
            <input type="hidden" name="username" value="">
            <input type="hidden" name="password" value="">
            <input type="text" name="otp" placeholder="Enter OTP" required class="w-full p-2 border border-green-300 rounded-lg">
            <button type="submit" name="finalRegister" class="w-full bg-green-600 text-white p-2 rounded-lg font-semibold hover:bg-green-700 transition duration-200">Verify OTP</button>
        </form>
    </div>
</div>

<script>
// Barangay cascading dropdown
const municipalitySelect = document.getElementById("municipality");
const barangaySelect = document.getElementById("barangay");
const barangays = {
    "Agoncillo": ["Barangay A1","Barangay A2","Barangay A3"],
    "Alitagtag": ["Barangay B1","Barangay B2","Barangay B3"],
    "Balayan": ["Barangay C1","Barangay C2","Barangay C3"]
};
municipalitySelect.addEventListener("change", function() {
    const selected = this.value;
    barangaySelect.innerHTML = '<option value="">-- Select Barangay --</option>';
    if(barangays[selected]){
        barangays[selected].forEach(b => {
            const option = document.createElement("option");
            option.value = b;
            option.textContent = b;
            barangaySelect.appendChild(option);
        });
    }
});

// OTP Modal after Register click
const registerBtn = document.getElementById("registerBtn");
const otpModal = document.getElementById("otpModal");
const registrationForm = document.getElementById("registrationForm");
const otpForm = document.getElementById("otpForm");

registerBtn.addEventListener("click", function() {
    if (registrationForm.checkValidity()) {
        // Copy form data to OTP form hidden inputs
        otpForm.fullname.value = registrationForm.fullname.value;
        otpForm.email.value = registrationForm.email.value;
        otpForm.contact.value = registrationForm.contact.value;
        otpForm.municipality.value = registrationForm.municipality.value;
        otpForm.barangay.value = registrationForm.barangay.value;
        otpForm.username.value = registrationForm.username.value;
        otpForm.password.value = registrationForm.password.value;

        otpModal.classList.remove("hidden");
    } else registrationForm.reportValidity();
});
</script>

</body>
</html>
