// Smooth scroll
document.querySelectorAll("nav a").forEach(link => {
    link.addEventListener("click", e => {
        e.preventDefault();
        document.querySelector(link.getAttribute("href")).scrollIntoView({
            behavior: "smooth"
        });
    });
});

// ======================
// SEARCH FUNCTIONALITY
// ======================
const searchIcon = document.getElementById('search-icon');
const searchBox  = document.getElementById('search-box');

// Toggle search
searchIcon.addEventListener('click', function (e) {
    e.stopPropagation();
    searchBox.classList.toggle('active');

    if (searchBox.classList.contains('active')) {
        searchBox.focus();
    } else {
        searchBox.blur();
    }
});

// Press enter to search
searchBox.addEventListener('keydown', function (e) {
    if (e.key === 'Enter') {
        const q = searchBox.value.trim();
        if (q.length) {
            console.log("Mencari:", q);
        }
    }
});

// Click outside closes search
document.addEventListener('click', function (e) {
    const inside = e.target === searchBox || e.target === searchIcon;
    if (!inside && searchBox.classList.contains('active')) {
        searchBox.classList.remove('active');
    }
});

// ======================
// SWIPER
// ======================
var testiSwiper = new Swiper(".testiSwiper", {
    slidesPerView: 1,
    spaceBetween: 20,
    loop: true,
    navigation: {
        nextEl: ".testi-next",
        prevEl: ".testi-prev",
    },
    pagination: {
        el: ".testiSwiper .swiper-pagination",
        clickable: true,
    },
});

var katalogSwiper = new Swiper(".katalogSwiper", {
    slidesPerView: 4,
    spaceBetween: 20,
    loop: true,
    navigation: {
        nextEl: ".slider-next",
        prevEl: ".slider-prev",
    },
    pagination: {
        el: ".katalogSwiper .swiper-pagination",
        clickable: true,
    },
    breakpoints: {
        320: { slidesPerView: 1 },
        640: { slidesPerView: 2 },
        768: { slidesPerView: 3 },
        1024: { slidesPerView: 4 },
    }
});
