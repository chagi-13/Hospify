<div class="loginpage">
    <div class="gambar">
        
    </div>
    <div class="form">
        <div class="form-box">
            <h2>Welcome Back</h2>
            <p>Please sign in to your account</p>

            <form action="halaman/login_aksi.php" method="POST">
                <input type="hidden" name="id" value="<?= $data['id'] ?>">

                <label>Username</label>
                <input type="text" name="username" placeholder="Enter your username" required>

                <label>Password</label>
                <input type="password" name="password" placeholder="Enter your password" required>

                <div class="remember">
                <label><input type="checkbox"> Remember me</label>
                <a href="#">Forgot password?</a>
                </div>

                <button type="submit" name="login" class="signin">Log In</button>

                <p class="signup">Don't have an account? <a href="index2.php?page=signin">Sign up here</a></p>
            </form>
        </div>
    </div>
</div>