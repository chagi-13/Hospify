<?php
    include "koneksi.php";

    $id = $_GET["id"];
    $result = mysqli_query($db_koneksi, "SELECT * FROM akun WHERE id='$id'");
    $data = mysqli_fetch_array($result);
?>
<div class="form_tambah">
    <header>
        <h1 style="background: transparent">Edit User</h1>
    </header>
    <form style="padding: 0 30px" action="admin/user/usereditaksi.php" method="POST">
        <input type="hidden" name="id" value="<?= $data['id'] ?>">

        <label>Username</label>
        <input type="text" name="username" value="<?= $data['username'] ?>" required>

        <label>Email Address</label>
        <input type="email" name="email" value="<?= $data['email'] ?>" required>

        <label>Password</label>
        <input type="text" id="password" name="password" value="<?= $data['password'] ?>" required>

        <label>Role</label>
        <select name="role" class="spesialis" value="<?= $data['role'] ?>">
            <option></option>
            <option>admin</option>
            <option>user</option>
        </select><br>

        <button type="submit" name="edit" class="signin" style="margin-top: 20px;" onclick="return confirm('Yakin?')">Edit User</button><br>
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