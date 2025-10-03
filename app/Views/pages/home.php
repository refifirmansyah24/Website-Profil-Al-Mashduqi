<div role="main" class="main">

    <!-- Hero Section Start -->
    <div class="hero bg-section hero-video" style="padding: 350px 0 300px;">
        <!-- Video Start -->
        <div class="hero-bg-video">
            <!-- Selfhosted Video Start -->
            <video autoplay="" muted="" loop="" id="myVideo">
                <source src="media/DJI_0600.MP4" type="video/mp4">
            </video>
            <!-- Selfhosted Video End -->
        </div>
        <!-- Video End -->
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-12">
                    <!-- Hero Content Start -->
                    <div class="hero-content">
                        <div class="section-title">
                            <h3 class="wow fadeInUp">Welcome to</h3>
                            <h1 class="text-anime-style-3" data-cursor="-opaque">Al Mashduqi Islamic School Garut</h1>
                        </div>
                    </div>
                    <!-- Hero Content End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Hero Section End -->

    <!-- About Section Start -->
    <div class="about-us">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-5">
                    <!-- About Us Image Start -->
                    <div class="about-image">
                        <div class="about-img">
                            <figure class="reveal">
                                <img src="images/santri.png" alt="">
                            </figure>
                        </div>
                    </div>
                    <!-- About Us Image End -->
                </div>

                <div class="col-lg-7">
                    <!-- About Content Start -->
                    <div class="about-content">
                        <!-- Section Title Start -->
                        <div class="section-title">
                            <h3 class="wow fadeInUp">About Us</h3>
                            <h2 class="text-anime-style-3" data-cursor="-opaque">Al Mashduqi Islamic School Garut</h2>
                            <p class="wow fadeInUp" data-wow-delay="0.25s" style="font-size: 16px;"></p>
                            <p>Lorem ipsum dolor sit, amet consectetur adipisicing elit. Expedita, minima commodi sint, iste earum voluptas ipsa voluptates ad veritatis quisquam dolore. Harum obcaecati possimus quasi libero magni quia, sint natus!.</p>
                            <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Laudantium voluptate impedit voluptatibus laborum minima pariatur atque dolorum cupiditate fugit alias dolores, totam quia maxime! Obcaecati facere accusantium suscipit distinctio sunt?.</p>
                            <p></p>
                        </div>
                        <!-- Section Title End -->

                        <!-- About Content Body Start -->
                        <div class="about-content-body wow fadeInUp" data-wow-delay="0.5s">
                            <ul>
                                <li>Insan Cendikia</li>
                                <li>Pemimipin</li>
                                <li>Pribadi Qur'ani</li>
                            </ul>
                        </div>
                        <!-- About Content Body End -->
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- About Section End -->

    <!-- News Section Start -->
    <div class="our-blog">
        <div class="container">
            <div class="row section-row">
                <div class="col-lg-12">
                    <div class="section-title">
                        <h2 class="text-anime-style-3" data-cursor="-opaque">Latest News</h2>
                        <p class="wow fadeInUp" data-wow-delay="0.25s">
                            Stay informed with the newest updates and highlights from
                            <span style="font-weight: bold;">Al Mashduqi Islamic School Garut</span>.
                        </p>
                    </div>
                </div>
            </div>

            <div class="row">
                <?php if (!empty($latestNews)): ?>
                    <?php foreach ($latestNews as $item): ?>
                        <div class="col-lg-4 col-md-6">
                            <div class="blog-item wow fadeInUp" data-wow-delay="0.25s">
                                <div class="post-featured-image" data-cursor-text="View">
                                    <figure>
                                        <a href="<?= site_url('news/' . $item['slug']) ?>" class="image-anime">
                                            <img src="<?= !empty($item['image']) ? base_url('uploads/news/' . $item['image']) : base_url('images/eror.png') ?>"
                                                alt="<?= esc($item['title']) ?>"
                                                onerror="this.onerror=null;this.src='<?= base_url('images/eror.png') ?>';">
                                        </a>
                                    </figure>
                                </div>
                                <div class="post-item-content">
                                    <div class="post-item-body">
                                        <span class="tanggal-post">
                                            <i class="fa-regular fa-clock"></i>
                                            <?= date('F d Y', strtotime($item['created_at'])) ?>
                                        </span>
                                        <h5>
                                            <a href="<?= site_url('news/' . $item['slug']) ?>">
                                                <?= esc($item['title']) ?>
                                            </a>
                                        </h5>
                                        <p class="desc-post">
                                            <?= esc($item['excerpt'] ?? substr(strip_tags($item['content']), 0, 100) . '...') ?>
                                        </p>
                                    </div>
                                    <div class="post-item-footer">
                                        <a href="<?= site_url('news/' . $item['slug']) ?>" class="readmore-btn">read more</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>

                <!-- Tombol View All -->
                <div class="service-footer-btn wow fadeInUp" data-wow-delay="1.25s">
                    <a href="<?= site_url('news') ?>" class="btn-default">view all</a>
                </div>
            </div>
        </div>
    </div>
    <!-- News End -->

    <!-- Our FAQs Section Start -->
    <div class="our-faqs">
        <div class="container">
            <div class="row section-row">
                <div class="col-lg-12">
                    <!-- Section Title Start -->
                    <div class="section-title">
                        <h3 class="wow fadeInUp">Faqs</h3>
                        <h2 class="text-anime-style-3" data-cursor="-opaque">Got questions? we've got answers</h2>
                        <p class="wow fadeInUp" data-wow-delay="0.25s">Welcome to our <span style="font-style: italic; font-weight: bold;">Education </span>FAQ section</p>
                    </div>
                    <!-- Section Title End -->
                </div>
            </div>

            <div class="row align-items-center">
                <div class="col-lg-5">
                    <!-- Our FAQs Images Start -->
                    <div class="our-faqs-images">
                        <div class="row align-items-end">
                            <div class="col-md-6 col-6">
                                <div class="faqs-img-1">
                                    <figure class="image-anime reveal">
                                        <img src="media/BG EDUNAV 2.png" alt="">
                                    </figure>
                                </div>
                            </div>
                            <div class="col-md-6 col-6">
                                <div class="faqs-img-2">
                                    <figure class="image-anime reveal">
                                        <img src="media/DSCF6762.JPG" alt="">
                                    </figure>
                                </div>
                            </div>
                        </div>
                        <div class="row align-items-start">
                            <div class="col-md-6 col-6">
                                <div class="faqs-img-1">
                                    <figure class="image-anime reveal">
                                        <img src="media/WhatsApp Image 2024-10-10 at 13.06.42.jpeg" alt="">
                                    </figure>
                                </div>
                            </div>
                            <div class="col-md-6 col-6">
                                <div class="faqs-img-2">
                                    <figure class="image-anime reveal">
                                        <img src="media/IMG_0506.JPG" alt="">
                                    </figure>
                                </div>
                            </div>
                        </div>
                        <div class="our-faqs-bulitup">
                            <img src="media/islamic school .png" alt="">
                        </div>
                    </div>
                    <!-- Our FAQs Images End -->
                </div>


                <div class="col-lg-7">
                    <!-- FAQ Accordion Start -->
                    <div class="faq-accordion" id="accordion">
                        <!-- FAQ Item Start -->
                        <div class="accordion-item wow fadeInUp" data-wow-delay="0.25s">
                            <h2 class="accordion-header" id="heading1">
                                <button class="accordion-button collapsed" type="button" data-target="#collapse1" aria-expanded="false" aria-controls="collapse1">
                                    Sejak Kapan Al Mashduqi Islamic School Garut Berdiri? </button>
                            </h2>
                            <div id="collapse1" class="accordion-collapse collapse" aria-labelledby="heading1">
                                <div class="accordion-body">
                                    <p></p>
                                    <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Necessitatibus totam nostrum iure sint, nesciunt ipsum dignissimos atque reprehenderit voluptatibus assumenda, cumque eaque, vitae praesentium natus culpa quisquam deserunt consequatur inventore.</p>
                                    <p></p>
                                </div>
                            </div>
                        </div>
                        <!-- FAQ Item End -->
                        <!-- FAQ Item Start -->
                        <div class="accordion-item wow fadeInUp" data-wow-delay="0.25s">
                            <h2 class="accordion-header" id="heading2">
                                <button class="accordion-button collapsed" type="button" data-target="#collapse2" aria-expanded="false" aria-controls="collapse2">
                                    Apa Visi Al Mashduqi Islamic School Garut? </button>
                            </h2>
                            <div id="collapse2" class="accordion-collapse collapse" aria-labelledby="heading2">
                                <div class="accordion-body">
                                    <p>Terwujudnya Lembaga Dawah dan Pendidikan Qur’ani Yang Membelajarkan dan Mencerdaskan, Dalam Membangun Karakter Bangsa Yang Berkeadaban</p>
                                </div>
                            </div>
                        </div>
                        <!-- FAQ Item End -->
                        <!-- FAQ Item Start -->
                        <div class="accordion-item wow fadeInUp" data-wow-delay="0.25s">
                            <h2 class="accordion-header" id="heading3">
                                <button class="accordion-button collapsed" type="button" data-target="#collapse3" aria-expanded="false" aria-controls="collapse3">
                                    Apa Misi Al Mashduqi Islamic School Garut? </button>
                            </h2>
                            <div id="collapse3" class="accordion-collapse collapse" aria-labelledby="heading3">
                                <div class="accordion-body">
                                    <ol>
                                        <li>Menegakkan keluhuran nilai ajaran Islam serta memelihara kehormatan dan harga diri kaum muslimin ‘Izzul Islam Wal Muslimin’.</li>
                                        <li>Meningkatkan kualitas sumber daya manusia yang memiliki kualitas iman, ilmu dan amal.</li>
                                        <li>Menumbuh-kembangkan etos dan budaya masyarakat melalui pendidikan, da’wah maupun sosial kemasyarakatan dan ekonomi.</li>
                                        <li>Membina-kembangkan kualitas jejaring lembaga pendidikan, sosial dan da’wah keagamaan.</li>
                                        <li>Mendorong persatuan dan kesatuan umat dalam kesejahteraan dan keadilan sosial bagi seluruh bangsa Indonesia.</li>
                                    </ol>
                                </div>
                            </div>
                        </div>
                        <!-- FAQ Item End -->
                        <!-- FAQ Item Start -->
                        <div class="accordion-item wow fadeInUp" data-wow-delay="0.25s">
                            <h2 class="accordion-header" id="heading12">
                                <button class="accordion-button collapsed" type="button" data-target="#collapse12" aria-expanded="false" aria-controls="collapse12">
                                    Apa Filosofi Pendidikan Al Mashduqi Islamic School? </button>
                            </h2>
                            <div id="collapse12" class="accordion-collapse collapse" aria-labelledby="heading12">
                                <div class="accordion-body">
                                    <p>Lorem ipsum dolor, sit amet consectetur adipisicing elit. Quia amet veritatis veniam saepe totam aliquam, nihil explicabo vel nemo ullam quaerat odio voluptatum minus provident vitae maxime id aliquid autem.</p>
                                </div>
                            </div>
                        </div>
                        <!-- FAQ Item End -->
                        <!-- FAQ Item Start -->
                        <div class="accordion-item wow fadeInUp" data-wow-delay="0.25s">
                            <h2 class="accordion-header" id="heading13">
                                <button class="accordion-button collapsed" type="button" data-target="#collapse13" aria-expanded="false" aria-controls="collapse13">
                                    Apa keunggulan nilai pendidikan di Al Mashduqi Islamic School Garut? </button>
                            </h2>
                            <div id="collapse13" class="accordion-collapse collapse" aria-labelledby="heading13">
                                <div class="accordion-body">
                                    <p></p>
                                    <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Consectetur perspiciatis quis doloremque dicta recusandae magnam. Doloribus, eos sequi culpa iste aut ab consequatur recusandae inventore deserunt totam, ducimus vitae officiis?</p>
                                </div>
                            </div>
                        </div>
                        <!-- FAQ Item End -->
                    </div>
                    <!-- FAQ Accordion End -->
                </div>
            </div>

            <div class="service-footer-btn wow fadeInUp" data-wow-delay="1.25s">
                <a href="#" class="btn-default">view all</a>
            </div>
        </div>
    </div>
    <!-- Our FAQs Section End -->

    <!-- ENROL Section Start -->
    <div class="cta-box">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7 col-md-8">
                    <!-- Section Title Start -->
                    <div class="section-title">
                        <h2 class="text-anime-style-3" data-cursor="-opaque">Enrol Now</h2>
                        <p class="wow fadeInUp">Registration at <span style="font-weight: bold;">Al Mashduqi Islamic School Garut</span> applies a system known as the Priority Pass Program.</p>
                    </div>
                    <!-- Section Title End -->
                    <!-- Section Btn Start -->
                    <div class="section-btn wow fadeInUp" data-wow-delay="0.25s">
                        <a href="https://psmb.almashduqi.info/" class="btn-default btn-large">Enrol Now</a>
                    </div>
                    <!-- Section Btn End -->
                </div>

                <div class="col-lg-5 col-md-4">
                    <!-- Cta Box Image Start -->
                    <div class="cta-box-image">
                        <figure>
                            <img src="media/aishome2.png" alt="">
                        </figure>
                    </div>
                    <!-- Cta Box Image End -->
                </div>
            </div>
        </div>
    </div>
    <!-- ENROL Section End -->


    <!-- Our Cooperation Start -->
    <div class="our-mission-vision">
        <div class="container">
            <div class="row section-row">
                <div class="col-lg-12">
                    <!-- Section Title Start -->
                    <div class="section-title">
                        <h2 class="text-anime-style-3" data-cursor="-opaque">Our Cooperation</h2>
                    </div>
                    <!-- Section Title End -->
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <!-- Testimonial Slider Start -->
                    <div class="recognis-slider">
                        <div class="swiper">
                            <div class="swiper-wrapper" data-cursor-text="Drag">
                                <!-- Testimonial Slide Start -->
                                <div class="swiper-slide">
                                    <div class="recog-item">
                                        <div class="recog-img">
                                            <figure class="image-anime reveal">
                                                <img class="img-recog-slide" src="images/recognition01.png" alt="">
                                            </figure>
                                        </div>
                                        <div class="recog-content">
                                            <h5>Cabang Al-Azhar Cairo, Mesir</h5>
                                        </div>
                                    </div>
                                </div>
                                <!-- Testimonial Slide End -->
                                <!-- Testimonial Slide Start -->
                                <div class="swiper-slide">
                                    <div class="recog-item">
                                        <div class="recog-img">
                                            <figure class="image-anime reveal">
                                                <img class="img-recog-slide" src="images/recognition02.png" alt="">
                                            </figure>
                                        </div>
                                        <div class="recog-content">
                                            <h5>Kurikulum Cambridge</h5>
                                        </div>
                                    </div>
                                </div>
                                <!-- Testimonial Slide End -->
                                <!-- Testimonial Slide Start -->
                                <div class="swiper-slide">
                                    <div class="recog-item">
                                        <div class="recog-img">
                                            <figure class="image-anime reveal">
                                                <img class="img-recog-slide" src="media/IISM.png" alt="">
                                            </figure>
                                        </div>
                                        <div class="recog-content">
                                            <h5>International Islamic School Malaysia</h5>
                                        </div>
                                    </div>
                                </div>
                                <!-- Testimonial Slide End -->
                                <!-- Testimonial Slide Start -->
                                <div class="swiper-slide">
                                    <div class="recog-item">
                                        <div class="recog-img">
                                            <figure class="image-anime reveal">
                                                <img class="img-recog-slide" src="media/ipi.png" alt="">
                                            </figure>
                                        </div>
                                        <div class="recog-content">
                                            <h5>LabSchool IPI Garut</h5>
                                        </div>
                                    </div>
                                </div>
                                <!-- Testimonial Slide End -->
                                <!-- Testimonial Slide Start -->
                                <div class="swiper-slide">
                                    <div class="recog-item">
                                        <div class="recog-img">
                                            <figure class="image-anime reveal">
                                                <img class="img-recog-slide" src="media/uii.png" alt="">
                                            </figure>
                                        </div>
                                        <div class="recog-content">
                                            <h5>Universitas Islam Indonesia Yogyakarta </h5>
                                        </div>
                                    </div>
                                </div>
                                <!-- Testimonial Slide End -->
                                <!-- Testimonial Slide Start -->
                                <div class="swiper-slide">
                                    <div class="recog-item">
                                        <div class="recog-img">
                                            <figure class="image-anime reveal">
                                                <img class="img-recog-slide" src="media/unu.png" alt="">
                                            </figure>
                                        </div>
                                        <div class="recog-content">
                                            <h5>Universitas Nahdlatul Ulama Yogyakarta</h5>
                                        </div>
                                    </div>
                                </div>
                                <!-- Testimonial Slide End -->
                                <!-- Testimonial Slide Start -->
                                <div class="swiper-slide">
                                    <div class="recog-item">
                                        <div class="recog-img">
                                            <figure class="image-anime reveal">
                                                <img class="img-recog-slide" src="media/upi.png" alt="">
                                            </figure>
                                        </div>
                                        <div class="recog-content">
                                            <h5>Universitas Pendidikan Indonesia</h5>
                                        </div>
                                    </div>
                                </div>
                                <!-- Testimonial Slide End -->
                                <!-- Testimonial Slide Start -->
                                <div class="swiper-slide">
                                    <div class="recog-item">
                                        <div class="recog-img">
                                            <figure class="image-anime reveal">
                                                <img class="img-recog-slide" src="media/ipg.png" alt="">
                                            </figure>
                                        </div>
                                        <div class="recog-content">
                                            <h5>Institut Pendidikan Guru Malaysia </h5>
                                        </div>
                                    </div>
                                </div>
                                <!-- Testimonial Slide End -->
                                <!-- Testimonial Slide Start -->
                                <div class="swiper-slide">
                                    <div class="recog-item">
                                        <div class="recog-img">
                                            <figure class="image-anime reveal">
                                                <img class="img-recog-slide" src="media/brcc.png" alt="">
                                            </figure>
                                        </div>
                                        <div class="recog-content">
                                            <h5>Belt & Road Chinese Center</h5>
                                        </div>
                                    </div>
                                </div>
                                <!-- Testimonial Slide End -->
                                <!-- Testimonial Slide Start -->
                                <div class="swiper-slide">
                                    <div class="recog-item">
                                        <div class="recog-img">
                                            <figure class="image-anime reveal">
                                                <img class="img-recog-slide" src="media/uin.png" alt="">
                                            </figure>
                                        </div>
                                        <div class="recog-content">
                                            <h5>UIN Sunan Gunung Djati Bandung</h5>
                                        </div>
                                    </div>
                                </div>
                                <!-- Testimonial Slide End -->
                                <!-- Testimonial Slide Start -->
                                <div class="swiper-slide">
                                    <div class="recog-item">
                                        <div class="recog-img">
                                            <figure class="image-anime reveal">
                                                <img class="img-recog-slide" src="media/uniga.png" alt="">
                                            </figure>
                                        </div>
                                        <div class="recog-content">
                                            <h5>Universitas Garut</h5>
                                        </div>
                                    </div>
                                </div>
                                <!-- Testimonial Slide End -->
                            </div>
                            <div class="swiper-pagination"></div>
                        </div>
                    </div>
                    <!-- Testimonial Slider End -->
                </div>
            </div>
        </div>
    </div>
    <!-- Our Recognition End -->

    <!-- OUR ALUMNI Start -->
    <div class="what-we-do">
        <div class="container">
            <div class="row section-row">
                <!-- Section Title Start -->
                <div class="section-title">
                    <h3 class="wow fadeInUp">Our Alumni</h3>
                    <h2 class="text-anime-style-3" data-cursor="-opaque">Al Mashduqi Islamic School Alumni</h2>
                    <p class="wow fadeInUp" data-wow-delay="0.25s">Graduates of Al Mashduqi Islamic School have made remarkable achievements worldwide, showcasing their competence and dedication to excellence.</p>
                </div>
                <!-- Section Title End -->
            </div>

            <div class="row">
                <div class="col-lg-3 col-6">
                    <!-- Company Counter Item Start -->
                    <div class="company-counter-item">
                        <div class="company-counter-content">
                            <h3><span class="counter">300</span></h3>
                            <p>Students</p>
                        </div>
                    </div>
                    <!-- Company Counter Item End -->
                </div>
                <div class="col-lg-3 col-6">
                    <!-- Company Counter Item Start -->
                    <div class="company-counter-item">
                        <div class="company-counter-content">
                            <h3><span class="counter">5</span></h3>
                            <p>Countries</p>
                        </div>
                    </div>
                    <!-- Company Counter Item End -->
                </div>
                <div class="col-lg-3 col-6">
                    <!-- Company Counter Item Start -->
                    <div class="company-counter-item">
                        <div class="company-counter-content">
                            <h3><span class="counter">200</span></h3>
                            <p>Universities</p>
                        </div>
                    </div>
                    <!-- Company Counter Item End -->
                </div>
                <div class="col-lg-3 col-6">
                    <!-- Company Counter Item Start -->
                    <div class="company-counter-item">
                        <div class="company-counter-content">
                            <h3><span class="counter">200</span></h3>
                            <p>Departments</p>
                        </div>
                    </div>
                    <!-- Company Counter Item End -->
                </div>
            </div>
        </div>
    </div>
    <!-- OUR ALUMNI End -->


    <!-- Contact Us Section Start -->
    <div class="contact-us">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-4 col-md-5">
                    <!-- Contact Sidebar Start -->
                    <div class="contact-sidebar wow fadeInUp" data-wow-delay="0.25s">
                        <!-- Contact Info Start -->
                        <div class="contact-info">
                            <div class="icon-box">
                                <img src="images/icon-phone.svg" alt="">
                            </div>
                            <div class="contact-info-content">
                                <p>call center</p>
                                <h3>081122221233</h3>
                            </div>
                        </div>
                        <!-- Contact Info End -->

                        <!-- Contact Info Start -->
                        <div class="contact-info">
                            <div class="icon-box">
                                <img src="images/icon-mail.svg" alt="">
                            </div>
                            <div class="contact-info-content">
                                <p>write to us</p>
                                <h3><a>info@almashduqi.sch.id</a></h3>
                            </div>

                        </div>
                        <!-- Contact Info End -->

                        <!-- Contact Info Image Start -->
                        <div class="contact-info-image">
                            <figure>
                                <img src="media/BG EDUNAV 2.png" alt="">
                            </figure>
                        </div>
                        <!-- Contact Info Image End -->
                    </div>
                    <!-- Contact Sidebar End -->
                </div>

                <div class="col-lg-8 col-md-7">
                    <!-- Contact Form start -->
                    <div class="contact-form wow fadeInUp" data-wow-delay="0.25s">
                        <!-- Section Title Start -->
                        <div class="section-title">
                            <h3 class="wow fadeInUp">Contact Us</h3>
                            <h2 class="text-anime-style-3" data-cursor="-opaque">Get in touch with us</h2>
                        </div>
                        <!-- Section Title End -->

                        <form action="#" method="POST" enctype="multipart/form-data">
                            <input type="hidden" name="dk2wda" value="c8691b02116ffb2e93d6e0f07b7384be">
                            <div class="row">
                                <div class="form-group col-md-6 mb-4">
                                    <input type="text" name="nama" class="form-control" id="name" placeholder="Enter Your name" required="" autocomplete="off">
                                    <div class="help-block with-errors"></div>
                                </div>

                                <div class="form-group col-md-6 mb-4">
                                    <input type="email" name="email" class="form-control" id="email" placeholder="Enter Your email" required="" autocomplete="off">
                                    <div class="help-block with-errors"></div>
                                </div>

                                <div class="form-group col-md-12 mb-10">
                                    <input type="text" name="judul" class="form-control" id="subject" placeholder="Subject" required="" autocomplete="off">
                                    <div class="help-block with-errors"></div>
                                </div>

                                <div class="form-group col-md-12 mb-5">
                                    <textarea name="isi" class="form-control" id="msg" rows="3" placeholder="Message" required="" autocomplete="off"></textarea>
                                    <div class="help-block with-errors"></div>
                                </div>

                                <div class="col-md-12">
                                    <button type="submit" class="btn-default">submit</button>
                                    <div id="msgSubmit" class="h3 hidden"></div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <!-- Contact Form end -->
                </div>
            </div>
        </div>
    </div>
    <!-- Contact Us Section End -->

    <!-- sponsored -->
    <div class="sponsored">
        <div class="container">
            <div class="row section-row">
                <div class="col-lg-12">
                    <!-- Section Title Start -->
                    <div class="section-title">
                        <p class="wow fadeInUp" data-wow-delay="0.25s">Our Children's future grows brighter with <span style="font-weight: bold;">Al Mashduqi Islamic School </span>nurturing them with knowledge, faith, and skills to excel at leading universities worldwide</p>
                    </div>
                    <!-- Section Title End -->
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <!-- Testimonial Slider Start -->
                    <div class="sponsored-slider">
                        <div class="swiper">
                            <div class="swiper-wrapper" data-cursor-text="Drag">
                                <!-- Testimonial Slide Start -->
                                <div class="swiper-slide">
                                    <div class="item-sponsor">
                                        <a href="#" target="_blank" style="text-align: center;">
                                            <img style="max-height: 81px; width:auto" class="img-responsive" src="images/section-al-azhar_university-20250729-9.png" onerror="this.onerror=null;this.src='https://thursinaiibs.sch.id//assets/upload/blackpage-02.png';" alt="University of Toronto">
                                        </a>
                                    </div>
                                </div>
                                <!-- Testimonial Slide End -->
                                <!-- Testimonial Slide Start -->
                                <div class="swiper-slide">
                                    <div class="item-sponsor">
                                        <a href="https://www.ubc.ca/" target="_blank" style="text-align: center;">
                                            <img style="max-height: 81px; width:auto" class="img-responsive" src="media/logo-UI.png" onerror="this.onerror=null;this.src='https://thursinaiibs.sch.id//assets/upload/blackpage-02.png';" alt="University if British Columbia">
                                        </a>
                                    </div>
                                </div>
                                <!-- Testimonial Slide End -->
                                <!-- Testimonial Slide Start -->
                                <div class="swiper-slide">
                                    <div class="item-sponsor">
                                        <a href="https://www.manchester.ac.uk/" target="_blank" style="text-align: center;">
                                            <img style="max-height: 81px; width:auto" class="img-responsive" src="media/logo-unpad1.png" onerror="this.onerror=null;this.src='https://thursinaiibs.sch.id//assets/upload/blackpage-02.png';" alt="Manchester Universit">
                                        </a>
                                    </div>
                                </div>
                                <!-- Testimonial Slide End -->
                                <!-- Testimonial Slide Start -->
                                <div class="swiper-slide">
                                    <div class="item-sponsor">
                                        <a href="https://www.citystgeorges.ac.uk/" target="_blank" style="text-align: center;">
                                            <img style="max-height: 81px; width:auto" class="img-responsive" src="media/uin.png" onerror="this.onerror=null;this.src='https://thursinaiibs.sch.id//assets/upload/blackpage-02.png';" alt="City of London University">
                                        </a>
                                    </div>
                                </div>
                                <!-- Testimonial Slide End -->
                                <!-- Testimonial Slide Start -->
                                <div class="swiper-slide">
                                    <div class="item-sponsor">
                                        <a href="https://www.ljmu.ac.uk/" target="_blank" style="text-align: center;">
                                            <img style="max-height: 81px; width:auto" class="img-responsive" src="media/uniga.png" onerror="this.onerror=null;this.src='https://thursinaiibs.sch.id//assets/upload/blackpage-02.png';" alt="Liverpool John Moores University">
                                        </a>
                                    </div>
                                </div>
                                <!-- Testimonial Slide End -->
                                <!-- Testimonial Slide Start -->
                                <div class="swiper-slide">
                                    <div class="item-sponsor">
                                        <a href="https://www.uva.nl/en" target="_blank" style="text-align: center;">
                                            <img style="max-height: 81px; width:auto" class="img-responsive" src="media/upi.png" onerror="this.onerror=null;this.src='https://thursinaiibs.sch.id//assets/upload/blackpage-02.png';" alt="University of Amsterdam">
                                        </a>
                                    </div>
                                </div>
                                <!-- Testimonial Slide End -->
                                <!-- Testimonial Slide Start -->
                                <div class="swiper-slide">
                                    <div class="item-sponsor">
                                        <a href="https://www.esmod.com/en/" target="_blank" style="text-align: center;">
                                            <img style="max-height: 81px; width:auto" class="img-responsive" src="media/binus.jpg" onerror="this.onerror=null;this.src='https://thursinaiibs.sch.id//assets/upload/blackpage-02.png';" alt="ESMOD Paris">
                                        </a>
                                    </div>
                                </div>
                                <!-- Testimonial Slide End -->
                                <!-- Testimonial Slide Start -->
                                <div class="swiper-slide">
                                    <div class="item-sponsor">
                                        <a href="#" target="_blank" style="text-align: center;">
                                            <img style="max-height: 81px; width:auto" class="img-responsive" src="media/unjani.png" onerror="this.onerror=null;this.src='https://thursinaiibs.sch.id//assets/upload/blackpage-02.png';" alt="Al-Azhar University">
                                        </a>
                                    </div>
                                </div>
                                <!-- Testimonial Slide End -->
                                <!-- Testimonial Slide Start -->
                                <div class="swiper-slide">
                                    <div class="item-sponsor">
                                        <a href="https://www.istanbul.edu.tr/tr" target="_blank" style="text-align: center;">
                                            <img style="max-height: 81px; width:auto" class="img-responsive" src="media/uin jkt.jpg" onerror="this.onerror=null;this.src='https://thursinaiibs.sch.id//assets/upload/blackpage-02.png';" alt="Istanbul University">
                                        </a>
                                    </div>
                                </div>
                                <!-- Testimonial Slide End -->
                                <!-- Testimonial Slide Start -->
                                <div class="swiper-slide">
                                    <div class="item-sponsor">
                                        <a href="https://www.sakarya.edu.tr/en/" target="_blank" style="text-align: center;">
                                            <img style="max-height: 81px; width:auto" class="img-responsive" src="media/uin banrten.jfif" onerror="this.onerror=null;this.src='https://thursinaiibs.sch.id//assets/upload/blackpage-02.png';" alt="Sakarya University">
                                        </a>
                                    </div>
                                </div>
                                <!-- Testimonial Slide End -->
                                <!-- Testimonial Slide Start -->
                                <div class="swiper-slide">
                                    <div class="item-sponsor">
                                        <a href="https://unair.ac.id/" target="_blank" style="text-align: center;">
                                            <img style="max-height: 81px; width:auto" class="img-responsive" src="images/section-universitas_airlangga-20250729-27.webp" onerror="this.onerror=null;this.src='https://thursinaiibs.sch.id//assets/upload/blackpage-02.png';" alt="universitas airlangga">
                                        </a>
                                    </div>
                                </div>
                                <!-- Testimonial Slide End -->
                                <!-- Testimonial Slide Start -->
                                <div class="swiper-slide">
                                    <div class="item-sponsor">
                                        <a href="https://undip.ac.id/" target="_blank" style="text-align: center;">
                                            <img style="max-height: 81px; width:auto" class="img-responsive" src="images/section-universitas_diponegoro-20250729-28.png" onerror="this.onerror=null;this.src='https://thursinaiibs.sch.id//assets/upload/blackpage-02.png';" alt="Universitas Diponegoro">
                                        </a>
                                    </div>
                                </div>
                                <!-- Testimonial Slide End -->
                                <!-- Testimonial Slide Start -->
                                <div class="swiper-slide">
                                    <div class="item-sponsor">
                                        <a href="https://ugm.ac.id/id/" target="_blank" style="text-align: center;">
                                            <img style="max-height: 81px; width:auto" class="img-responsive" src="images/section-universitas_diponegoro-20250729-281.png" onerror="this.onerror=null;this.src='https://thursinaiibs.sch.id//assets/upload/blackpage-02.png';" alt="Universitas Gajah Mada">
                                        </a>
                                    </div>
                                </div>
                                <!-- Testimonial Slide End -->
                                <!-- Testimonial Slide Start -->
                                <div class="swiper-slide">
                                    <div class="item-sponsor">
                                        <a href="https://www.ub.ac.id/id/" target="_blank" style="text-align: center;">
                                            <img style="max-height: 81px; width:auto" class="img-responsive" src="images/section-brawijaya_university-20250801-29.png" onerror="this.onerror=null;this.src='https://thursinaiibs.sch.id//assets/upload/blackpage-02.png';" alt="brawijaya university">
                                        </a>
                                    </div>
                                </div>
                                <!-- Testimonial Slide End -->
                                <!-- Testimonial Slide Start -->
                                <div class="swiper-slide">
                                    <div class="item-sponsor">
                                        <a href="https://itb.ac.id/" target="_blank" style="text-align: center;">
                                            <img style="max-height: 81px; width:auto" class="img-responsive" src="images/section-institut_teknologi_bandung-20250731-30.png" onerror="this.onerror=null;this.src='https://thursinaiibs.sch.id//assets/upload/blackpage-02.png';" alt="Institut Teknologi Bandung">
                                        </a>
                                    </div>
                                </div>
                                <!-- Testimonial Slide End -->
                            </div>
                        </div>
                    </div>
                    <!-- Testimonial Slider End -->
                </div>
            </div>
        </div>
    </div>


    </html>