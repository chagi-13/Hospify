<div class="navbar">
    <img src="foto/logo.svg" alt="logo">
    <ul>
        <li><a href="indexadmin.php?page=dashboardadmin" class="<?= (isset($_GET['page']) && $_GET['page'] == 'dashboardadmin') ? 'active' : '' ?>">Dashboard</a></li>
        <li><a href="indexadmin.php?page=dokteradmin" class="<?= (isset($_GET['page']) && in_array($_GET['page'], ['dokteradmin', 'doktertambah', 'dokteredit', 'spesialistambah', 'spesialisedit'])) ? 'active' : '' ?>">Spesialis & Dokter</a></li>
        <li><a href="indexadmin.php?page=jadwaladmin" class="<?= (isset($_GET['page']) && in_array($_GET['page'], ['jadwaladmin', 'jadwaltambah', 'jadwaledit'])) ? 'active' : '' ?>">Jadwal Dokter</a>
        <li><a href="indexadmin.php?page=useradmin" class="<?= (isset($_GET['page']) && in_array($_GET['page'], ['useradmin', 'usertambah', 'useredit'])) ? 'active' : '' ?>">User</a></li>
        <li><a href="indexadmin.php?page=pasienadmin" class="<?= (isset($_GET['page']) && in_array($_GET['page'], ['pasienadmin', 'pasientambah', 'pasienedit'])) ? 'active' : '' ?>">Data Pasien</a></li>
        <li><a href="indexadmin.php?page=pendaftaranadmin" class="<?= (isset($_GET['page']) && in_array($_GET['page'], ['pendaftaranadmin', 'pendaftarantambah', 'pendaftaranedit'])) ? 'active' : '' ?>">Pendaftaran</a></li>
        <li><a href="indexadmin.php?page=hasillabadmin" class="<?= (isset($_GET['page']) && in_array($_GET['page'], ['hasillabadmin', 'hasillabtambah', 'hasillabedit', 'pemeriksaantambah', 'pemeriksaanedit'])) ? 'active' : '' ?>">Hasil Lab</a></li>
        <li><a href="halaman/logout.php">Log Out</a></li>
    </ul>
</div>
