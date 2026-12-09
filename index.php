<?php
    require_once __DIR__ . '/koneksi.php';
    
    $sql = 'SELECT id, nim, nama, prodi FROM mahasiswa ORDER BY nim'; 

    try {
        $hasil = mysqli_query($koneksi, $sql); 
    } catch (mysqli_sql_exception $e) {
        error_log($e->getMessage()); 
        http_response_code(500);
        exit('Data belum dapat dibaca. Periksa tabel dan query.'); 
    }

    
    $judul = 'Daftar Mahasiswa'; 
    include __DIR__ . '/header.php'; 
    include __DIR__ . '/menu.php'; 
    ?>

    <main>
    <p>Jumlah mahasiswa: <?= mysqli_num_rows($hasil) ?></p>
    <table border="1" cellpadding="6">
        <tr><th>NIM</th><th>Nama</th><th>Program Studi</th></tr>
            <?php if (mysqli_num_rows($hasil) === 0) { ?>
            <tr><td colspan="3">Belum ada data mahasiswa.</td></tr>
            <?php } ?>
                <?php while ($mhs = mysqli_fetch_assoc($hasil)) { ?>
                <tr>
                    <td><?= htmlspecialchars($mhs['nim'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($mhs['nama'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($mhs['prodi'], ENT_QUOTES, 'UTF-8') ?></td>
                </tr>
            <?php } ?>
    </table>
    </main>
    
    <?php
    mysqli_free_result($hasil); 
    mysqli_close($koneksi);
    include __DIR__ . '/footer.php';