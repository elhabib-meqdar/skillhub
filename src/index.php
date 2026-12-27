<?php
require_once 'db.php';


$count = $connect->query("SELECT COUNT(*) FROM formations");
$totalFormations = $count->fetchColumn();

$dis = $connect->query("SELECT COUNT(*) FROM formations WHERE statut= 'Disponible' ");
$forDisponibles = $dis->fetchColumn();

$comp = $connect->query("SELECT COUNT(*) FROM formations WHERE statut= 'Complet' ");
$forcompletes = $comp->fetchColumn();

$moy = $connect->query("SELECT AVG(prix) FROM formations");
$moyen = $moy->fetchColumn();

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

            <a href="dashboard.php"
            class="bg-yellow-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg">
                dashboard
            </a>
            

            <div class="bg-blue-100 text-blue-700 rounded-full w-11 h-11 flex items-center justify-center font-bold">
               AD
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


       
        <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-12">

            <div class="bg-white p-6 rounded-2xl shadow-sm border">
                <div class="flex justify-between">
                    <p class="text-gray-500">Total des formations</p>
                    <span class="text-2xl">📚</span>
                </div>
                <h3 class="text-3xl font-bold mt-3">
                    <?= $totalFormations ?>
                </h3>
                <p class="text-sm text-gray-400 mt-2">Formations enregistrées</p>
            </div>

            <div class="bg-white p-6 rounded-2xl shadow-sm border">
                <div class="flex justify-between">
                    <p class="text-gray-500">Disponibles</p>
                    <span class="text-2xl">✅</span>
                </div>
                <h3 class="text-3xl font-bold text-green-600 mt-3">
                    <?= $forDisponibles ?>
                </h3>
                <p class="text-sm text-gray-400 mt-2">Formations ouvertes</p>
            </div>

            <div class="bg-white p-6 rounded-2xl shadow-sm border">
                <div class="flex justify-between">
                    <p class="text-gray-500">Formations complètes</p>
                    <span class="text-2xl">👥</span>
                </div>
                <h3 class="text-3xl font-bold text-orange-500 mt-3">
                    <?= $forcompletes ?>
                </h3>
                <p class="text-sm text-gray-400 mt-2">Places épuisées</p>
            </div>

            <div class="bg-white p-6 rounded-2xl shadow-sm border">
                <div class="flex justify-between">
                    <p class="text-gray-500">Prix moyen par DH</p>
                    <span class="text-2xl">💰</span>
                </div>
                <h3 class="text-3xl font-bold text-blue-600 mt-3">
               <?= number_format((float)$moyen, 2, ',', ' ') ?> DH
                </h3>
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

              
               
                <a href="ajouter.php"
                class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-xl inline-block">
                    + Ajouter une formation
                </a>
                
                
<?php if ($formation): ?>



<?php endif; ?>

            </div>


         
            <form method="get"
            class="bg-white p-5 rounded-2xl shadow-sm border mb-8">

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

                    <input type="text"
                        name="recherche"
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

                    <select class="border rounded-xl px-4 py-3 text-gray-600" name="status">
                        <option value="" >Tous les statuts</option>
                        <option value="Disponible">Disponible</option>
                        <option value="Complet">Complet</option>
                        <option value="Annulé">Annulé</option>
                    </select>

                </div>

            </form>


           
           
              
           

        </section>

        <section>
            <?php include 'cards.php'; ?>
            
            <div class="w-full max-w-7xl mx-auto px-6">

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8 w-full">

    

                </div>

            </div>

        </section>


      
        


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
