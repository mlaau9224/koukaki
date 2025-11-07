const observer = new IntersectionObserver(entries => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      entry.target.classList.add('title-section');
    }
  });
});

const titles = document.querySelectorAll('.title');

titles.forEach((element) => observer.observe(element));

// Fallback
const video = document.querySelector('.banner video');
video.addEventListener('loadeddata', () => {
    setTimeout(() => {
        video.classList.add('video-ready');
    }, 2000);
});

// Parallaxe Logo
const banner = document.querySelector('.banner');
const logo = document.querySelector('.logo-wrapper');

window.addEventListener('scroll', () => {
    const bannerTop = banner.getBoundingClientRect().top;
    const bannerHeight = banner.offsetHeight;
    const logoHeight = logo.offsetHeight;

    let percent = -bannerTop / (bannerHeight / 2);
    percent = Math.max(0, Math.min(1, percent));

    const maxTranslate = (bannerHeight - logoHeight) / 2;
    const translateY = percent * maxTranslate;

    logo.style.transform = `translateY(${translateY}px)`;
}); 

// SwiperJS
var swiper = new Swiper(".mySwiper", {
      effect: "coverflow",
      grabCursor: true,
      centeredSlides: true,
      slidesPerView: "auto",
      coverflowEffect: {
        rotate: 50,
        stretch: 0,
        depth: 100,
        modifier: 1,
        slideShadows: false
    },
});

// Parallaxe Nuages
const place = document.querySelector('#place');
const maxShift = 300;

window.addEventListener('scroll', () => {
    const rect = place.getBoundingClientRect();
    const windowHeight = window.innerHeight;

    if(rect.top < windowHeight && rect.bottom > 0){
        let progress = 1 - rect.top / windowHeight;
        progress = Math.max(0, Math.min(1, progress));

        const shift = -progress * maxShift;
        place.style.setProperty('--cloud-shift', `${shift}px`);
    }
    else{
        place.style.setProperty('--cloud-shift', `0px`);
    }
}); 

// Menu burger
const toggleBtn = document.querySelector('.menu-toggle');
const menu = document.querySelector('#primary-menu');
const menuLinks = menu.querySelectorAll('ul a[href^="#"]');

toggleBtn.addEventListener('click', () => {
    menu.classList.toggle('active');
    toggleBtn.classList.toggle('active');
});

menuLinks.forEach(link => {
    link.addEventListener('click', () =>  {
        menu.classList.remove('active');
        toggleBtn.classList.remove('active');
    });
});