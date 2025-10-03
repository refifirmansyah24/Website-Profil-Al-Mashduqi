<!DOCTYPE html>
<html>

<head>
    <title>Al Mashduqi News</title>
    <link rel="stylesheet" href="custom.css">
</head>

<body>
    <div role="main" class="main">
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
                            </nav>
                        </div>
                        <!-- Page Header Box End -->
                    </div>
                </div>
            </div>
        </div>
        <!-- Page Header End -->

        <!-- Page Blog Start -->
        <div class="page-blog">
            <div class="container">
                <div class="row">
                    <?php
                    // Konfigurasi pagination
                    $perPage = 9; // Jumlah berita per halaman
                    $currentPage = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
                    $offset = ($currentPage - 1) * $perPage;

                    // Simulasi data berita (dalam implementasi nyata, ini akan berasal dari database)
                    // Diasumsikan $news sudah berisi array berita yang diurutkan dari terbaru ke terlama
                    // Jika belum, urutkan terlebih dahulu:
                    usort($news, function ($a, $b) {
                        return strtotime($b['created_at']) - strtotime($a['created_at']);
                    });

                    // Ambil data untuk halaman saat ini
                    $newsPage = array_slice($news, $offset, $perPage);

                    // Hitung total halaman
                    $totalNews = count($news);
                    $totalPages = ceil($totalNews / $perPage);

                    if (!empty($newsPage) && is_array($newsPage)):
                        foreach ($newsPage as $item):
                    ?>
                            <div class="col-lg-4 col-md-6">
                                <!-- Blog Item Start -->
                                <div class="blog-item wow fadeInUp">
                                    <!-- Post Featured Image Start-->
                                    <div class="post-featured-image" data-cursor-text="View">
                                        <figure>
                                            <a href="<?= site_url('news/' . $item['slug']) ?>" class="image-anime">
                                                <?php
                                                $imageSrc = 'images/eror.png';
                                                if (!empty($item['image'])) {
                                                    $imageSrc = base_url('uploads/news/' . $item['image']);
                                                }
                                                ?>
                                                <img src="<?= $imageSrc ?>"
                                                    alt="<?= esc($item['title']) ?>"
                                                    onerror="this.onerror=null;this.src='<?= base_url('images/eror.png') ?>';">
                                            </a>
                                        </figure>
                                    </div>
                                    <!-- Post Featured Image End -->

                                    <!-- Post Item Content Start -->
                                    <div class="post-item-content">
                                        <!-- Post Item Body Start -->
                                        <div class="post-item-body">
                                            <span class="tanggal-post">
                                                <i class="fa-regular fa-clock"></i>
                                                <?= isset($item['created_at']) ? date('M d Y', strtotime($item['created_at'])) : 'Date not available' ?>
                                            </span>
                                            <h5>
                                                <a href="<?= site_url('news/' . $item['slug']) ?>">
                                                    <?= esc($item['title']) ?>
                                                </a>
                                            </h5>
                                            <p class="desc-post">
                                                <?php
                                                if (isset($item['excerpt']) && !empty($item['excerpt'])) {
                                                    echo esc($item['excerpt']);
                                                } elseif (isset($item['content'])) {
                                                    $content = strip_tags($item['content']);
                                                    if (function_exists('character_limiter')) {
                                                        echo character_limiter($content, 150);
                                                    } else {
                                                        echo esc((strlen($content) > 150) ? substr($content, 0, 150) . '.....' : $content);
                                                    }
                                                } else {
                                                    echo 'No description available.';
                                                }
                                                ?>
                                            </p>
                                        </div>
                                        <!-- Post Item Body End-->
                                    </div>
                                    <!-- Post Item Content End -->
                                </div>
                                <!-- Blog Item End -->
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="col-12">
                            <div class="text-center py-5">
                                <p class="lead">Tidak ada berita ditemukan.</p>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Pagination Start -->
                <?php if ($totalPages > 1): ?>
                    <div class="row">
                        <div class="col-12">
                            <div class="pagination">
                                <?php if ($currentPage > 1): ?>
                                    <a href="?page=<?= $currentPage - 1 ?>" class="pagination-link">&laquo; Previous</a>
                                <?php else: ?>
                                    <span class="pagination-disabled">&laquo; Previous</span>
                                <?php endif; ?>

                                <?php
                                // Tampilkan link untuk beberapa halaman sebelum dan sesudah halaman saat ini
                                $startPage = max(1, $currentPage - 2);
                                $endPage = min($totalPages, $currentPage + 2);

                                for ($i = $startPage; $i <= $endPage; $i++):
                                    if ($i == $currentPage): ?>
                                        <span class="pagination-active"><?= $i ?></span>
                                    <?php else: ?>
                                        <a href="?page=<?= $i ?>" class="pagination-link"><?= $i ?></a>
                                <?php endif;
                                endfor;
                                ?>

                                <?php if ($currentPage < $totalPages): ?>
                                    <a href="?page=<?= $currentPage + 1 ?>" class="pagination-link">Next &raquo;</a>
                                <?php else: ?>
                                    <span class="pagination-disabled">Next &raquo;</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
                <!-- Pagination End -->
            </div>
        </div>
        <!-- Page Blog End -->
    </div>
</body>

</html>