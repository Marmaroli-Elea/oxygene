// ===== Étape paiement : carte 3D + validation, sans jamais envoyer le numéro =====
const formPaiement = document.getElementById('form-paiement');
if (formPaiement) {
  const numero = document.getElementById('carte-numero');
  const exp = document.getElementById('carte-exp');
  const cvc = document.getElementById('carte-cvc');
  const titulaire = formPaiement.querySelector('[name="titulaire"]');
  const carte = document.getElementById('carte3d');
  const erreur = document.getElementById('erreur-carte');

  numero.addEventListener('input', () => {
    numero.value = numero.value.replace(/\D/g, '').slice(0, 16).replace(/(\d{4})(?=\d)/g, '$1 ');
    document.getElementById('apercu-numero').textContent = numero.value || '•••• •••• •••• ••••';
  });
  exp.addEventListener('input', () => {
    const d = exp.value.replace(/\D/g, '').slice(0, 4);
    exp.value = d.length > 2 ? d.slice(0, 2) + '/' + d.slice(2) : d;
    document.getElementById('apercu-exp').textContent = exp.value || 'MM/AA';
  });
  cvc.addEventListener('input', () => {
    cvc.value = cvc.value.replace(/\D/g, '').slice(0, 4);
    document.getElementById('apercu-cvc').textContent = '•'.repeat(cvc.value.length) || '•••';
  });
  titulaire.addEventListener('input', () => {
    document.getElementById('apercu-nom').textContent = titulaire.value.toUpperCase() || 'NOM DU TITULAIRE';
  });
  // La carte se retourne quand on tape le cryptogramme
  cvc.addEventListener('focus', () => carte.classList.add('is-retournee'));
  cvc.addEventListener('blur', () => carte.classList.remove('is-retournee'));

  formPaiement.addEventListener('submit', (e) => {
    const chiffres = numero.value.replace(/\s/g, '');
    const okExp = /^(0[1-9]|1[0-2])\/\d{2}$/.test(exp.value);
    if (chiffres.length !== 16 || !okExp || !/^\d{3,4}$/.test(cvc.value)) {
      e.preventDefault();
      erreur.textContent = 'Vérifiez le numéro (16 chiffres), la date (MM/AA) et le cryptogramme.';
      return;
    }
    document.getElementById('derniers-chiffres').value = chiffres.slice(-4);
  });
}

// ===== Étape vérification : fenêtre de validation du paiement =====
const formVerif = document.getElementById('form-verif');
if (formVerif) {
  const modale = document.getElementById('modale-paiement');
  let confirme = false;

  formVerif.addEventListener('submit', (e) => {
    if (confirme) return;
    if (!formVerif.querySelector('[name="cgv"]').checked) return; // le serveur affichera l'erreur
    e.preventDefault();
    modale.showModal();
  });
  document.getElementById('annuler-paiement').addEventListener('click', () => modale.close());
  document.getElementById('confirmer-paiement').addEventListener('click', () => {
    confirme = true;
    document.getElementById('paiement-en-cours').hidden = false;
    setTimeout(() => formVerif.requestSubmit(), 1500); // simule l'attente de la banque
  });
}