<div class="dashboard">
    <header>
        <h1 style="background: transparent">Hasil Lab</h1>
    </header>
    <section class="table-section">
        <table id="tabel-laporan">
            <thead>
                <tr>
                    <th style="width: 50px">No</th>
                    <th>Nama Pasien</th>
                    <th>Dokter Pengirim</th>
                    <th>Tanggal Pemeriksaan</th>
                    <th>Print</th>
                    <th style="width: 140px">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    include("koneksi.php");
                    $nomor = 1;

                    $query = mysqli_query($db_koneksi, "
                        SELECT 
                            d.id_laporan,
                            p.nama AS nama_pasien,
                            jp.nama_pemeriksaan,
                            dk.nama_dokter,
                            l.tanggal_periksa
                        FROM detail_laporan_lab d
                        JOIN laporan_lab l ON d.id_laporan = l.id_laporan
                        JOIN pasien p ON l.id_pasien = p.id_pasien
                        JOIN dokter dk ON l.id_dokter = dk.id_dokter
                        JOIN jenis_pemeriksaan_lab jp ON d.id_pemeriksaan = jp.id_pemeriksaan
                        GROUP BY l.id_laporan
                        ORDER BY l.tanggal_periksa DESC
                    ");

                    while($row = mysqli_fetch_array($query)) {
                ?>
                <tr>
                    <td><?= $nomor++ ?></td>
                    <td><?= $row['nama_pasien'] ?></td>
                    <td><?= $row['nama_dokter'] ?></td>
                    <td><?= $row['tanggal_periksa'] ?></td>
                    <td><a href="cetak.php?id=<?= $row['id_laporan'] ?>" target="_blank"><button class="btn-detail" onclick="showDetail(<?= $tampildata['id_pasien'] ?>)">Print Laporan</button></a></td>
                    <td>
                        <a href="indexadmin.php?page=hasillabedit&id=<?= $row['id_laporan'] ?>"><button class="btn-edit">Edit</button></a>
                        <a href="admin/hasillab/hasillabdelete.php?id=<?= $row['id_laporan'] ?>" onclick="return confirm('Yakin?')"><button class="btn-delete">Hapus</button></a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </section>
    <section class="table-section">
        <table id="tabel-pemeriksaan">
            <thead>
            <tr>
                <th style="width: 50px">No</th>
                <th>Nama Pemeriksaan</th>
                <th>Satuan</th>
                <th>Nilai Rujukan</th>
                <th style="width: 140px">Aksi</th>
            </tr>
            </thead>
            <tbody>
            <?php
                include("koneksi.php");

                $ambildata = mysqli_query($db_koneksi,"SELECT * FROM jenis_pemeriksaan_lab");
                $nomor = 1;
                while($tampildata = mysqli_fetch_array($ambildata))
                {
            ?>
                <tr>
                    <td><?= $nomor++ ?></td>
                    <td><?= $tampildata["nama_pemeriksaan"] ?></td>
                    <td><?= $tampildata["satuan"] ?></td>
                    <td><?= $tampildata["nilai_rujukan"] ?></td>
                    <td>
                        <a href="indexadmin.php?page=pemeriksaanedit&id=<?= $tampildata['id_pemeriksaan'] ?>"><button class="btn-edit">Edit</button></a>
                        <a href="admin/hasillab/pemeriksaandelete.php?id=<?= $tampildata['id_pemeriksaan'] ?>" onclick="return confirm('Yakin?')"><button class="btn-delete">Hapus</button></a>
                    </td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
    </section>
</div>

<script>
    $(document).ready(function() {
        $('#tabel-pemeriksaan, #tabel-laporan').DataTable({
            pageLength: 5,
            lengthChange: false
        });

        $("#tabel-pemeriksaan_filter").prepend('<a href="indexadmin.php?page=pemeriksaantambah"><button class="btn-add">+ Tambah Pemeriksaan</button></a>');

        $("#tabel-laporan_filter").prepend('<a href="indexadmin.php?page=hasillabtambah"><button class="btn-add">+ Tambah Pemeriksaan</button></a>');
    });

</script>