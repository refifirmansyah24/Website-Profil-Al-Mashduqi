<!-- Page Header Start -->
<div class="page-header parallaxie ips-header">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="page-header-box">
                    <h1 class="text-anime-style-3" data-cursor="-opaque">
                        <?= esc($news['title'] ?? 'Al Mashduqi News') ?>
                    </h1>
                    <div class="post-single-meta wow fadeInUp">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item">
                                <i class="fa-regular fa-user"></i> <?= esc($news['name'] ?? 'Admin') ?>
                            </li>
                            <li class="breadcrumb-item">
                                <i class="fa-regular fa-clock"></i>
                                <?= date('d M Y', strtotime($news['created_at'] ?? date('Y-m-d'))) ?>
                            </li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Page Header End -->

<!-- Page Single Post Start -->
<div class="page-project-single">
    <div class="container">
        <div class="row">
            <!-- Konten Utama -->
            <div class="col-lg-8 mb-5">
                <div class="project-single-ips">
                    <div class="project-details-ips">
                        <?php if (!empty($news)): ?>
                            <h2 class="ips-section-title mb-5"><?= esc($news['title']) ?></h2>
                            <?php if (!empty($news['image'])): ?>
                                <div class="mb-4 ips-header text-center">
                                    <img src="<?= base_url('uploads/news/' . $news['image']) ?>"
                                        alt="<?= esc($news['title']) ?>"
                                        class="img-fluid rounded">
                                </div>
                            <?php endif; ?>

                            <div class="ips-profile-text">
                                <?= $news['content'] ?>
                            </div>


                        <?php else: ?>
                            <div class="alert alert-warning">
                                <p>Berita tidak ditemukan.</p>
                                <a href="<?= site_url('news') ?>" class="btn btn-secondary">Kembali ke Daftar Berita</a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- SIDEBAR -->
            <div class="col-lg-4">
                <!-- Service Categories List Start -->
                <div class="service-categories-list wow fadeInUp">
                    <h3>Categories</h3>
                    <ul>
                        <?php if (!empty($categories)): ?>
                            <?php foreach ($categories as $c): ?>
                                <li>
                                    <a href="<?= site_url('news/category/' . $c['id']) ?>">
                                        <?= esc($c['name']) ?>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <li><em>No categories available</em></li>
                        <?php endif; ?>
                    </ul>
                </div>
                <!-- Service Categories List End -->

                <!-- Project Sidebar Start -->
                <div class="project-sidebar">

                    <!-- RECENT & POPULAR POST -->
                    <div class="project-info-box wow fadeInUp">
                        <!-- NAVBAR -->
                        <ul class="nav">
                            <li class="nav-item" data-tab="recentPosts">
                                <a href="#" class="nav-link active">Recent News</a>
                            </li>
                        </ul>
                        <!-- NAVBAR END -->

                        <div class="tab-content">
                            <!-- RECENT POST -->
                            <div class="project-info-box wow fadeInUp">
                                <?php if (!empty($recentPosts)): ?>
                                    <?php foreach ($recentPosts as $r): ?>
                                        <div class="project-info-item d-flex mb-3">
                                            <div class="icon-box me-3">
                                                <a href="<?= site_url('news/' . $r['slug']) ?>">
                                                    <img src="<?= base_url('uploads/news/' . $r['image']) ?>"
                                                        alt="<?= esc($r['title']) ?>"
                                                        class="img-fluid rounded"
                                                        style="width:80px; height:60px; object-fit:cover;"
                                                        onerror="this.src='<?= base_url('images/default.png') ?>'">
                                                </a>
                                            </div>
                                            <div class="project-info-content">
                                                <a href="<?= site_url('news/' . $r['slug']) ?>">
                                                    <h6><?= character_limiter($r['title'], 50) ?></h6>
                                                </a>
                                                <p class="text-muted mb-0"><?= date('M d, Y', strtotime($r['created_at'])) ?></p>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <p class="text-muted">Belum ada berita terbaru.</p>
                                <?php endif; ?>
                            </div>
                            <!-- END RECENT POST -->
                        </div>
                        <!-- END Popular/Recent -->

                        <!-- Upcoming Events -->
                        <div class="project-info-box wow fadeInUp">
                            <h5 class="upcoming-head">Upcoming Events</h5>
                            <?php if (!empty($events)): ?>
                                <?php foreach ($events as $e): ?>
                                    <div class="project-info-item">
                                        <div class="project-info-content">
                                            <h6><?= esc($e['title']) ?></h6>
                                            <p><?= date('M d, Y', strtotime($e['event_date'])) ?></p>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>

                        <!-- Facts -->
                        <h5 class="thursina-fact wow fadeInUp">Al Mashduqi Fact</h5>
                        <ul class="wow fadeInUp">
                            <li><label>Applications: 1000+</label></li>
                            <li><label>Countries: 10</label></li>
                            <li><label>Current Students: 500</label></li>
                            <li><label>Provinces: 34</label></li>
                        </ul>
                    </div>
                    <!-- Project Sidebar End -->
                </div>
                <!-- SIDEBAR END -->
            </div>
        </div>
    </div>
    
    <!-- Page Single Post End -->