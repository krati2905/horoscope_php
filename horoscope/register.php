<?php
require_once 'database/connect.php';
include 'includes/header.php';

if (isset($_SESSION['user_id'])) {
    header("Location: home.php");
    exit();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $birth_date = $_POST['birth_date'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $zodiac_sign = $_POST['zodiac_sign'];

    if ($password !== $confirm_password) {
        $error = "Passwords do not match!";
    } else {
        // Check if email already exists
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);

        if ($stmt->fetch()) {
            $error = "Email already registered!";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (username, email, birth_date, password, zodiac_sign) VALUES (?, ?, ?, ?, ?)");

            try {
                $stmt->execute([$username, $email, $birth_date, $hashed_password, $zodiac_sign]);
                $success = "Registration successful! Please login.";
            } catch (PDOException $e) {
                $error = "Registration failed: " . $e->getMessage();
            }

        }
    }
}
?>

<div class="auth-container">
    <div class="auth-box">
        <h2>Create New Account</h2>
        <?php if ($error): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div class="success"><?php echo $success; ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" required>
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required>
            </div>

            <div class="form-group">
                <label for="birth_date">Birth Date</label>
                <input type="date" id="birth_date" name="birth_date" required>
            </div>


            <div class="form-group">
                <label for="zodiac_sign"></label>
                <!-- <select id="zodiac_sign" name="zodiac_sign" required>
                    <option value="">Select your sign</option>
                    <option value="Aries">♈ Aries (Mar 21 - Apr 19)</option>
                    <option value="Taurus">♉ Taurus (Apr 20 - May 20)</option>
                    <option value="Gemini">♊ Gemini (May 21 - Jun 20)</option>
                    <option value="Cancer">♋ Cancer (Jun 21 - Jul 22)</option>
                    <option value="Leo">♌ Leo (Jul 23 - Aug 22)</option>
                    <option value="Virgo">♍ Virgo (Aug 23 - Sep 22)</option>
                    <option value="Libra">♎ Libra (Sep 23 - Oct 22)</option>
                    <option value="Scorpio">♏ Scorpio (Oct 23 - Nov 21)</option>
                    <option value="Sagittarius">♐ Sagittarius (Nov 22 - Dec 21)</option>
                    <option value="Capricorn">♑ Capricorn (Dec 22 - Jan 19)</option>
                    <option value="Aquarius">♒ Aquarius (Jan 20 - Feb 18)</option>
                    <option value="Pisces">♓ Pisces (Feb 19 - Mar 20)</option>
                </select> -->
                <input type="hidden" name="zodiac_sign" id="zodiac_sign">
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required minlength="6">
            </div>

            <div class="form-group">
                <label for="confirm_password">Confirm Password</label>
                <input type="password" id="confirm_password" name="confirm_password" required minlength="6">
            </div>

            <button type="submit" class="btn">Register</button>

            <script>
                document.getElementById("birth_date").addEventListener("change", function () {
                    const date = new Date(this.value);
                    const month = date.getMonth() + 1;
                    const day = date.getDate();
                    let sign = "";

                    if ((month == 3 && day >= 21) || (month == 4 && day <= 19)) sign = "Aries";
                    else if ((month == 4 && day >= 20) || (month == 5 && day <= 20)) sign = "Taurus";
                    else if ((month == 5 && day >= 21) || (month == 6 && day <= 20)) sign = "Gemini";
                    else if ((month == 6 && day >= 21) || (month == 7 && day <= 22)) sign = "Cancer";
                    else if ((month == 7 && day >= 23) || (month == 8 && day <= 22)) sign = "Leo";
                    else if ((month == 8 && day >= 23) || (month == 9 && day <= 22)) sign = "Virgo";
                    else if ((month == 9 && day >= 23) || (month == 10 && day <= 22)) sign = "Libra";
                    else if ((month == 10 && day >= 23) || (month == 11 && day <= 21)) sign = "Scorpio";
                    else if ((month == 11 && day >= 22) || (month == 12 && day <= 21)) sign = "Sagittarius";
                    else if ((month == 12 && day >= 22) || (month == 1 && day <= 19)) sign = "Capricorn";
                    else if ((month == 1 && day >= 20) || (month == 2 && day <= 18)) sign = "Aquarius";
                    else if ((month == 2 && day >= 19) || (month == 3 && day <= 20)) sign = "Pisces";

                    document.getElementById("zodiac_sign").value = sign;
                });
            </script>

            <script>
                document.querySelector("form").addEventListener("submit", function (e) {
                    const zodiac = document.getElementById("zodiac_sign").value;
                    if (!zodiac) {
                        e.preventDefault();
                        alert("⚠️ Please select your birth date again so we can detect your zodiac sign.");
                    }
                });
            </script>


        </form>

        <p class="toggle-link">Already have an account? <a href="index.php">Login here</a></p>
    </div>
</div>

<?php include 'includes/footer.php'; ?>