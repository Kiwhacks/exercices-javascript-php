const formulaires = document.querySelectorAll('form');

formulaires.forEach((formulaire) => {
  const champ = formulaire.querySelector('input[name="prenom"]');
  if (!champ) return;

  const apercu = formulaire.querySelector('.apercu');
  const titre = formulaire.closest('section').querySelector('h2').textContent;
  champ.addEventListener('input', () => {
    const prenom = champ.value.trim();
    champ.setCustomValidity('');
    apercu.textContent = prenom ? titre + ' · Réservation pour ' + prenom : '';
  });

  formulaire.addEventListener('submit', (event) => {
    if (event.submitter?.value !== 'annuler' && champ.value.trim() === '') {
      event.preventDefault();
      champ.setCustomValidity('Saisissez votre prénom.');
      champ.reportValidity();
    }
  });
});
