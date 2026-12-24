
<?php
require_once 'db.php';

$form =$connect->query(
    "SELECT * FROM formations"
);
$formations = $form->fetchAll();



?>
<?php foreach($formations as $formation):; ?>
    <article class="bg-white rounded-2xl overflow-hidden shadow-sm border hover:shadow-lg transition">

        <img src="<?php echo htmlspecialchars($formation['imagee'] ?? ''); ?>"
            alt="Développement web"
            class="w-full h-52 object-cover">

        <div class="p-5">

            <div class="flex justify-between items-center mb-4">

                <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-xs font-semibold">
                    <?php echo htmlspecialchars($formation['intitule'] ?? ''); ?>
                </span>

                <span class="text-green-600 text-sm font-semibold">
                    <?php echo htmlspecialchars($formation['statut'] ?? ''); ?>
                </span>

            </div>

            <h3 class="text-xl font-bold text-gray-900">
                <?php echo htmlspecialchars($formation['categorie_id'] ?? ''); ?>
            </h3>

            

        

            <p class="text-gray-500 text-sm mt-3 leading-6">
                <?php echo htmlspecialchars($formation['descri_ption'] ?? ''); ?>
            </p>

            <div class="border-t border-gray-100 mt-5 pt-4 space-y-3 text-sm">

                <div class="flex justify-between">
                    <span class="text-gray-500">Formateur</span>
                    <span class="font-medium"> <?php echo htmlspecialchars($formation['formateur_id'] ?? ''); ?></span>
                </div>

                <div class="flex justify-between">
                    <span class="text-gray-500">Niveau</span>
                    <span class="font-medium"> <?php echo htmlspecialchars($formation['niveau'] ?? ''); ?></span>
                </div>

                <div class="flex justify-between">
                    <span class="text-gray-500">Durée</span>
                    <span class="font-medium"> <?php echo htmlspecialchars($formation['duree'] ?? ''); ?></span>
                </div>

                <div class="flex justify-between">
                    <span class="text-gray-500">Date de début</span>
                    <span class="font-medium"> <?php echo htmlspecialchars($formation['date_debut'] ?? ''); ?></span>
                </div>

                <div class="flex justify-between">
                    <span class="text-gray-500">Places disponibles</span>
                    <span class="font-medium"> <?php echo htmlspecialchars($formation['places'] ?? ''); ?></span>
                </div>

            </div>

            <div class="border-t mt-5 pt-4 flex justify-between items-center">

                <div>
                    <p class="text-xs text-gray-400">Prix de la formation</p>
                    <p class="text-2xl font-bold text-blue-600"><?php echo htmlspecialchars($formation['prix'] ?? ''); ?></p>
                </div>

                <div class="flex gap-2">
                    <form action="modification.php" method="POST">
                            <input type="hidden"
                            name="id"
                            value="<?php echo htmlspecialchars($formation['id'] ?? ''); ?>">
                            <a href="index.php?id=<?= $formation['id'] ?>#formations"
                            class="bg-yellow-500 text-white px-4 py-2 rounded-lg">
                                Modifier
                            </a>

                    </form>
                    
                    <form action="suprimer.php" method="POST"
                        onsubmit="return confirm('Voulez-vous vraiment supprimer cette formation ?');"
                    >
                        <input type="hidden" 
                            name="id"
                            value="<?php echo htmlspecialchars($formation['id'] ?? ''); ?>"
                        >
                        <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded-lg" aria-label="Supprimer">
                            suprimer
                        </button>
                    </form>
                    
                </div>

            </div>

        </div>
    </article>

<?php endforeach ; ?>
