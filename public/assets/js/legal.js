// Allume dans le sommaire le lien de la section en cours de lecture
const liens = document.querySelectorAll('[data-lien]');
const observateur = new IntersectionObserver((entrees) => {
  entrees.forEach((entree) => {
    if (!entree.isIntersecting) return;
    liens.forEach((lien) => {
      lien.classList.toggle('is-actif', lien.dataset.lien === entree.target.id);
    });
  });
}, { rootMargin: '-30% 0px -60% 0px' });

document.querySelectorAll('.legal__carte').forEach((section) => observateur.observe(section));