/*const tache = {
    titre: 'Apprendre JS',
    fait: false,
    marquerFait() {          // ← une méthode !
        this.fait = true;
    }
};

tache.marquerFait();
console.log(tache.fait);     // true
*/


const profil = { nom: 'Orochi', age: 23 , metier: 'DevWeb' };

// Object.entries transforme l'objet en tableau de paires [clé, valeur]
for (const [cle, valeur] of Object.entries(profil)) {
    console.log(cle, valeur);   // nom Orochi / age 23 / metier DevWeb
}

// Sauvegarder : on ne peut stocker QUE du texte
localStorage.setItem('taches', JSON.stringify(monTableau));

// Relire
const donnees = JSON.parse(localStorage.getItem('taches'));
// - JSON.stringify(tableau) → transforme le tableau en texte
// - JSON.parse(texte) → retransforme le texte en tableau