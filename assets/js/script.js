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