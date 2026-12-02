<?php
    if(isset($_GET["page"])){
        $page = $_GET["page"];
        switch($page){
            case "home":
                include ("user/home.php");
                break;

            case "profil":
                include ("user/profil.php");
                break;

            case "layanan":
                include ("user/layanan.php");
                break;

            case "dokter":
                include ("user/dokter.php");
                break;

            case "pendaftaran":
                include ("user/pendaftaran.php");
                break;

            case "hasillab":
                include ("user/hasillab.php");
                break;

            case "akun":
                include ("user/data_diri.php");
                break;

            case "editprofil":
                include ("user/edit_profil.php");
                break;
        }
    }
    else{
        include ("halaman/home.php");
    }
?>