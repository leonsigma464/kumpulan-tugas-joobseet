// JavaScript untuk Image Slider
document.addEventListener('DOMContentLoaded', function() {
    const slider = document.querySelector('.slider');
    const slides = document.querySelectorAll('.slide');
    const dots = document.querySelectorAll('.slider-dot');
    const prevBtn = document.querySelector('.prev');
    const nextBtn = document.querySelector('.next');
    
    // Periksa apakah elemen ada di halaman ini
    if (!slider || !slides.length) return;
    
    let currentIndex = 0;
    const slideCount = slides.length;

    // Fungsi untuk memperbarui slider
    function updateSlider() {
        slider.style.transform = `translateX(-${currentIndex * 100}%)`;
        
        // Perbarui status dot aktif
        dots.forEach((dot, index) => {
            dot.classList.toggle('active', index === currentIndex);
        });
    }

    // Event listener untuk tombol sebelumnya
    if (prevBtn) {
        prevBtn.addEventListener('click', function() {
            currentIndex = (currentIndex > 0) ? currentIndex - 1 : slideCount - 1;
            updateSlider();
        });
    }

    // Event listener untuk tombol berikutnya
    if (nextBtn) {
        nextBtn.addEventListener('click', function() {
            currentIndex = (currentIndex < slideCount - 1) ? currentIndex + 1 : 0;
            updateSlider();
        });
    }

    // Event listener untuk dots
    dots.forEach((dot, index) => {
        dot.addEventListener('click', function() {
            currentIndex = index;
            updateSlider();
        });
    });

    // Auto slide setiap 5 detik
    let slideInterval = setInterval(function() {
        currentIndex = (currentIndex < slideCount - 1) ? currentIndex + 1 : 0;
        updateSlider();
    }, 5000);

    // Hentikan auto slide saat hover
    slider.addEventListener('mouseenter', function() {
        clearInterval(slideInterval);
    });

    // Lanjutkan auto slide saat mouse keluar
    slider.addEventListener('mouseleave', function() {
        slideInterval = setInterval(function() {
            currentIndex = (currentIndex < slideCount - 1) ? currentIndex + 1 : 0;
            updateSlider();
        }, 5000);
    });
});