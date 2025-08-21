export const header = () => {
    const header = document.querySelector('header');
    const hamburguer = document.querySelector('.hamburger');
    const links = document.querySelectorAll('.menu-item')
    if(hamburguer){
        hamburguer.addEventListener('click', () => {
            hamburguer.classList.toggle('is-active');
            header.classList.toggle('active');
        })
    }

    if(links.length > 0){
        links.forEach(link => {
            link.addEventListener('click', () => {
                header.classList.remove('active')
            })
        });
    }

    if(header){
        window.addEventListener('scroll', () => {
            let y = window.scrollY
            if(y > 0){
                header.classList.add('scroll')
            }else{
                header.classList.remove('scroll')
            }
        })


    }
}