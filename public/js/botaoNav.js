const botao = document.querySelector('#btn-nav');
const navbar = document.querySelector('.navbar');

botao.addEventListener('click', () => {
    navbar.classList.toggle('active');
    botao.classList.toggle('active');
});