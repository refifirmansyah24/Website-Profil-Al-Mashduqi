<link rel="stylesheet" href="<?= base_url('css/create.css') ?>">

<!-- Page Header Start -->
<div class="page-header parallaxie">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <!-- Page Header Box Start -->
                <div class="page-header-box">
                    <h1 class="text-anime-style-3" data-cursor="-opaque">
                        Al Mashduqi News</h1>
                    <nav class="wow fadeInUp">
                        <!-- bisa tambahkan breadcrumb di sini kalau perlu -->
                    </nav>
                </div>
                <!-- Page Header Box End -->
            </div>
        </div>
    </div>
</div>
<!-- Page Header End -->

<!-- Bungkus konten dengan .page-create -->
<div class="page-create">
    <div class="container my-5">
        <h1 class="text-anime-style-3" data-cursor="-opaque"> Tambah Berita Baru</h1>

        <?php if (session()->getFlashdata('errors')): ?>
            <div class="alert alert-danger">
                <ul>
                    <?php foreach (session()->getFlashdata('errors') as $error): ?>
                        <li><?= esc($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger">
                <?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success">
                <?= session()->getFlashdata('success') ?>
            </div>
        <?php endif; ?>

        <form action="<?= site_url('news/store') ?>" method="post" enctype="multipart/form-data">
            <?= csrf_field() ?>

            <div class="mb-3">
                <label for="name" class="form-label">Nama *</label>
                <input type="text" name="name" id="name" class="form-control"
                    value="<?= old('name') ?>" required>
            </div>

            <div class="mb-3">
                <label for="title" class="form-label">Judul *</label>
                <input type="text" name="title" id="title" class="form-control"
                    value="<?= old('title') ?>" required>
            </div>

            <div class="mb-3">
                <label for="content" class="form-label">Isi Berita *</label>
                <textarea name="content" id="content" rows="10" class="form-control" required><?= old('content') ?></textarea>
            </div>

            <div class="mb-3">
                <label for="image" class="form-label">Gambar (opsional, maksimal 100MB)</label>
                <input type="file" name="image" id="image" class="form-control" accept="image/*">
                <small class="form-text text-muted">Format: JPG, PNG, GIF. Maksimal 100MB</small>
            </div>

            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="<?= site_url('news') ?>" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>