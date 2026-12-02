<div class="form_tambah">
    <header>
        <h1 style="background: transparent">Tambah Pasien</h1>
    </header>
    <form style="padding: 0 30px 30px" action="admin/pasien/pasientambahaksi.php" method="POST">

        <div class="form-group">
            <label>Nama Lengkap</label>
            <input type="text" name="nama" required>
        </div>

        <div class="form-group">
            <label>NIK</label>
            <input type="text" name="nik" required>
        </div>

        <div class="form-group">
            <label>Tempat Lahir</label>
            <input type="text" name="tempat_lahir" required>
        </div>

        <div class="form-group">
            <label>Tanggal Lahir</label>
            <input type="date" name="tgl_lahir" required>
        </div>

        <div class="form-group">
            <label>Jenis Kelamin</label>
            <select name="jenis_kelamin" class="spesialis" required>
                <option value="">Pilih</option>
                <option value="Laki-laki">Laki-laki</option>
                <option value="Perempuan">Perempuan</option>
            </select>
        </div>

        <div class="form-group">
            <label>Golongan Darah</label>
            <select name="gol_darah" class="spesialis" required>
                <option value="">Pilih</option>
                <option value="A">A</option>
                <option value="B">B</option>
                <option value="AB">AB</option>
                <option value="0">O</option>
            </select>
        </div>

        <div class="form-group full">
            <label>Alamat</label>
            <textarea name="alamat" required></textarea>
        </div>

        <div class="form-group">
            <label>No. Telepon</label>
            <input type="text" name="no_telp" required>
        </div>

        <div class="form-group full">
            <label>Riwayat Penyakit</label>
            <textarea name="riwayat_penyakit"></textarea>
        </div><br>

        <button type="submit" name="simpan" class="btn-submit">Tambah</button>
    </form>
</div>

<style>
    .form-group label {
        font-weight: bold;
        display: block;
        margin-bottom: 6px;
    }

    .form-group input,
    .form-group textarea,
    .form-group select {
        width: 100%;
        padding: 10px;
        border: 1px solid #c1c1c1;
        border-radius: 6px;
        font-size: 15px;
    }

    .form-group textarea {
        resize: vertical;
        min-height: 80px;
    }

    .btn-submit {
        width: 100%;
        background: #0b62ac;
        color: white;
        padding: 12px;
        font-size: 17px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
    }

    .btn-submit:hover {
        background: #094a82;
    }
</style>