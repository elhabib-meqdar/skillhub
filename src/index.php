<?php
require_once 'db.php';


$cod = $connect->query(
    "SELECT nom_complet FROM formateurs WHERE id = 5"
);
$resultat = $cod->fetch();

$formation = null;

if (isset($_GET['id'])) {

    $id = (int) $_GET['id'];

    $stmt = $connect->prepare(
        "SELECT * FROM formations WHERE id = :id"
    );

    $stmt->execute([':id' => $id]);

    $formation = $stmt->fetch();
}



?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SkillHub - Catalogue des formations</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-50">

    <!-- NAVBAR -->
    <header class="bg-white shadow-sm">
        <div class="max-w-7xl mx-auto px-6 py-5 flex justify-between items-center">

            <h1 class="text-3xl font-bold text-blue-700">
                Skill<span class="text-gray-900">Hub</span>
            </h1>

            <nav class="hidden md:flex gap-8 text-gray-600 font-medium">
                <a href="#" class="text-blue-600">Accueil</a>
                <a href="#formations" class="hover:text-blue-600">Formations</a>
                <a href="#ajouter" class="hover:text-blue-600">Ajouter</a>
            </nav>

            <div class="bg-blue-100 text-blue-700 rounded-full w-11 h-11 flex items-center justify-center font-bold">
               <?php echo htmlspecialchars($resultat['nom_complet'] ?? ''); ?>
            </div>

        </div>
    </header>
  


    <main class="max-w-7xl mx-auto px-6 py-10">

    
        <section class="mb-10">

            <p class="text-blue-600 font-semibold mb-3">
                ESPACE DE GESTION
            </p>

            <h2 class="text-4xl font-bold text-gray-900">
                Gestion des formations
            </h2>

            <p class="text-gray-500 mt-3 max-w-2xl">
                Bienvenue sur SkillHub. Consultez, organisez et gérez
                facilement l'ensemble de votre catalogue de formations.
            </p>

        </section>


        <!-- STATISTIQUES -->
        <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-12">

            <div class="bg-white p-6 rounded-2xl shadow-sm border">
                <div class="flex justify-between">
                    <p class="text-gray-500">Total des formations</p>
                    <span class="text-2xl">📚</span>
                </div>
                <h3 class="text-3xl font-bold mt-3">24</h3>
                <p class="text-sm text-gray-400 mt-2">Formations enregistrées</p>
            </div>

            <div class="bg-white p-6 rounded-2xl shadow-sm border">
                <div class="flex justify-between">
                    <p class="text-gray-500">Disponibles</p>
                    <span class="text-2xl">✅</span>
                </div>
                <h3 class="text-3xl font-bold text-green-600 mt-3">18</h3>
                <p class="text-sm text-gray-400 mt-2">Formations ouvertes</p>
            </div>

            <div class="bg-white p-6 rounded-2xl shadow-sm border">
                <div class="flex justify-between">
                    <p class="text-gray-500">Formations complètes</p>
                    <span class="text-2xl">👥</span>
                </div>
                <h3 class="text-3xl font-bold text-orange-500 mt-3">04</h3>
                <p class="text-sm text-gray-400 mt-2">Places épuisées</p>
            </div>

            <div class="bg-white p-6 rounded-2xl shadow-sm border">
                <div class="flex justify-between">
                    <p class="text-gray-500">Prix moyen</p>
                    <span class="text-2xl">💰</span>
                </div>
                <h3 class="text-3xl font-bold text-blue-600 mt-3">850 DH</h3>
                <p class="text-sm text-gray-400 mt-2">Par formation</p>
            </div>

        </section>


        <!-- TITRE CATALOGUE -->
        <section id="formations">

            <div class="flex flex-col md:flex-row justify-between md:items-center gap-5 mb-7">

                <div>
                    <h2 class="text-2xl font-bold text-gray-900">
                        Catalogue des formations
                    </h2>

                    <p class="text-gray-500 mt-2">
                        Découvrez toutes les formations proposées par SkillHub.
                    </p>
                </div>

              
                <button type="button"
                    onclick="document.getElementById('ajoutDialog').showModal()"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-xl">
                    + Ajouter une formation
                </button>
                
                <dialog id="ajoutDialog" class="rounded-2xl p-6 md:p-8 shadow-xl w-11/12 max-w-4xl">
                    <section id="ajouter" class="mt-16 bg-white p-6 md:p-8 rounded-2xl shadow-sm border">

                        <h2 class="text-2xl font-bold text-gray-900">
                            Ajouter une formation
                        </h2>

                        <p class="text-gray-500 mt-2 mb-8">
                            Veuillez remplir les informations ci-dessous.
                        </p>

                        <form  action="ajouter.php" method="POST"  class="grid grid-cols-1 md:grid-cols-2 gap-5">

                            <div>
                                <label class="block text-sm font-semibold mb-2">Intitulé *</label>
                                <input type="text" name="intitule" required
                                        placeholder="Nom de la formation"
                                        class="w-full border rounded-xl p-3">
                            </div>

                            <div>
                                <label class="block text-sm font-semibold mb-2">Catégorie *</label>
                                <select name="categorie_id" required class="w-full border rounded-xl p-3">
                                    
                                    <option value="1">Développement Web</option>
                                    <option value="2">Design</option>
                                    <option value="3">Marketing Digital</option>
                                    <option value="4">Data</option>
                                    <option value="5">Management</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-semibold mb-2">Nom du formateur *</label>
                                <select name="formateur_id" required class="w-full border rounded-xl p-3">
                                    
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
                                <select name="niveau" required class="w-full border rounded-xl p-3">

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
                                <select name="statut" required class="w-full border rounded-xl p-3">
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

                    
                </dialog>
