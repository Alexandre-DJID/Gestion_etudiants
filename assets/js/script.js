// 1. Sélection du formulaire par son ID
const form = document.getElementById('formAjout');

// 2. Écoute de l'événement "submit" (soumission)
form.addEventListener('submit', function(event) {
    
    // 3. Récupération des balises d'entrée
    const inputNom = document.getElementById('nom');
    const inputPrenom = document.getElementById('prenom');

    // 4. Extraction et nettoyage des valeurs
    const nom = inputNom.value.trim();
    const prenom = inputPrenom.value.trim();

    // 5. Test de validation
    if (nom === "" || prenom === "") {
        
        // 6. Blocage de l'envoi
        event.preventDefault();

        // 7. Message d'alerte
        alert("Attention : Le nom et le prénom doivent être remplis !");
    }
});

// 1. Sélection de tous les boutons ayant la classe 'btn-delete'
const boutonsSupprimer = document.querySelectorAll('.btn-delete');

// 2. On parcourt chaque bouton trouvé
boutonsSupprimer.forEach(bouton => {
    
    // 3. On écoute le clic sur le bouton
    bouton.addEventListener('click', function(evenement) {
        
        // 4. Boîte de dialogue de confirmation
        const confirmation = confirm("Êtes-vous sûr de vouloir supprimer cet étudiant ?");
        
        // 5. Si l'utilisateur clique sur 'Annuler'
        if (confirmation === false) {
            // 6. On bloque l'action par défaut (qui est de suivre le lien)
            evenement.preventDefault();
        }
    });
});