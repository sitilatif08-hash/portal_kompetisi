
<?php

// Mengambil data pengumuman dari database
$pdo = $db->getConnection();

$data = $pdo->query(
    "SELECT * FROM pengumuman ORDER BY waktu DESC"
)->fetchAll(PDO::FETCH_ASSOC);

?>

<div class="card">

    <div class="card-header">

        <h3 class="card-title fw-bold">
            Daftar Informasi Lomba
        </h3>

        <div class="card-tools">
            <a href="./?page=form_pengumuman"
               class="btn btn-primary btn-sm">

                <i class="bi bi-plus-circle"></i>
                Tambah Informasi Lomba

            </a>
        </div>

    </div>

    <div class="card-body table-responsive">

        <table class="table table-bordered table-striped">

            <thead>
                <tr>
                    <th>id</th>
                    <th>judul</th>
                    <th>isipengumuman</th>
                    <th>waktu</th>
                    <th>gambar</th>
                </tr>
            </thead>

            <tbody>

                <?php if (!empty($data)): ?>

                    <?php foreach ($data as $i => $p): ?>

                        <tr>

                            <td><?= $i + 1 ?></td>
                            <td>
                                <?= htmlspecialchars($p['id']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($p['judul']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($p['isipengumuman'] ?? '') ?>
                            </td>
                            <td>
                                <?= htmlspecialchars($p['waktu']) ?>
                            </td>

                            <td>
                                <?php if (!empty($p['gambar'])): ?>

                                    <img
                                        src="../assets/img2/<?= htmlspecialchars($p['gambar']) ?>"
                                        alt="Pamflet lomba"
                                        style="width:120px; height:auto;"
                                    >

                                <?php else: ?>

                                    <span class="text-muted">
                                        Tidak ada pamflet
                                    </span>

                                <?php endif; ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($p['waktu']) ?>
                            </td>

                            <td>

                                <a href="./?page=form_pengumuman&edit=<?= (int)$p['id'] ?>"
                                   class="btn btn-warning btn-sm">

                                    <i class="bi bi-pencil"></i>
                                    Edit

                                </a>

                                <a href="./?page=form_pengumuman&hapus=<?= (int)$p['id'] ?>"
                                   onclick="return confirm('Hapus pengumuman ini?')"
                                   class="btn btn-danger btn-sm">

                                    <i class="bi bi-trash"></i>
                                    Hapus

                                </a>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="6" class="text-center">
                            Belum ada informasi lomba.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>
