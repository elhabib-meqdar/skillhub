
<?php
require_once 'db.php';

$form = $connect->query("SELECT * FROM formations");
$formations = $form->fetchAll();
?>

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

<?php foreach ($formations as $formation): ?>

    <article class="bg-white rounded-2xl overflow-hidden shadow-sm border
                    hover:shadow-xl hover:-translate-y-1
                    transition duration-300">

        <!-- Partie cliquable : détails -->
        <a href="detail.php?id=<?= (int)$formation['id'] ?>"
           class="block group">

            <img src="<?= htmlspecialchars($formation['imagee'] ?? '') ?>"
                 alt="Image de la formation"
                 class="w-full h-52 object-cover">

            <div class="p-5">

                <div class="flex justify-between items-center mb-4">

                    <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-xs font-semibold">
                        Formation
                    </span>

                    <span class="text-green-600 text-sm font-semibold">
                        <?= htmlspecialchars($formation['statut'] ?? '') ?>
                    </span>

                </div>

                <h3 class="text-xl font-bold text-gray-900">
                    <?= htmlspecialchars($formation['intitule'] ?? '') ?>
                </h3>

                <p class="text-gray-500 text-sm mt-3 leading-6">
                    <?= htmlspecialchars($formation['descri_ption'] ?? '') ?>
                </p>

                <div class="border-t border-gray-100 mt-5 pt-4 space-y-3 text-sm">

                    <div class="flex justify-between">
                        <span class="text-gray-500">Niveau</span>
                        <span class="font-medium">
                            <?= htmlspecialchars($formation['niveau'] ?? '') ?>
                        </span>
                    </div>

                    <div class="flex justify-between">
                        <span class="text-gray-500">Durée</span>
                        <span class="font-medium">
                            <?= htmlspecialchars($formation['duree'] ?? '') ?>
                        </span>
                    </div>

                    <div class="flex justify-between">
                        <span class="text-gray-500">Date de début</span>
                        <span class="font-medium">
                            <?= htmlspecialchars($formation['date_debut'] ?? '') ?>
                        </span>
                    </div>

                </div>

            </div>
        </a>


        <div class="border-t mt-2 p-5 flex justify-end gap-2">

            
            <a href="modification.php?id=<?= (int)$formation['id'] ?>"
            class="bg-yellow-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg">
                Modifier
            </a>

            <form action="suprimer.php"
                  method="POST"
                  onsubmit="return confirm('Voulez-vous vraiment supprimer cette formation ?');">

                <input type="hidden"
                       name="id"
                       value="<?= (int)$formation['id'] ?>">

                <button type="submit"
                        class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg">
                    Supprimer
                </button>

            </form>

            

        </div>

    </article>

<?php endforeach; ?>

</div>
