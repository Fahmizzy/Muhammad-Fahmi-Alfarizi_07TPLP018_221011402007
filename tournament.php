<?php $pageTitle = 'Tournament'; include 'include/header.php'; ?>

    <section class="container">
        <form class="form" action="tambah.php" method="post" aria-labelledby="form-title">
            <h5 id="form-title">Formulir Pendaftaran Tournament</h5>
            <div class="form-row">
                <label for="nama">Nama</label>
                <input type="text" name="nama" id="nama" required placeholder="Masukkan nama Anda">
            </div>
            <div class="form-row">
                <label for="nim">NIM</label>
                <input type="text" name="nim" id="nim" required placeholder="Masukkan NIM Anda">
            </div>
            <div class="form-row">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" required placeholder="Masukkan email Anda">
            </div>
            <div class="form-row">
                <label for="jurusan">Jurusan</label>
                <input type="text" name="jurusan" id="jurusan" required placeholder="Masukkan jurusan Anda">
            </div>
            <div class="form-row">
                <label for="turnamen">Turnamen</label>
                <input type="text" name="turnamen" id="turnamen" required placeholder="Masukkan nama turnamen">
            </div>
            <div class="form-row center">
                <button type="submit" name="daftar" id="daftar" aria-label="Daftar ke turnamen">Daftar</button>
            </div>
        </form>
    </section>

<?php include 'include/footer.php'; ?>