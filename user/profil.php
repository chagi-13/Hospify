<div class="profil">
    <h1 class="box" style="color: white; background-color: transparent; margin-bottom: 15px; text-align: center;">Profil Hospify</h1>
    <p class="box" style="color: white; background-color: transparent;  text-align: center;">Best treatment for healthy life</p><br><br><br>
    <div class="box" style="display: flex; flex-direction: justify-between; gap: 50px; background: transparent;">
        <img src="foto/hospital.jpeg" alt="rumah sakit">
        <p style="color: white; background-color: transparent; text-align: justify;" >Rumah Sakit Hospify berdiri dengan satu tujuan utama menghadirkan layanan kesehatan yang modern, humanis, dan mudah diakses oleh seluruh lapisan masyarakat.
            Cikal bakal Hospify berawal pada tahun 2005, ketika kawasan tempat rumah sakit ini berdiri masih kekurangan fasilitas kesehatan yang memadai. Masyarakat harus menempuh perjalanan jauh hanya untuk mendapatkan layanan medis dasar. Melihat kebutuhan tersebut, sekelompok dokter dan pemerhati kesehatan berinisiatif mendirikan sebuah klinik kecil dengan semangat “Peduli, Melayani, dan Menyembuhkan.”
            Klinik tersebut terus berkembang pesat berkat kepercayaan masyarakat. Pada tahun 2012, fasilitas dan tenaga medisnya diperluas hingga resmi beroperasi sebagai Rumah Sakit Hospify. Dengan bangunan modern dan tenaga ahli dari berbagai disiplin ilmu, Hospify mulai dikenal sebagai salah satu rumah sakit dengan pelayanan ramah, sistem rapi, dan teknologi yang selalu mengikuti perkembangan zaman.
            Seiring kemajuan teknologi, Hospify juga menjadi salah satu pelopor digitalisasi layanan kesehatan — mulai dari pendaftaran online, integrasi hasil laboratorium digital, hingga sistem manajemen pasien yang efisien.
            Kini, Rumah Sakit Hospify menjadi pusat layanan kesehatan unggulan yang tidak hanya fokus pada pengobatan, tetapi juga pencegahan dan edukasi kesehatan masyarakat.
            Dengan moto “Best treatment for healthy life” Hospify terus berkomitmen memberikan pelayanan terbaik, profesional, dan berorientasi pada kepuasan pasien.</p>
    </div>
</div>
<div class="container2" style="background-color: white;">
    <div class="grid5" style="background-color: white;">
        <div class="box zoom div5">
            <h4 style="margin-bottom: 10px;">Medical Excellence</h4>
            <h2>A+</h2>
            <p style="font-size: 12px;">Hospital Safety Grade</p>
        </div>
        <div class="box zoom div5">
            <h4 style="margin-bottom: 10px;">Patient Care</h4>
            <h2>4.9</h2>
            <p style="font-size: 12px;">Patient Satisfaction</p>
        </div>
        <div class="box zoom div5">
            <h4 style="margin-bottom: 10px;">Technology</h4>
            <h2>95%</h2>
            <p style="font-size: 12px;">Later Equipment</p>
        </div>
    </div><br><br><br>
    <h1 style="color: #0b62ac; font-size: 25px; background-color: white; text-align: left;">Fasilitas dan Layanan</h1><br>
    <div class="grid5" style="background-color: white;">
        <div class="box zoom div6">
            <img class="foto" src="foto/ugd.jpeg">
            <h4 style="margin-bottom: 10px;">Unit Gawat Darurat</h4>
            <p style="font-size: 12px;">Layanan darurat 24 jam dengan pusat trauma berteknologi tinggi dan tenaga medis ahli yang siap menangani kondisi kritis kapan pun dibutuhkan.</p>
        </div>
        <div class="box zoom div6">
            <img class="foto" src="foto/bedah.jpeg">
            <h4 style="margin-bottom: 10px;">Kamar Bedah Modern</h4>
            <p style="font-size: 12px;">Ruang operasi berstandar internasional yang dilengkapi dengan sistem bedah robotik dan teknologi sterilisasi otomatis untuk menjamin keamanan pasien.</p>
        </div>
        <div class="box zoom div6">
            <img class="foto" src="foto/lab.jpeg">
            <h4 style="margin-bottom: 10px;">Laboratorium Diagnostik</h4>
            <p style="font-size: 12px;">Fasilitas laboratorium modern yang mampu memberikan hasil pemeriksaan cepat dan akurat dengan dukungan alat canggih dan tenaga analis profesional.</p>
        </div>
        <div class="box zoom div6">
            <img class="foto" src="foto/farmasi.jpeg">
            <h4 style="margin-bottom: 10px;">Farmasi</h4>
            <p style="font-size: 12px;">Apotek dengan layanan lengkap dan konseling obat oleh apoteker profesional untuk memastikan penggunaan obat yang tepat dan aman bagi pasien.</p>
        </div>
        <div class="box zoom div6">
            <img class="foto" src="foto/rehabilitas.jpeg">
            <h4 style="margin-bottom: 10px;">Rehabilitas</h4>
            <p style="font-size: 12px;">Layanan terapi fisik dan okupasi komprehensif untuk membantu pasien pulih setelah operasi, cedera, atau gangguan saraf dan otot.</p>
        </div>
        <div class="box zoom div6">
            <img class="foto" src="foto/kamar.jpeg">
            <h4 style="margin-bottom: 10px;">Kamar Pasien</h4>
            <p style="font-size: 12px;">Kamar rawat inap yang dirancang nyaman dengan fasilitas lengkap bagi pasien dan keluarga, termasuk Wi-Fi, TV, dan area keluarga pribadi.</p>
        </div>
    </div>
</div>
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