/* ============================================================
   APP.JS — Ma liste de tâches
   ============================================================ */

// Référence vers les champs et éléments HTML.
const champ = document.getElementById('champTache');
const bouton = document.getElementById('btnAjouter');
const liste = document.getElementById('listeTaches');


const CLE_STOCKAGE = 'taches';
let taches = [];

/* ============================================================
   2. FONCTIONS
   ============================================================ */

// Sauvegarde toutes les tâches dans le localStorage au format JSON.
function sauvegarderTaches() {
   localStorage.setItem(CLE_STOCKAGE, JSON.stringify(taches));
}

// Charge les tâches enregistrées, ou retourne un tableau vide si aucune n'existe.
function chargerTaches() {
    const donnees = localStorage.getItem(CLE_STOCKAGE);
    return donnees ? JSON.parse(donnees) : [];
}

// Reconstruit entièrement la liste <ul> à partir du tableau « taches ».
function afficherTaches() {
    // Supprime tous les éléments actuellement affichés dans la liste.
    liste.innerHTML = '';

    // Parcourt chaque tâche pour créer son élément HTML.
    for (const tache of taches) {
        const li = document.createElement('li');

        // Affiche le texte de la tâche dans l'élément <li>.
        li.textContent = tache.texte;

        // Ajoute une classe CSS si la tâche est terminée.
        if (tache.fait) {
            li.classList.add('termine');
         }

        // Inverse l'état terminé/non terminé lorsqu'on clique sur la tâche.
        li.addEventListener('click', () => {
            tache.fait = !tache.fait;
            sauvegarderTaches();
            afficherTaches();
        });

        // Ajoute l'élément créé à la liste HTML.
        liste.appendChild(li);
    }
}

// Ajoute une nouvelle tâche à partir du texte saisi par l'utilisateur.
function ajouterTache() {
    const texte = champ.value.trim();

    if (texte === '') {
        alert('Veuillez entrer une tâche.');
        return;
    }

    // Ajoute la nouvelle tâche au tableau avec l'état « non terminée ».
    taches.push({ texte, fait: false });
    sauvegarderTaches();
    afficherTaches();
    champ.value = '';
}

/* ============================================================
   3. ÉCOUTEURS D'ÉVÉNEMENTS
   ============================================================ */

bouton.addEventListener('click', ajouterTache);
taches = chargerTaches();
afficherTaches();