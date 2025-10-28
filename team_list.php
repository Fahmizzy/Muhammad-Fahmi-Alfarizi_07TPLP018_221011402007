<?php
 require 'include/functions.php';
 $pageTitle = 'Team List';
 $mhs = query("SELECT * FROM mahasiswa");
 include 'include/header.php';
?>

    <section class="container">
        <div class="card">
            <h5 class="mt-2">List Player</h5>
            <div class="table-wrap mt-3">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>NIM</th>
                            <th>Jurusan</th>
                            <th>Turnamen</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $i = 1; ?>
                        <?php foreach ($mhs as $row): ?>
                            <tr>
                                <td><?= $i; ?></td>
                                <td><?= htmlspecialchars($row['nama']); ?></td>
                                <td><?= htmlspecialchars($row['nim']); ?></td>
                                <td><?= htmlspecialchars($row['jurusan']); ?></td>
                                <td><?= htmlspecialchars($row['turnamen']); ?></td>
                            </tr>
                            <?php $i++; ?>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

<?php include 'include/footer.php'; ?>
