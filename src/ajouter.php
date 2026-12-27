<?php
require_once 'db.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Récupération des données
    $intitule = trim($_POST['intitule'] ?? '');
    $descri_ption = trim($_POST['descri_ption'] ?? '');
    $categorie_id = $_POST['categorie_id'] ?? '';
    $formateur_id = $_POST['formateur_id'] ?? '';
    $niveau = $_POST['niveau'] ?? '';
    $duree = $_POST['duree'] ?? '';
    $prix = $_POST['prix'] ?? '';
    $date_debut = $_POST['date_debut'] ?? '';
    $places = $_POST['places'] ?? '';
    $imagee = trim($_POST['imagee'] ?? '');
    $statut = $_POST['statut'] ?? '';

    // Vérifier les champs vides
    if ($intitule === '') {
        $errors[] = "L'intitulé est obligatoire.";
    }

    if ($descri_ption === '') {
        $errors[] = "La description est obligatoire.";
    }

    if ($categorie_id === '' ||
        filter_var($categorie_id, FILTER_VALIDATE_INT) === false ||
        (int)$categorie_id <= 0) {
        $errors[] = "La catégorie doit être un entier valide.";
    }

    if ($formateur_id === '' ||
        filter_var($formateur_id, FILTER_VALIDATE_INT) === false ||
        (int)$formateur_id <= 0) {
        $errors[] = "Le formateur doit être un entier valide.";
    }

    if ($niveau === '') {
        $errors[] = "Le niveau est obligatoire.";
    }

    if ($duree === '' ||
        filter_var($duree, FILTER_VALIDATE_INT) === false ||
        (int)$duree <= 0) {
        $errors[] = "La durée doit être un entier supérieur à 0.";
    }

    if ($prix === '' || !is_numeric($prix) || $prix < 0) {
        $errors[] = "Le prix doit être un nombre positif ou nul.";
    }

    if ($date_debut === '') {
        $errors[] = "La date est obligatoire.";
    }

    if ($places === '' ||
        filter_var($places, FILTER_VALIDATE_INT) === false ||
        (int)$places <= 0) {
        $errors[] = "Les places doivent être un entier supérieur à 0.";
    }

    if ($imagee === '' || !filter_var($imagee, FILTER_VALIDATE_URL)) {
        $errors[] = "L'URL de l'image est invalide.";
    }

    if ($statut === '') {
        $errors[] = "Le statut est obligatoire.";
    }

    // Vérifier les valeurs autorisées
    if (!in_array($niveau, ['Debutant', 'Intermédiaire', 'Avance'], true)) {
        $errors[] = "Niveau invalide.";
    }

    if (!in_array($statut, ['Disponible', 'Complet', 'Annule'], true)) {
        $errors[] = "Statut invalide.";
    }

    // INSERT seulement si aucune erreur
    if (empty($errors)) {

        $sql = "INSERT INTO formations
        (intitule, descri_ption, categorie_id, formateur_id,
        niveau, duree, prix, date_debut, places, imagee, statut)
        VALUES
        (:intitule, :descri_ption, :categorie, :formateur,
        :niveau, :duree, :prix, :date_debut, :places, :imagee, :statut)";

        $form = $connect->prepare($sql);

        $form->execute([
            ':intitule' => $intitule,
            ':descri_ption' => $descri_ption,
            ':categorie' => $categorie_id,
            ':formateur' => $formateur_id,
            ':niveau' => $niveau,
            ':duree' => $duree,
            ':prix' => $prix,
            ':date_debut' => $date_debut,
            ':places' => $places,
            ':imagee' => $imagee,
            ':statut' => $statut
        ]);

        header("Location: index.php?ajout=success#formations");
        exit;
    }
}
?>






