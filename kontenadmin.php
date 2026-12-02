<?php
    iF(isset($_GET["page"])){
        $page = $_GET["page"];
        switch($page){
            case "dashboardadmin":
                include ("admin/dashboardadmin.php");
                break;

            case "dokteradmin":
                include ("admin/dokter/dokteradmin.php");
                break;

            case "doktertambah":
                include ("admin/dokter/doktertambah.php");
                break;

            case "dokteredit":
                include ("admin/dokter/dokteredit.php");
                break;

            case "spesialistambah":
                include ("admin/dokter/spesialistambah.php");
                break;

            case "spesialisedit":
                include ("admin/dokter/spesialisedit.php");
                break;

            case "jadwaladmin":
                include ("admin/jadwal/jadwaladmin.php");
                break;

            case "jadwaltambah":
                include ("admin/jadwal/jadwaltambah.php");
                break;

            case "jadwaledit":
                include ("admin/jadwal/jadwaledit.php");
                break;

            case "useradmin":
                include ("admin/user/useradmin.php");
                break;

            case "usertambah":
                include ("admin/user/usertambah.php");
                break;

            case "useredit":
                include ("admin/user/useredit.php");
                break;

            case "pasienadmin":
                include ("admin/pasien/pasienadmin.php");
                break;

            case "pasientambah":
                include ("admin/pasien/pasientambah.php");
                break;

            case "pasienedit":
                include ("admin/pasien/pasienedit.php");
                break;

            case "pendaftaranadmin":
                include ("admin/pendaftaran/pendaftaranadmin.php");
                break;

            case "pendaftarantambah":
                include ("admin/pendaftaran/pendaftarantambah.php");
                break;

            case "pendaftaranedit":
                include ("admin/pendaftaran/pendaftaranedit.php");
                break;

            case "hasillabadmin":
                include ("admin/hasillab/hasillabadmin.php");
                break;

            case "hasillabtambah":
                include ("admin/hasillab/hasillabtambah.php");
                break;

            case "hasillabedit":
                include ("admin/hasillab/hasillabedit.php");
                break;

            case "pemeriksaantambah":
                include ("admin/hasillab/pemeriksaantambah.php");
                break;

            case "pemeriksaanedit":
                include ("admin/hasillab/pemeriksaanedit.php");
                break;
        }
    }
    else{
        include ("halaman/home.php");
    }
?>