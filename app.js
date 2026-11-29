/* ============================================================
   APP.JS — Ma liste de tâches
   ============================================================ */

const champ = document.getElementById('champTache');   // le champ de saisie
const bouton = document.getElementById('btnAjouter'); // le bouton « Ajouter »
const liste = document.getElementById('listeTaches');  // la liste <ul>


const CLE_STOCKAGE = 'taches';   // la clé utilisée dans localStorage (constante)
let taches = [];

/* ============================================================
   2. FONCTIONS
   ============================================================ */
// Sauvegarde le tableau dans localStorage
function sauvegarderTaches() {
   localStorage.setItem(CLE_STOCKAGE, JSON.stringify(taches));
}

// Charge les tâches sauvegardées (ou [] s'il n'y en a pas)
function chargerTaches() {
    const donnees = localStorage.getItem(CLE_STOCKAGE);
    return donnees ? JSON.parse(donnees) : [];
}

// Reconstruit toute la liste <ul> à partir du tableau `taches`
function afficherTaches() {
    liste.innerHTML = '';        // vide la liste
    for (const tache of taches) {
        // crée un <li> avec tache.textContent
        const li = document.createElement('li');
         li.textContent = tache;
        // attache le clic pour basculer 'termine'
        li.addEventListener('click', () => {
            li.classList.toggle('termine');
        });
        // liste.appendChild(li)
        liste.appendChild(li);
    }
}

function ajouterTache() {
   const texte = champ.value.trim();
    if (texte === '') {
        alert('Veuillez entrer une tâche.');
        return;
    }
    taches.push(texte);          // 1. ajouter au tableau
    sauvegarderTaches();         // 2. sauvegarder
    afficherTaches();            // 3. reconstruire l'affichage
    champ.value = '';

}

/* ============================================================
   3. ÉCOUTEURS D'ÉVÉNEMENTS
   ============================================================ */

bouton.addEventListener('click', ajouterTache);

taches = chargerTaches();   // charge les tâches sauvegardées
afficherTaches();