<!-- Page Header Start -->
<div class="page-header parallaxie iibs-header">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="page-header-box">
                    <h1 class="text-anime-style-3" data-cursor="-opaque">
                        Dashboard
                    </h1>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Page Header End -->

<div class="container my-5">
    <h2>Daftar Berita</h2>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
    <?php endif; ?>

    <a href="<?= base_url('/news/create') ?>" class="btn btn-success mb-3">Tambah Berita</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Judul</th>
                <th>Penulis</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($news)): ?>
                <?php foreach ($news as $n): ?>
                    <tr>
                        <td><?= esc($n['title']) ?></td>
                        <td><?= esc($n['name']) ?></td>
                        <td>
                            <a href="<?= base_url('/news/edit/' . $n['id']) ?>" class="btn btn-warning btn-sm">Edit</a>
                            <form action="<?= base_url('/news/delete/' . $n['id']) ?>" method="post" style="display:inline-block;" onsubmit="return confirm('Yakin ingin menghapus berita ini?');">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4" class="text-center">Belum ada berita</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>