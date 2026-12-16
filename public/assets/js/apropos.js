// Carrousel des témoignages
const temoignages = document.querySelector('[data-temoignages]');
if (temoignages) {
  const cartes = temoignages.querySelectorAll('.temoignage');
  const compteur = temoignages.querySelector('[data-compteur]');
  let actuel = 0;

  function afficher(index) {
    cartes[actuel].classList.remove('is-actif');
    actuel = (index + cartes.length) % cartes.length; // boucle : après la 3e on revient à la 1re
    cartes[actuel].classList.add('is-actif');
    compteur.textContent = `${actuel + 1} / ${cartes.length}`;
  }

  temoignages.querySelector('[data-prec]').addEventListener('click', () => afficher(actuel - 1));
  temoignages.querySelector('[data-suiv]').addEventListener('click', () => afficher(actuel + 1));
}

// Frise : la molette fait défiler horizontalement, puis rend la main à la page en bout de frise
const piste = document.querySelector('[data-piste]');
if (piste) {
  piste.addEventListener('wheel', (e) => {
    const delta = e.deltaMode === 1 ? e.deltaY * 40 : e.deltaY;
    const auDebut = piste.scrollLeft <= 0;
    const aLaFin = piste.scrollLeft + piste.clientWidth >= piste.scrollWidth - 1;
    if ((delta > 0 && !aLaFin) || (delta < 0 && !auDebut)) {
      e.preventDefault();
      piste.scrollLeft += delta;
    }
  }, { passive: false });
}