<?php
include "koneksi.php";

$ambildata1 = mysqli_query($db_koneksi, "SELECT * FROM spesialis");

$id_spesialis = '';
$id_dokter = '';
$dokter_list = [];
$hari_default = ['Senin' => '-', 'Selasa' => '-', 'Rabu' => '-', 'Kamis' => '-', 'Jumat' => '-', 'Sabtu' => '-', 'Minggu' => '-'];

if (isset($_POST['spesialis']) && $_POST['spesialis'] != '') {
    $id_spesialis = $_POST['spesialis'];
    $dokter_list = mysqli_query($db_koneksi, "SELECT * FROM dokter WHERE id_spesialis = '$id_spesialis'");
}

if (isset($_POST['dokter']) && $_POST['dokter'] != '') {
    $id_dokter = $_POST['dokter'];
}
?>

<div class="layanan">
    <h1 class="box" style="color: black; background-color: transparent; margin-bottom: 15px;">Dokter <b style="color: #0b62ac; background-color: transparent;">Kami</b></h1>
    <p class="box">Solusi layanan kesehatan komprehensif dengan fasilitas berteknologi mutakhir dan tenaga medis ahli yang berdedikasi untuk kesejahteraan Anda.</p>
</div>

<form method="POST">
    <div class="nav-spe">
        <div class="isi">
            <label for="spesialis" style="background-color: transparent; margin-bottom: 10px; font-size: 16px; font-weight: 500;">Pilih Spesialis:</label>
            <select name="spesialis" id="spesialis" class="spesialis" onchange="this.form.submit()" required>
                <option value="">-- Pilih Spesialis --</option>
                <?php while ($row = mysqli_fetch_assoc($ambildata1)) { ?>
                    <option value="<?= $row['id_spesialis'] ?>" <?= ($id_spesialis == $row['id_spesialis']) ? 'selected' : '' ?>>
                        <?= $row['spesialis'] ?>
                    </option>
                <?php } ?>
            </select>
        </div>

        <div class="isi">
            <label for="dokter" style="background-color: transparent; margin-bottom: 10px; font-size: 16px; font-weight: 500;">Pilih Dokter:</label>
            <select id="dokter" name="dokter" class="spesialis" onchange="this.form.submit()">
                <option value="">-- Pilih Dokter --</option>
                <?php if (!empty($dokter_list)) { ?>
                    <?php while ($dok = mysqli_fetch_assoc($dokter_list)) { ?>
                        <option value="<?= $dok['id_dokter'] ?>" <?= ($id_dokter == $dok['id_dokter']) ? 'selected' : '' ?>>
                            <?= $dok['nama_dokter'] ?>
                        </option>
                    <?php } ?>
                <?php } ?>
            </select>
        </div>
    </div>
</form>

<?php
if ($id_spesialis != '') {
    if ($id_dokter != '') {
        $query_dokter = mysqli_query($db_koneksi, "
            SELECT d.id_dokter, d.nama_dokter, s.spesialis
            FROM dokter d
            JOIN spesialis s ON s.id_spesialis = d.id_spesialis
            WHERE d.id_dokter = '$id_dokter'
        ");
    } else {
        $query_dokter = mysqli_query($db_koneksi, "
            SELECT d.id_dokter, d.nama_dokter, s.spesialis
            FROM dokter d
            JOIN spesialis s ON s.id_spesialis = d.id_spesialis
            WHERE d.id_spesialis = '$id_spesialis'
        ");
    }

    while ($dokter = mysqli_fetch_assoc($query_dokter)) {
        $id_dok = $dokter['id_dokter'];

        $jadwal = mysqli_query($db_koneksi, "
            SELECT j.hari, j.jam
            FROM dokter_jadwal dj
            JOIN jadwal j ON dj.id_jadwal = j.id_jadwal
            WHERE dj.id_dokter = '$id_dok'
        ");

        $hari = $hari_default;
        while ($data = mysqli_fetch_assoc($jadwal)) {
            $hari[$data['hari']] = $data['jam'];
        }
?>
        <div class="daftardokter">
            <div style="flex: 1;">
                <img src="foto/account.svg">
            </div>
            <div style="display:flex; flex-direction: column;">
                <h2><?= $dokter['nama_dokter'] ?></h2>
                <h3 style="color: #0b62ac"><?= $dokter['spesialis'] ?></h3>
                <table>
                    <tr>
                        <th>Senin</th>
                        <th>Selasa</th>
                        <th>Rabu</th>
                        <th>Kamis</th>
                        <th>Jumat</th>
                        <th>Sabtu</th>
                        <th>Minggu</th>
                    </tr>
                    <tr>
                        <td><?= $hari['Senin'] ?></td>
                        <td><?= $hari['Selasa'] ?></td>
                        <td><?= $hari['Rabu'] ?></td>
                        <td><?= $hari['Kamis'] ?></td>
                        <td><?= $hari['Jumat'] ?></td>
                        <td><?= $hari['Sabtu'] ?></td>
                        <td><?= $hari['Minggu'] ?></td>
                    </tr>
                </table>
                <a href="indexuser.php?page=pendaftaran" style="background: transparent; width: 140px;">
                    <button class="box btnpendaftaran2">Pendaftaran</button>
                </a>
            </div>
        </div>
<?php
    }
}
?>

<div class="layanan" style="background: linear-gradient(to right, #0b62ac, #0F828C, #87d7dcff);">
    <h1 class="box" style="color: white; background-color: transparent; margin-bottom: 15px;">Ready to Experience Quality Healthcare?</h1>
    <p class="box" style="color: white">Jadwalkan janji temu Anda hari ini dan biarkan tim medis ahli kami merawat serta menjaga kesehatan Anda dengan sepenuh hati.</p><br><br>
    <div style="display: flex; gap:20px; background-color: transparent;">
        <a href="indexuser.php?page=pendaftaran" style="background: transparent;"><button class="box btnpendaftaran">Pendaftaran</button></a>
        <a href="" style="background: transparent;"><button class="box btnkontak">Kontak Kami</button></a>
    </div>
</div>

<script>
const boxes = document.querySelectorAll('.box');
window.addEventListener('scroll', checkBoxes);
function checkBoxes() {
    const triggerBottom = window.innerHeight * 0.8;
    boxes.forEach(box => {
        const boxTop = box.getBoundingClientRect().top;
        if (boxTop < triggerBottom) {
            box.classList.add('show');
        } else {
            box.classList.remove('show');
        }
    });
}
checkBoxes();
</script>
