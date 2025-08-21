window.addEventListener('DOMContentLoaded', () => {


  // const projects = new Splide('.splide-projects', {
  //   type      : 'loop',
  //   perPage   : 3.5,
  //   arrows    : false,
  //   pagination: false,
  //   gap       : 20,
  //   focus     : 'center',
  //   autoplay  : true,
  //   interval  : 0,       // Inicia inmediatamente
  //   speed     : 30000,   // Transición suave (30 seg)
  //   pauseOnHover: false,
  //   pauseOnFocus: false,
  //   breakpoints: {
  //     1240: {
  //       perPage: 2.5,
  //     },
  //     1024: {
  //       perPage: 1.5,
  //     },
  //     600: {
  //       perPage: 1,
  //     },
  //   }
  // });
  
  // projects.mount();
  const swiper = new Swiper('.swiper-projects', {
    spaceBetween: 20,
    loop: true,
    speed: 10000,
    autoplay: {
      delay: 0,
      disableOnInteraction: false, // importante: NO lo desactiva permanentemente
      pauseOnMouseEnter: true,
    },
    freeMode: {
      enabled: true,
      momentum: true,
      momentumRatio: 0.2,
      sticky: false,
    },
    grabCursor: true,
    breakpoints: {
      600: {
        slidesPerView: 1,
      },
      1024: {
        slidesPerView: 1.5,
      },
      1240: {
        slidesPerView: 3.5,
      },
    },
  });
  
  // Pausar autoplay al hacer drag o touch
  swiper.el.addEventListener('touchstart', () => {
    swiper.autoplay.stop();
  });
  swiper.el.addEventListener('mousedown', () => {
    swiper.autoplay.stop();
  });
  
  // Reiniciar autoplay luego de 3 segundos sin interacción
  let autoplayTimeout;
  ['touchend', 'mouseup'].forEach(event => {
    swiper.el.addEventListener(event, () => {
      clearTimeout(autoplayTimeout);
      autoplayTimeout = setTimeout(() => {
        swiper.autoplay.start();
      }, 3000); // 3 segundos
    });
  });
  
})