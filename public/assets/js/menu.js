const burger = document.querySelector('.nav__burger');
const menu = document.getElementById('nav-liens');

if (burger && menu) {
  function basculer(ouvrir) {
    document.body.classList.toggle('menu-ouvert', ouvrir);
    burger.setAttribute('aria-expanded', ouvrir);
    burger.setAttribute('aria-label', ouvrir ? 'Fermer le menu' : 'Ouvrir le menu');
  }

  burger.addEventListener('click', () => basculer(!document.body.classList.contains('menu-ouvert')));

  // Fermer quand on clique un lien, quand on appuie sur Échap, ou quand on repasse en grand écran
  menu.addEventListener('click', (e) => { if (e.target.closest('a')) basculer(false); });
  document.addEventListener('keydown', (e) => { if (e.key === 'Escape') basculer(false); });
  window.matchMedia('(min-width: 901px)').addEventListener('change', (e) => { if (e.matches) basculer(false); });
}