<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SkillHub - Ajouter une formation</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-50 min-h-screen flex flex-col">

    <!-- HEADER -->
    <header class="bg-white shadow-sm border-b">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">

            <a href="index.php" class="text-2xl font-bold text-blue-600">
                Skill<span class="text-gray-900">Hub</span>
            </a>

            <nav class="hidden md:flex items-center gap-8">
                <a href="index.php" class="text-gray-600 hover:text-blue-600">
                    Accueil
                </a>

                <a href="index.php#formations" class="text-gray-600 hover:text-blue-600">
                    Formations
                </a>

                <a href="index.php#ajouter" class="text-blue-600 font-semibold">
                    Ajouter une formation
                </a>
            </nav>

            <a href="index.php"
               class="bg-blue-600 text-white px-5 py-2 rounded-xl hover:bg-blue-700 transition">
                Retour
            </a>

        </div>
    </header>


    <!-- MAIN -->
    <main class="flex-1">

        <div class="max-w-5xl mx-auto px-4 py-10">

        

        <section id="ajouter"
                         class="bg-white p-6 md:p-8 rounded-2xl shadow-sm border">

                    <h2 class="text-2xl font-bold text-gray-900">
                        Ajouter une formation
                    </h2>

                    <p class="text-gray-500 mt-2 mb-8">
                        Veuillez remplir les informations ci-dessous.
                    </p>

                    <form action="ajouter.php" method="POST"
                          class="grid grid-cols-1 md:grid-cols-2 gap-5">

                        <div>
                            <label class="block text-sm font-semibold mb-2">Intitulé *</label>
                            <input type="text" name="intitule" required
                                   placeholder="Nom de la formation"
                                   class="w-full border rounded-xl p-3">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold mb-2">Catégorie *</label>
                            <select name="categorie_id" required
                                    class="w-full border rounded-xl p-3">
                                <option value="1">Développement Web</option>
                                <option value="2">Design</option>
                                <option value="3">Marketing Digital</option>
                                <option value="4">Data</option>
                                <option value="5">Management</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold mb-2">Nom du formateur *</label>
                            <select name="formateur_id" required
                                    class="w-full border rounded-xl p-3">
                                <option value="1">Ahmed Benali</option>
                                <option value="2">Sara El Amrani</option>
                                <option value="3">Youssef Karim</option>
                                <option value="4">Nadia Fassi</option>
                                <option value="5">Omar Tazi</option>
                                <option value="6">Salma Idrissi</option>
                                <option value="7">Mehdi Alaoui</option>
                                <option value="8">Karim Bennis</option>
                                <option value="9">Lina Chraibi</option>
                                <option value="10">Amine Haddad</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold mb-2">Niveau *</label>
                            <select name="niveau" required
                                    class="w-full border rounded-xl p-3">
                                <option value="Debutant">Débutant</option>
                                <option value="Intermédiaire">Intermédiaire</option>
                                <option value="Avance">Avancé</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold mb-2">Durée (heures) *</label>
                            <input type="number" name="duree" min="1" required
                                   class="w-full border rounded-xl p-3">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold mb-2">Prix (DH) *</label>
                            <input type="number" name="prix" min="0" required
                                   class="w-full border rounded-xl p-3">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold mb-2">Date de début *</label>
                            <input type="date" name="date_debut" required
                                   class="w-full border rounded-xl p-3">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold mb-2">Nombre de places *</label>
                            <input type="number" name="places" min="1" required
                                   class="w-full border rounded-xl p-3">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold mb-2">URL de l'image *</label>
                            <input type="url" name="imagee" required
                                   placeholder="https://exemple.com/image.jpg"
                                   class="w-full border rounded-xl p-3">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold mb-2">Statut *</label>
                            <select name="statut" required
                                    class="w-full border rounded-xl p-3">
                                <option>Disponible</option>
                                <option>Complet</option>
                                <option>Annulé</option>
                            </select>
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-semibold mb-2">Description *</label>
                            <textarea name="descri_ption" rows="4" required
                                      placeholder="Description de la formation..."
                                      class="w-full border rounded-xl p-3"></textarea>
                        </div>

                        <div class="md:col-span-2 flex justify-end gap-3">
                            <?php if (!empty($errors)): ?>
                                <div class="bg-red-100 text-red-700 p-4 rounded-xl mb-6">
                                    <ul class="list-disc pl-5">
                                        <?php foreach ($errors as $error): ?>
                                            <li>
                                                <?= htmlspecialchars($error) ?>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            <?php endif; ?>

                            <button type="reset"
                                    class="px-6 py-3 border rounded-xl hover:bg-gray-50">
                                Réinitialiser
                            </button>

                            <button type="submit"
                                    class="px-6 py-3 bg-blue-600 text-white rounded-xl hover:bg-blue-700">
                                Enregistrer la formation
                            </button>

                        </div>

                    </form>
    </section>
       

    </main>


    <!-- FOOTER -->
    <footer class="bg-gray-900 text-white mt-auto">

        <div class="max-w-7xl mx-auto px-6 py-10">

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

                <div>
                    <h2 class="text-2xl font-bold text-blue-400">
                        SkillHub
                    </h2>

                    <p class="text-gray-400 mt-3 text-sm leading-6">
                        Développez vos compétences et construisez
                        votre avenir grâce à nos formations professionnelles.
                    </p>
                </div>

                <div>
                    <h3 class="font-semibold text-lg mb-3">
                        Navigation
                    </h3>

                    <ul class="space-y-2 text-gray-400 text-sm">
                        <li><a href="index.php" class="hover:text-blue-400">Accueil</a></li>
                        <li><a href="index.php#formations" class="hover:text-blue-400">Formations</a></li>
                        <li><a href="index.php#ajouter" class="hover:text-blue-400">Ajouter une formation</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="font-semibold text-lg mb-3">
                        Contact
                    </h3>

                    <p class="text-gray-400 text-sm">
                        Email : contact@skillhub.com
                    </p>

                    <p class="text-gray-400 text-sm mt-2">
                        Plateforme de formation professionnelle
                    </p>
                </div>

            </div>

            <div class="border-t border-gray-700 mt-8 pt-6 text-center">
                <p class="text-gray-400 text-sm">
                    &copy; 2026 SkillHub. Tous droits réservés.
                </p>
            </div>

        </div>

    </footer>

</body>
</html>

