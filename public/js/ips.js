let slideIndex = 0;
let slides = document.getElementsByClassName("mySlides");
let dots = document.getElementsByClassName("dot");

let startX = 0;
let isDragging = false;
let autoSlideInterval = 5000; // 5 detik per slide
let autoSlideTimer;

// Fungsi menampilkan slide
function showSlide(index){
    if(index >= slides.length) slideIndex = 0;
    if(index < 0) slideIndex = slides.length - 1;

    for(let i=0; i<slides.length; i++){
        slides[i].classList.remove("active");
    }

    for(let i=0; i<dots.length; i++){
        dots[i].classList.remove("active");
    }

    slides[slideIndex].classList.add("active");
    if(dots[slideIndex]) dots[slideIndex].classList.add("active");
}

// Fungsi untuk pindah slide otomatis
function startAutoSlide() {
    autoSlideTimer = setInterval(() => {
        slideIndex++;
        showSlide(slideIndex);
    }, autoSlideInterval);
}

// Hentikan auto slide saat user interaksi
function stopAutoSlide() {
    clearInterval(autoSlideTimer);
}

// Tampilkan slide pertama
showSlide(slideIndex);
startAutoSlide();

let container = document.querySelector(".slideshow-container");

// ----- Drag / Swipe Desktop -----
container.addEventListener("pointerdown", (e)=>{
    startX = e.clientX;
    isDragging = true;
    stopAutoSlide(); // hentikan otomatis saat interaksi
});

container.addEventListener("pointerup", (e)=>{
    if(!isDragging) return;
    let endX = e.clientX;
    handleSwipe(endX - startX);
    isDragging = false;
    startAutoSlide(); // lanjutkan auto slide
});

container.addEventListener("pointerleave", ()=>{
    isDragging = false;
});

// ----- Drag / Swipe Mobile -----
container.addEventListener("touchstart", (e)=>{
    startX = e.touches[0].clientX;
    isDragging = true;
    stopAutoSlide(); // hentikan otomatis saat interaksi
});

container.addEventListener("touchend", (e)=>{
    if(!isDragging) return;
    let endX = e.changedTouches[0].clientX;
    handleSwipe(endX - startX);
    isDragging = false;
    startAutoSlide(); // lanjutkan auto slide
});

container.addEventListener("touchmove", (e)=>{
    if(isDragging){
        e.preventDefault(); // mencegah scroll vertikal saat swipe
    }
});

// ----- Fungsi untuk menangani swipe -----
function handleSwipe(diff){
    if(diff > 50) slideIndex--;      // swipe kanan
    else if(diff < -50) slideIndex++; // swipe kiri
    showSlide(slideIndex);
}

// ----- Klik dots -----
for(let i=0; i<dots.length; i++){
    dots[i].addEventListener("click", ()=>{
        slideIndex = i;
        showSlide(slideIndex);
        stopAutoSlide(); // hentikan sementara
        startAutoSlide();
    });
};