<?php if ($formation): ?>

<section class="bg-white p-6 rounded-2xl shadow border mt-8">

    <h2 class="text-2xl font-bold mb-6">
        Modifier une formation
    </h2>

    <dialog id="modDialog" class="rounded-2xl p-6 md:p-8 shadow-xl w-11/12 max-w-4xl">


    <h2 class="text-2xl font-bold text-gray-900">
        Modifier une formation
    </h2>

    <p class="text-gray-500 mt-2 mb-8">
        Veuillez modifier les informations ci-dessous.
    </p>

    <form  action="modification.php" method="POST"  class="grid grid-cols-1 md:grid-cols-2 gap-5">
        <input type="hidden" name="id"
            value="<?= $formation['id'] ?>">

        <div>
            <label class="block text-sm font-semibold mb-2">Intitulé *</label>
            <input type="text" name="intitule"
                class="w-full border rounded-xl p-3"
                value="<?= htmlspecialchars($formation['intitule']) ?>">
        </div>

        <div>
            <label class="block text-sm font-semibold mb-2">Catégorie *</label>
            <select name="categorie_id" required class="w-full border rounded-xl p-3">
                
                <option value="1">Développement Web</option>
                <option value="2">Design</option>
                <option value="3">Marketing Digital</option>
                <option value="4">Data</option>
                <option value="5">Management</option>
            </select>
        </div>

        <div>
            <label class="block text-sm font-semibold mb-2">Nom du formateur *</label>
            <select name="formateur_id" required class="w-full border rounded-xl p-3">
                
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
            <select name="niveau" required class="w-full border rounded-xl p-3">

                <option value="Debutant">Débutant</option>
                <option value="Intermédiaire">Intermédiaire</option>
                <option value="Avance">Avancé</option>
            </select>
        </div>

        <div>
            <label class="block text-sm font-semibold mb-2">Durée (heures) *</label>
            <input type="number" name="duree" min="1"
                class="w-full border rounded-xl p-3"
                value="<?= $formation['duree'] ?>">
        </div>

        <div>
            <label class="block text-sm font-semibold mb-2">Prix (DH) *</label>
            <input type="number" name="prix" min="0" 
                value="<?= $formation['prix'] ?>"
                class="w-full border rounded-xl p-3">
        </div>

        <div>
            <label class="block text-sm font-semibold mb-2">Date de début *</label>
            <input type="date" name="date_debut" 
                value="<?= $formation['date_debut'] ?>"
                class="w-full border rounded-xl p-3">
        </div>

        <div>
            <label class="block text-sm font-semibold mb-2">Nombre de places *</label>
            <input type="number" name="places" min="1" 
                value="<?= $formation['places'] ?>"
                class="w-full border rounded-xl p-3">
        </div>

        <div>
            <label class="block text-sm font-semibold mb-2">URL de l'image *</label>
            <input type="url" name="imagee" required
                value="<?= htmlspecialchars($formation['imagee']) ?>"
                class="w-full border rounded-xl p-3">
        </div>

        <div>
            <label class="block text-sm font-semibold mb-2">Statut *</label>
            <select name="statut" required class="w-full border rounded-xl p-3">
                <option>Disponible</option>
                <option>Complet</option>
                <option>Annulé</option>
            </select>
        </div>

        <div class="md:col-span-2">
            <label class="block text-sm font-semibold mb-2">Description *</label>
            <input name="descri_ption" rows="4" 
                value="<?= htmlspecialchars($formation['descri_ption']) ?>"      
                class="w-full border rounded-xl p-3">
        </div>

        <div class="md:col-span-2 flex justify-end gap-3">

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
                
</dialog>

</section>

<?php endif; ?>

            </div>


            <!-- RECHERCHE ET FILTRES -->
            <div class="bg-white p-5 rounded-2xl shadow-sm border mb-8">

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

                    <input type="search"
                           placeholder="Rechercher une formation..."
                           class="border rounded-xl px-4 py-3 outline-none focus:ring-2 focus:ring-blue-500">

                    <select class="border rounded-xl px-4 py-3 text-gray-600">
                        <option>Toutes les catégories</option>
                        <option>Développement Web</option>
                        <option>Design</option>
                        <option>Marketing Digital</option>
                        <option>Data</option>
                        <option>Management</option>
                    </select>

                    <select class="border rounded-xl px-4 py-3 text-gray-600">
                        <option>Tous les statuts</option>
                        <option>Disponible</option>
                        <option>Complet</option>
                        <option>Annulé</option>
                    </select>

                </div>

            </div>


            <!-- CARTES DES FORMATIONS -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">

            <!-- FORMATION 1 -->
           <?php include 'cards.php'; ?>
              
            </div>

        </section>


        <!-- FORMULAIRE D'AJOUT -->
        


        <!-- FOOTER -->
        <footer class="text-center text-gray-400 text-sm mt-12 pb-5">
            © 2026 SkillHub - Tous droits réservés.
        </footer>

    </main>
<script>
    <?php if ($formation): ?>
        document.getElementById('modDialog').showModal();
    <?php endif; ?>
</script>
</body>

</html>
