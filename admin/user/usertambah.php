<div class="form_tambah">
    <header>
        <h1 style="background: transparent">Tambah User</h1>
    </header>
    <form style="padding: 0 30px" action="admin/user/usertambahaksi.php" method="POST">
        <label>Username</label>
        <input type="text" name="username" placeholder="Enter your username" required>

        <label>Email Address</label>
        <input type="email" name="email" placeholder="Enter your email" required>

        <label>Password</label>
        <input type="password" id="password" name="password" placeholder="Enter your password" required>

        <label>Role</label>
        <select name="role" class="spesialis">
            <option></option>
            <option>admin</option>
            <option>user</option>
        </select><br>

        <button type="submit" name="tambah" class="signin" style="margin-top: 20px;" onclick="return confirm('Yakin?')">Tambah User</button>
    </form>
</div>

<style>
    button[type="submit"] {
        width: 100%;
        padding: 12px;
        border: none;
        border-radius: 8px;
        background-color: #0b62ac;
        color: #fff;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: .3s ease;
        margin-bottom: 30px;
    }

    button[type="submit"]:hover {
        background-color: #084c82;
    }

    button[type="submit"]:active {
        transform: scale(0.98);
    }
</style>
