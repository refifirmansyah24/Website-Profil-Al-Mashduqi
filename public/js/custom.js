//active tab
document.addEventListener("DOMContentLoaded", function () {
    const navItems = document.querySelectorAll(".project-sidebar .nav-item");
    const tabPanes = document.querySelectorAll(".tab-pane");

    navItems.forEach((item) => {
        item.addEventListener("click", function (e) {
            e.preventDefault();

            // Menghapus class active dari semua tab
            navItems.forEach((nav) => nav.classList.remove("active"));
            tabPanes.forEach((pane) => pane.classList.remove("active"));

            // Menambahkan class active ke tab yang diklik
            this.classList.add("active");
            const targetTab = this.getAttribute("data-tab");
            document.getElementById(targetTab).classList.add("active");
        });
    });

    // FAQ Accordion: toggle (buka/tutup) per panel
    document.querySelectorAll('.accordion-button').forEach(function (button) {
        const targetSelector = button.getAttribute('data-target');
        if (!targetSelector) return;

        const targetEl = document.querySelector(targetSelector);
        if (!targetEl) return;

        button.addEventListener('click', function (e) {
            e.preventDefault();

            const parentAccordion = button.closest('.faq-accordion');
            if (!parentAccordion) return;

            const isOpen = targetEl.classList.contains('show');

            // Tutup semua panel lain dan tambahkan class collapsed ke button-nya
            parentAccordion.querySelectorAll('.accordion-collapse.show').forEach(function (openCollapse) {
                if (openCollapse !== targetEl) {
                    let openInstance = bootstrap.Collapse.getOrCreateInstance(openCollapse, { toggle: false });
                    openInstance.hide();

                    const openButton = parentAccordion.querySelector(`[data-target="#${openCollapse.id}"]`);
                    if (openButton) openButton.classList.add('collapsed');
                }
            });

            // Toggle panel sendiri
            let thisInstance = bootstrap.Collapse.getOrCreateInstance(targetEl, { toggle: false });
            if (isOpen) {
                thisInstance.hide();
                button.classList.add('collapsed'); // Panah ke samping
            } else {
                thisInstance.show();
                button.classList.remove('collapsed'); // Panah ke bawah
            }
        });
    });

    // firslt open the first FAQ section if it has the class 'show'
    window.addEventListener('DOMContentLoaded', function () {
        const accordionItems = document.querySelectorAll('.faq-accordion .accordion-item');
        if (accordionItems.length === 0) return;

        // Cari item dengan ID terkecil
        let minId = Infinity;
        let minItem = null;

        accordionItems.forEach(function (item) {
            const button = item.querySelector('.accordion-button');
            const targetSelector = button?.getAttribute('data-target');
            if (!targetSelector) return;

            const targetId = parseInt(targetSelector.replace('#collapse', ''));
            if (!isNaN(targetId) && targetId < minId) {
                minId = targetId;
                minItem = { button, targetEl: document.querySelector(targetSelector) };
            }
        });

        // Buka panel dengan ID terkecil
        if (minItem?.targetEl && minItem?.button) {
            const collapseInstance = bootstrap.Collapse.getOrCreateInstance(minItem.targetEl, { toggle: false });
            collapseInstance.show();
            minItem.button.classList.remove('collapsed'); // Panah ke bawah
        }
    });

    
    // Sidebar kategori (jika ada .faq-link)
    document.querySelectorAll('.faq-link').forEach(function (link) {
        link.addEventListener('click', function (e) {
            e.preventDefault();

            var targetId = this.getAttribute('href').replace('#', '');
            var targetSection = document.getElementById(targetId);

            if (!targetSection) return;

            // Tutup semua section FAQ lain
            document.querySelectorAll('.faq-section').forEach(function (sec) {
                if (sec !== targetSection) {
                    var bsCollapse = bootstrap.Collapse.getOrCreateInstance(sec, {toggle: false});
                    bsCollapse.hide();
                }
            });

            // Toggle section sendiri
            var bsCollapse = bootstrap.Collapse.getOrCreateInstance(targetSection, {toggle: false});
            if (targetSection.classList.contains('show')) {
                bsCollapse.hide();
                this.classList.remove('active');
            } else {
                bsCollapse.show();
                document.querySelectorAll('.faq-link').forEach(function (l) {
                    l.classList.remove('active');
                });
                this.classList.add('active');
            }
        });
    });
});

$(window).on('load', function () {
    setTimeout(function () {
      $('.preloader').fadeOut(600, function () {
        var imageModalEl = document.getElementById('imageModal');

        // Deteksi apakah pakai Bootstrap 5
        if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
          var myModal = new bootstrap.Modal(imageModalEl);
          myModal.show();

          setTimeout(function () {
            myModal.hide();
          }, 2000);

        } else {
          // Fallback untuk Bootstrap 4 (jQuery modal)
          $('#imageModal').modal('show');

          setTimeout(function () {
            $('#imageModal').modal('hide');
          }, 2000);
        }
      });
    }, 1000);
  });

$(document).ready(function () {
    // Bisa diganti parameternya kalau mau slug lain
    setSectionBg('enrol-now', '.cta-box');
    setSectionBg('contact-us', '.contact-us');
    setSectionBgHeader('our-philosophy', '.our-service');
    setSectionBgHeader('latest-news', '.our-blog');
    setSectionBgHeader('welcome-to', '.page-header');
});

function setSectionBg(slug, selector) {
    // Pastikan BASE_URL sudah didefinisikan di atas!
    $.getJSON(BASE_URL + "home/get_bg_image/" + slug, function (res) {
        if (res.status === "ok") {
            // Set style background ke elemen yang diinginkan
            $(selector).css({
                "background-image": 'url("' + res.bg_image + '")',
                "background-repeat": "no-repeat",
                // "background-size": "auto"
            });
        } else {
            console.log("Gagal ambil gambar dari backend", res);
        }
    });
}


function setSectionBgHeader(slug, selector) {
    // Pastikan BASE_URL sudah didefinisikan di atas!
    $.getJSON(BASE_URL + "home/get_bg_header/" + slug, function (res) {
        if (res.status === "ok") {
            // Set style background ke elemen yang diinginkan
            $(selector).css({
                "background-color": "var(--secondary-color)",
                "background-image": 'url("' + res.bg_image + '")',
                "background-repeat": "no-repeat",
                // "background-size": "auto"
            });
        } else {
            console.log("Gagal ambil gambar dari backend", res);
        }
    });
}