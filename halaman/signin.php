<div class="loginpage">
    <div class="gambar">
        
    </div>
    <div class="form">
        <div class="form-box">
            <h2>Create Account</h2>
            <p>Join thousands of patients and healthcare providers</p>

            <form action="halaman/signup_aksi.php" method="POST" onsubmit="return validatePassword()">
                <label>Username</label>
                <input type="text" name="username" placeholder="Enter your username" required>

                <label>Email Address</label>
                <input type="email" name="email" placeholder="Enter your email" required>

                <label>Password</label>
                <input type="password" id="password" name="password" placeholder="Enter your password" required>

                <label>Confirm Password</label>
                <input type="password" id="confirm_password" placeholder="Confirm your password" required>

                <button type="submit" name="signup" class="signin" style="margin-top: 20px;">Sign Up</button>

            </form>
        </div>
    </div>
</div>

<script>
    function validatePassword() {
    const password = document.getElementById('password').value;
    const confirmPassword = document.getElementById('confirm_password').value;

    if (password.length < 5) {
        alert("Password harus minimal 5 karakter!");
        return false;
    }

    if (password !== confirmPassword) {
        alert("Password dan Confirm Password tidak cocok!");
        return false;
    }
    return true;
    }
</script>