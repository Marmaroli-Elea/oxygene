const vues = document.querySelectorAll('.produit__vues .pastille');
const image = document.getElementById('produit-image');
const libelle = document.getElementById('produit-vue');

vues.forEach((bouton) => {
  bouton.addEventListener('click', () => {
    vues.forEach((b) => {
      b.classList.remove('is-active');
      b.setAttribute('aria-pressed', 'false');
    });
    bouton.classList.add('is-active');
    bouton.setAttribute('aria-pressed', 'true');

    if (bouton.dataset.src) {
      image.style.backgroundImage = `url(${bouton.dataset.src})`;
      libelle.hidden = true;
    } else {
      libelle.textContent = bouton.textContent;
    }

    // petite animation de transition
    image.animate(
      [{ opacity: 0.4, transform: 'scale(0.97)' }, { opacity: 1, transform: 'scale(1)' }],
      { duration: 400, easing: 'ease-out' }
    );
  });
});

const qte = document.getElementById('qte');
if (qte) {
  const changer = (delta) => {
    const valeur = Math.min(9, Math.max(1, Number(qte.value) + delta));
    qte.value = valeur;
  };
  document.getElementById('qte-moins').addEventListener('click', () => changer(-1));
  document.getElementById('qte-plus').addEventListener('click', () => changer(1));
}