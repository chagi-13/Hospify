<div class="layanan" style="background: linear-gradient(to right, #0b62ac, #0F828C, #87d7dcff);">
    <h1 class="box" style="color: white; background-color: transparent; margin-bottom: 15px;">Laboratorium Result</h1>
    <p class="box" style="color: white">dapatkan hasil pemeriksaan laboratorium anda dengan cepat, aman, dan akurat. sistem kami memudahkan pasien untuk melihat hasil tes kapan saja tanpa harus menunggu lama di rumah sakit.</p><br><br>
    <div style="display: flex; gap:20px; background-color: transparent;">
        <a href="index2.php?page=signin" style="background: transparent;"><button class="box btnpendaftaran">Hasil Lab</button></a>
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