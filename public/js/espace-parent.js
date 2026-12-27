const afficher = document.getElementById('afficher-mot-de-passe');
const password = document.getElementById('password');
if (afficher && password) {
    afficher.addEventListener('change', () => {
        password.type = afficher.checked ? 'text' : 'password';
    });
}

// Filtres : affiche les éléments [data-item] qui respectent tous les champs [data-filtre].
const champs = document.querySelectorAll('[data-filtre]');
const enfant = document.getElementById('f-eleve');
const id = new URLSearchParams(window.location.search).get('eleve');
if (enfant && id && Array.from(enfant.options).some(option => option.value === id)) {
    enfant.value = id;
}
function filtrer() {
    document.querySelectorAll('[data-moyenne]').forEach(carte => {
        carte.hidden = Boolean(enfant?.value && carte.dataset.moyenne !== enfant.value);
    });
    let visibles = 0;
    const items = document.querySelectorAll('[data-item]');
    items.forEach((item) => {
        const ok = [...champs].every((champ) => {
            const valeur = champ.value.trim();
            if (!valeur) return true;
            if (champ.dataset.filtre === 'q') {
                return item.textContent.toLowerCase().includes(valeur.toLowerCase());
            }
            return item.dataset[champ.dataset.filtre] === valeur;
        });
        item.hidden = !ok;
        if (ok) visibles++;
    });
    const aucun = document.getElementById('aucun');
    if (aucun) aucun.hidden = visibles > 0 || items.length === 0;
}
champs.forEach((champ) => champ.addEventListener('input', filtrer));

filtrer();

// Compteur de caractères du message.
const zone = document.querySelector('[data-compteur]');
if (zone) {
    const compter = () => {
        document.getElementById('compteur').textContent = `${zone.value.length} / ${zone.maxLength} caractères`;
    };
    zone.addEventListener('input', compter);
    compter();
}
