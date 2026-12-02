<?php
    if(isset($_GET["page"])){
        $page = $_GET["page"];
        switch($page){
            case "home":
                include ("halaman/home.php");
                break;

            case "profil":
                include ("halaman/profil.php");
                break;

            case "layanan":
                include ("halaman/layanan.php");
                break;

            case "dokter":
                include ("halaman/dokter.php");
                break;

            case "pendaftaran":
                include ("halaman/pendaftaran.php");
                break;

            case "hasillab":
                include ("halaman/hasillab.php");
                break;

            case "login":
                include ("halaman/login.php");
                break;

            case "signin":
                include ("halaman/signin.php");
                break;
        }
    }
    else{
        include ("halaman/home.php");
    }
?>