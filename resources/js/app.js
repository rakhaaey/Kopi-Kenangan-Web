// ==========================================
// IMPORT MODULE DASAR
// ==========================================
import './bootstrap';
import Alpine from 'alpinejs';
window.Alpine = Alpine;
Alpine.start();

import '../css/app.css';

// ==========================================
// KODE UTAMA (DIGABUNGKAN)
// ==========================================
document.addEventListener('DOMContentLoaded', () => {

    // --- 1. ANIMASI CARD ---
    document.querySelectorAll('.card').forEach((el, idx) => {
        el.style.opacity = 0;
        el.style.transform = 'translateY(6px)';
        setTimeout(() => {
            el.style.transition = 'opacity .45s ease, transform .45s ease';
            el.style.opacity = 1;
            el.style.transform = 'translateY(0)';
        }, 80 * idx);
    });
    
    // --- 2. SCRIPT ORDER PAGE FUNCTIONS (Fungsi updateSummary harus di luar) ---
    function updateSummary() {
        const items = document.querySelectorAll('.order-item');
        let total = 0;

        items.forEach(item => {
            const basePrice = parseFloat(item.dataset.price) || 0;

            const qtyInput = item.querySelector('.qty-input');
            const qty = parseInt(qtyInput?.value || 0);

            const sizeEl = item.querySelector('.size-select');
            let multiplier = 1;

            if (sizeEl) {
                const opt = sizeEl.options[sizeEl.selectedIndex];
                multiplier = parseFloat(opt.dataset.multiplier || 1);
            }

            total += basePrice * multiplier * qty;
        });

        const totalEl = document.getElementById('summary-total');
        if (totalEl) totalEl.textContent = total.toFixed(2);
    }
    
    // Panggil updateSummary() saat DOM dimuat
    updateSummary(); 


    // --- 3. SCRIPT ORDER PAGE (CLICK Events: +, -, Add To Cart) ---
    document.addEventListener('click', (e) => {
        // +
        if (e.target.matches('.inc')) {
            const input = e.target.closest('.qty-control').querySelector('.qty-input');
            input.value = parseInt(input.value || 0) + 1;
            updateSummary();
        }

        // -
        if (e.target.matches('.dec')) {
            const input = e.target.closest('.qty-control').querySelector('.qty-input');
            input.value = Math.max(0, parseInt(input.value || 0) - 1);
            updateSummary();
        }

        // Visual Add To Cart
        if (e.target.matches('.add-to-cart')) {
            e.target.textContent = 'Added';
            e.target.disabled = true;

            setTimeout(() => {
                e.target.textContent = 'Tambah';
                e.target.disabled = false;
            }, 1000);

            updateSummary();
        }
    });


    // --- 4. SCRIPT ORDER PAGE (CHANGE Events: Size, Qty Input) ---
    document.addEventListener('change', (e) => {
        if (e.target.matches('.qty-input') || e.target.matches('.size-select')) {
            updateSummary();
        }

        // Update hidden input
        if (e.target.matches('.size-select')) {
            const sel = e.target;
            const multiplier = sel.options[sel.selectedIndex].dataset.multiplier || 1;

            const form = sel.closest('.order-item').querySelector('form');

            if (form) {
                form.querySelector('.multiplier-input').value = multiplier;
                form.querySelector('.size-input').value = sel.value;
            }
        }
    });


    // --- 5. HERO SECTION SLIDER (KODE BARU UNTUK SLIDING IMAGE) ---
    const sliderContainer = document.getElementById('slider-container');
    
    if (sliderContainer) { // Gunakan pengecekan di dalam DOMContentLoaded

        const prevBtn = document.getElementById('prev-btn');
        const nextBtn = document.getElementById('next-btn');
        const slides = sliderContainer.children;
        const totalSlides = slides.length;
        let currentIndex = 0;

        // Fungsi untuk menggeser slider
        function updateSlider() {
            const offset = -currentIndex * 100;
            sliderContainer.style.transform = `translateX(${offset}%)`;
        }

        // Navigasi ke slide berikutnya
        nextBtn.addEventListener('click', () => {
            currentIndex = (currentIndex === totalSlides - 1) ? 0 : currentIndex + 1;
            updateSlider();
        });

        // Navigasi ke slide sebelumnya
        prevBtn.addEventListener('click', () => {
            currentIndex = (currentIndex === 0) ? totalSlides - 1 : currentIndex - 1;
            updateSlider();
        });

        // Otomatis geser setiap 5 detik
        setInterval(() => {
            currentIndex = (currentIndex === totalSlides - 1) ? 0 : currentIndex + 1;
            updateSlider();
        }, 5000); 
    }
});