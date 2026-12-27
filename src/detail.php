<?php
require_once 'db.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    die("Identifiant de formation invalide.");
}
$sql = "
    SELECT 
        formations.*,
        categories.nom AS nom_categorie,
        formateurs.nom_complet AS nom_formateur

    FROM formations

    INNER JOIN categories
        ON formations.categorie_id = categories.id

    INNER JOIN formateurs
        ON formations.formateur_id = formateurs.id

    WHERE formations.id = :id
";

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
    <title>SkillHub - Détails de la formation</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-50 text-gray-800 min-h-screen flex flex-col">

    <!-- HEADER -->
    <header class="bg-white shadow-sm border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">

            <a href="index.php" class="text-2xl font-extrabold text-blue-600">
                Skill<span class="text-gray-900">Hub</span>
            </a>

            

            <a href="index.php#formations"
               class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2.5 rounded-xl font-semibold transition">
                Découvrir
            </a>
        </div>
    </header>

    <!-- CONTENU PRINCIPAL -->
    <main class="flex-grow max-w-7xl mx-auto w-full px-6 py-12">

        <div class="mb-8">
            <a href="index.php"
               class="text-blue-600 hover:text-blue-800 font-medium">
                ← Retour aux formations
            </a>

            <h1 class="text-3xl font-bold text-gray-900 mt-5">
                Détails de la formation
            </h1>

            <p class="text-gray-500 mt-2">
                Découvrez toutes les informations concernant cette formation.
            </p>
        </div>

        <!-- CARTE DE FORMATION -->
        <section class="max-w-3xl mx-auto">

            <article class="bg-white rounded-2xl overflow-hidden shadow-md border border-gray-100">

                <img
                    src="<?php echo htmlspecialchars($formation['imagee'] ?? ''); ?>"
                    alt="Image de la formation"
                    class="w-full h-72 object-cover"
                >

                <div class="p-6 md:p-8">

                    <div class="flex justify-between items-center mb-5 gap-3">
                        <span class="bg-blue-100 text-blue-700 px-4 py-2 rounded-full text-sm font-semibold">
                            <?php echo htmlspecialchars($formation['intitule'] ?? ''); ?>
                        </span>

                        <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm font-semibold">
                            <?php echo htmlspecialchars($formation['statut'] ?? ''); ?>
                        </span>
                    </div>

                    <h2 class="text-2xl font-bold text-gray-900 mb-4">
                        Catégorie :
                        <?php echo htmlspecialchars($formation['nom_categorie'] ?? ''); ?>
                    </h2>

                    <p class="text-gray-600 leading-7">
                        <?php echo htmlspecialchars($formation['descri_ption'] ?? ''); ?>
                    </p>

                    <!-- INFORMATIONS -->
                    <div class="border-t border-gray-100 mt-7 pt-6 space-y-4">

                        <div class="flex justify-between gap-4">
                            <span class="text-gray-500">Formateur</span>
                            <span class="font-semibold">
                                <?php echo htmlspecialchars($formation['nom_formateur'] ?? ''); ?>
                            </span>
                        </div>

                        <div class="flex justify-between gap-4">
                            <span class="text-gray-500">Niveau</span>
                            <span class="font-semibold">
                                <?php echo htmlspecialchars($formation['niveau'] ?? ''); ?>
                            </span>
                        </div>

                        <div class="flex justify-between gap-4">
                            <span class="text-gray-500">Durée</span>
                            <span class="font-semibold">
                                <?php echo htmlspecialchars($formation['duree'] ?? ''); ?>
                            </span>
                        </div>

                        <div class="flex justify-between gap-4">
                            <span class="text-gray-500">Date de début</span>
                            <span class="font-semibold">
                                <?php echo htmlspecialchars($formation['date_debut'] ?? ''); ?>
                            </span>
                        </div>

                        <div class="flex justify-between gap-4">
                            <span class="text-gray-500">Places disponibles</span>
                            <span class="font-semibold">
                                <?php echo htmlspecialchars($formation['places'] ?? ''); ?>
                            </span>
                        </div>

                    </div>

                    <!-- PRIX -->
                    <div class="border-t border-gray-100 mt-7 pt-6 flex justify-between items-center">
                        <div>
                            <p class="text-sm text-gray-500">Prix de la formation</p>
                            <p class="text-3xl font-extrabold text-blue-600">
                                <?php echo htmlspecialchars($formation['prix'] ?? ''); ?>
                            </p>
                        </div>

                        <a href="index.php"
                           class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-xl font-semibold transition">
                            Retour
                        </a>
                    </div>

                </div>
            </article>

        </section>

    </main>

    <!-- FOOTER -->
    <footer class="bg-gray-900 text-white mt-12">

        <div class="max-w-7xl mx-auto px-6 py-12">

            <div class="grid grid-cols-1 md:grid-cols-3 gap-10">

                <div>
                    <h2 class="text-2xl font-extrabold text-blue-400">
                        SkillHub
                    </h2>

                    <p class="text-gray-400 mt-4 leading-7">
                        SkillHub vous accompagne dans votre apprentissage
                        grâce à des formations adaptées à vos besoins
                        et à vos objectifs professionnels.
                    </p>
                </div>

                <div>
                    <h3 class="text-lg font-bold mb-4">Liens rapides</h3>

                    <ul class="space-y-3 text-gray-400">
                        <li><a href="index.php" class="hover:text-blue-400 transition">Accueil</a></li>
                        <li><a href="index.php#formations" class="hover:text-blue-400 transition">Nos formations</a></li>
                        <li><a href="index.php#apropos" class="hover:text-blue-400 transition">À propos</a></li>
                        <li><a href="index.php#contact" class="hover:text-blue-400 transition">Contact</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="text-lg font-bold mb-4">Contact</h3>

                    <div class="space-y-3 text-gray-400">
                        <p>Email : contact@skillhub.com</p>
                        <p>Téléphone : +212 600 000 000</p>
                        <p>Adresse : Maroc</p>
                    </div>
                </div>

            </div>

            <div class="border-t border-gray-700 mt-10 pt-6 text-center">
                <p class="text-gray-400 text-sm">
                    &copy; <?= date('Y') ?> SkillHub. Tous droits réservés.
                </p>
            </div>

        </div>

    </footer>

</body>
</html>
