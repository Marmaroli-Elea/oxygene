// ----- Galerie : vues + changement de couleur -----
const galerie = document.querySelector('[data-galerie]');
if (galerie) {
  const images = JSON.parse(galerie.dataset.galerie || '{}');
  const photo = document.getElementById('produit-photo');
  const attente = document.getElementById('produit-vue');
  const vues = document.getElementById('produit-vues');

  function montrer(src, alt) {
    if (!src) {
      photo.hidden = true;
      attente.hidden = false;
      return;
    }
    attente.hidden = true;
    photo.hidden = false;
    if (photo.getAttribute('src') === src) return;
    photo.style.opacity = 0; // fondu entre deux photos
    photo.onload = () => { photo.style.opacity = 1; };
    photo.src = src;
    photo.alt = alt;
  }

  function activer(bouton) {
    vues.querySelectorAll('.pastille').forEach((b) => {
      b.classList.toggle('is-active', b === bouton);
      b.setAttribute('aria-pressed', b === bouton);
    });
    montrer(bouton.dataset.src, bouton.dataset.alt);
  }

  function afficherCouleur(couleur) {
    const liste = images[couleur] || [];
    vues.innerHTML = '';
    liste.forEach((img) => {
      const bouton = document.createElement('button');
      bouton.type = 'button';
      bouton.className = 'pastille';
      bouton.textContent = img.vue;
      bouton.dataset.src = img.src;
      bouton.dataset.alt = img.alt;
      vues.appendChild(bouton);
    });
    if (liste.length) activer(vues.firstElementChild);
    else montrer('', '');
  }

  // Un seul écouteur pour tous les boutons de vue, même ceux recréés plus tard
  vues.addEventListener('click', (e) => {
    const bouton = e.target.closest('.pastille');
    if (bouton) activer(bouton);
  });

  document.querySelectorAll('input[name="couleur"]').forEach((radio) => {
    radio.addEventListener('change', () => afficherCouleur(radio.value));
  });

  // Au chargement : on cale la galerie sur la couleur cochée
  // (le navigateur peut garder une autre couleur cochée après un F5)
  const coche = document.querySelector('input[name="couleur"]:checked');
  if (coche) afficherCouleur(coche.value);
}

// ----- Quantité − / + -----
const qte = document.getElementById('qte');
const moins = document.getElementById('qte-moins');
const plus = document.getElementById('qte-plus');
if (qte && moins && plus) {
  const changer = (pas) => {
    qte.value = Math.min(9, Math.max(1, Number(qte.value) + pas));
  };
  moins.addEventListener('click', () => changer(-1));
  plus.addEventListener('click', () => changer(1));
}