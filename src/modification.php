<?php
require_once 'db.php';

// 1. Enregistrer les modifications
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['enregistrer'])) {

    $id = (int) $_POST['id'];

    $sql = "UPDATE formations SET
        intitule = :intitule,
        descri_ption = :description,
        categorie_id = :categorie,
        formateur_id = :formateur,
        niveau = :niveau,
        duree = :duree,
        prix = :prix,
        date_debut = :date_debut,
        places = :places,
        imagee = :imagee,
        statut = :statut
        WHERE id = :id";

    $stmt = $connect->prepare($sql);

    $stmt->execute([
        ':intitule' => $_POST['intitule'],
        ':description' => $_POST['descri_ption'],
        ':categorie' => $_POST['categorie_id'],
        ':formateur' => $_POST['formateur_id'],
        ':niveau' => $_POST['niveau'],
        ':duree' => $_POST['duree'],
        ':prix' => $_POST['prix'],
        ':date_debut' => $_POST['date_debut'],
        ':places' => $_POST['places'],
        ':imagee' => $_POST['imagee'],
        ':statut' => $_POST['statut'],
        ':id' => $id
    ]);

    header('Location: index.php?modifie=success#formations');
    exit;
}

// 2. Récupérer l'identifiant depuis l'URL
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    die("Identifiant de formation invalide.");
}

// 3. Récupérer la formation depuis la base de données
$sql = "SELECT * FROM formations WHERE id = :id";
$stmt = $connect->prepare($sql);
$stmt->execute([':id' => $id]);

$formation = $stmt->fetch();

if (!$formation) {
    die("Formation introuvable.");
}
?>



<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>SkillHub - Modifier une formation</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-50 min-h-screen">

<header class="bg-white shadow-sm border-b">
    <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">

        <a href="index.php" class="text-2xl font-bold text-blue-600">
            Skill<span class="text-gray-900">Hub</span>
        </a>

        <nav class="hidden md:flex gap-8">
            <a href="index.php" class="text-gray-600 hover:text-blue-600">Accueil</a>
            <a href="index.php#formations" class="text-gray-600 hover:text-blue-600">Formations</a>
            <a href="ajouter.php" class="text-gray-600 hover:text-blue-600">Ajouter</a>
        </nav>

        <a href="index.php"
           class="bg-blue-600 text-white px-5 py-2 rounded-xl">
            Retour
        </a>

    </div>
</header>


