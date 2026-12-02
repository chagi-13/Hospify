<div class="nav">
    <img src="foto/logo.svg" style="width: auto; height: 50px; margin-right:60px;">
    <ul>
        <li><a href="index.php?page=home" class="<?= (isset($_GET['page']) && $_GET['page'] == 'home') ? 'act' : '' ?>">Home</a></li>
        <li><a href="index.php?page=profil" class="<?= (isset($_GET['page']) && $_GET['page'] == 'profil') ? 'act' : '' ?>">Profil</a></li>
        <li><a href="index.php?page=layanan" class="<?= (isset($_GET['page']) && $_GET['page'] == 'layanan') ? 'act' : '' ?>">Layanan</a></li>
        <li><a href="index.php?page=dokter" class="<?= (isset($_GET['page']) && $_GET['page'] == 'dokter') ? 'act' : '' ?>">Dokter</a></li>
        <li><a href="index.php?page=pendaftaran" class="<?= (isset($_GET['page']) && $_GET['page'] == 'pendaftaran') ? 'act' : '' ?>">Pendaftaran</a></li>
        <li><a href="index.php?page=hasillab" class="<?= (isset($_GET['page']) && $_GET['page'] == 'hasillab') ? 'act' : '' ?>">Hasil Lab</a></li>
    </ul>

    <div style="align-items: center; display: flex; background-color: white;">
        <a href="index2.php?page=login" class="login"><button>Log In</button></a>
        <a href="index2.php?page=signin" class="signin"><button>Sign Up</button></a>
    </div>
</div>