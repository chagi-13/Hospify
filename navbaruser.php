<div class="nav">
    <img src="foto/logo.svg" style="width: auto; height: 50px; margin-right:60px;">
    <ul>
        <li><a href="indexuser.php?page=home" class="<?= (isset($_GET['page']) && $_GET['page'] == 'home') ? 'act' : '' ?>">Home</a></li>
        <li><a href="indexuser.php?page=profil" class="<?= (isset($_GET['page']) && $_GET['page'] == 'profil') ? 'act' : '' ?>">Profil</a></li>
        <li><a href="indexuser.php?page=layanan" class="<?= (isset($_GET['page']) && $_GET['page'] == 'layanan') ? 'act' : '' ?>">Layanan</a></li>
        <li><a href="indexuser.php?page=dokter" class="<?= (isset($_GET['page']) && $_GET['page'] == 'dokter') ? 'act' : '' ?>">Dokter</a></li>
        <li><a href="indexuser.php?page=pendaftaran" class="<?= (isset($_GET['page']) && $_GET['page'] == 'pendaftaran') ? 'act' : '' ?>">Pendaftaran</a></li>
        <li><a href="indexuser.php?page=hasillab" class="<?= (isset($_GET['page']) && $_GET['page'] == 'hasillab') ? 'act' : '' ?>">Hasil Lab</a></li>
        <li><a href="indexuser.php?page=akun" class="<?= (isset($_GET['page']) && $_GET['page'] == 'akun') ? 'act' : '' ?>">Akun</a></li>
    </ul>

    <div style="align-items: center; display: flex; background-color: white;">
        <a href="halaman/logout.php" class="signin"><button>Log Out</button></a>
    </div>
</div>