<main class="max-w-5xl mx-auto px-4 py-10">

    <section class="bg-white p-6 md:p-8 rounded-2xl shadow border">

        <h2 class="text-2xl font-bold text-gray-900">
            Modifier une formation
        </h2>

        <p class="text-gray-500 mt-2 mb-8">
            Veuillez modifier les informations ci-dessous.
        </p>

        <form action="modification.php" method="POST"
              class="grid grid-cols-1 md:grid-cols-2 gap-5">

            <input type="hidden" name="id"
                   value="<?= (int)$formation['id'] ?>">

            <div>
                <label class="block font-semibold mb-2">Intitulé *</label>
                <input type="text" name="intitule" required
                       value="<?= htmlspecialchars($formation['intitule']) ?>"
                       class="w-full border rounded-xl p-3">
            </div>

            <div>
                <label class="block font-semibold mb-2">Catégorie *</label>
                <select name="categorie_id" required
                        class="w-full border rounded-xl p-3">

                    <?php
                    $categories = $connect->query("SELECT * FROM categories")->fetchAll();

                    foreach ($categories as $categorie):
                    ?>
                        <option value="<?= (int)$categorie['id'] ?>"
                            <?= $formation['categorie_id'] == $categorie['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($categorie['nom']) ?>
                        </option>
                    <?php endforeach; ?>

                </select>
            </div>

            <div>
                <label class="block font-semibold mb-2">Formateur *</label>
                <select name="formateur_id" required
                        class="w-full border rounded-xl p-3">

                    <?php
                    $formateurs = $connect->query("SELECT * FROM formateurs")->fetchAll();

                    foreach ($formateurs as $formateur):
                    ?>
                        <option value="<?= (int)$formateur['id'] ?>"
                            <?= $formation['formateur_id'] == $formateur['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($formateur['nom_complet']) ?>
                        </option>
                    <?php endforeach; ?>

                </select>
            </div>

            <div>
                <label class="block font-semibold mb-2">Niveau *</label>
                <select name="niveau" required class="w-full border rounded-xl p-3">
                    <option value="Debutant" <?= $formation['niveau'] == 'Debutant' ? 'selected' : '' ?>>Débutant</option>
                    <option value="Intermédiaire" <?= $formation['niveau'] == 'Intermédiaire' ? 'selected' : '' ?>>Intermédiaire</option>
                    <option value="Avance" <?= $formation['niveau'] == 'Avance' ? 'selected' : '' ?>>Avancé</option>
                </select>
            </div>

            <div>
                <label class="block font-semibold mb-2">Durée (heures) *</label>
                <input type="number" name="duree" min="1" required
                       value="<?= htmlspecialchars($formation['duree']) ?>"
                       class="w-full border rounded-xl p-3">
            </div>

            <div>
                <label class="block font-semibold mb-2">Prix (DH) *</label>
                <input type="number" name="prix" min="0" required
                       value="<?= htmlspecialchars($formation['prix']) ?>"
                       class="w-full border rounded-xl p-3">
            </div>

            <div>
                <label class="block font-semibold mb-2">Date de début *</label>
                <input type="date" name="date_debut" required
                       value="<?= htmlspecialchars($formation['date_debut']) ?>"
                       class="w-full border rounded-xl p-3">
            </div>

            <div>
                <label class="block font-semibold mb-2">Nombre de places *</label>
                <input type="number" name="places" min="1" required
                       value="<?= htmlspecialchars($formation['places']) ?>"
                       class="w-full border rounded-xl p-3">
            </div>

            <div>
                <label class="block font-semibold mb-2">URL de l'image *</label>
                <input type="url" name="imagee" required
                       value="<?= htmlspecialchars($formation['imagee']) ?>"
                       class="w-full border rounded-xl p-3">
            </div>

            <div>
                <label class="block font-semibold mb-2">Statut *</label>
                <select name="statut" required class="w-full border rounded-xl p-3">
                    <option value="Disponible" <?= $formation['statut'] == 'Disponible' ? 'selected' : '' ?>>Disponible</option>
                    <option value="Complet" <?= $formation['statut'] == 'Complet' ? 'selected' : '' ?>>Complet</option>
                    <option value="Annulé" <?= $formation['statut'] == 'Annulé' ? 'selected' : '' ?>>Annulé</option>
                </select>
            </div>

            <div class="md:col-span-2">
                <label class="block font-semibold mb-2">Description *</label>
                <textarea name="descri_ption" rows="4" required
                          class="w-full border rounded-xl p-3"><?= htmlspecialchars($formation['descri_ption']) ?></textarea>
            </div>

            <div class="md:col-span-2 flex justify-end gap-3">

                <a href="index.php"
                   class="px-6 py-3 border rounded-xl hover:bg-gray-50">
                    Annuler
                </a>

                <button type="submit" name="enregistrer"
                        class="px-6 py-3 bg-blue-600 text-white rounded-xl hover:bg-blue-700">
                    Enregistrer les modifications
                </button>

            </div>

        </form>

    </section>

</main>


<footer class="bg-gray-900 text-white mt-10">

    <div class="max-w-7xl mx-auto px-6 py-8">

        <div class="text-center">
            <h2 class="text-2xl font-bold text-blue-400">SkillHub</h2>

            <p class="text-gray-400 mt-3">
                Développez vos compétences et construisez votre avenir.
            </p>

            <div class="border-t border-gray-700 mt-6 pt-5">
                <p class="text-gray-400 text-sm">
                    &copy; 2026 SkillHub. Tous droits réservés.
                </p>
            </div>
        </div>

    </div>

</footer>

</body>
</html>
