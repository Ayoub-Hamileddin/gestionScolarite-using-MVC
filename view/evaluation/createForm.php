<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>


<div class="w-[80%] mx-auto mt-5 " >
    
    <h2 class="text-xl font-bold mb-4">Créer une évaluation</h2>
    
    <form action="index.php?action=createEvaluation" method="POST" class="space-y-4 max-w-md">
    
        <div>
            <label for="etudiant" class="block mb-1 font-medium">Étudiant :</label>
            <select name="NEtudiant" id="etudiant" class="border rounded p-2 w-full">
                <?php foreach ($etudiants as $etudiant): ?>
                    <option value="<?= $etudiant->NEtudiant ?>">
                        <?= htmlspecialchars($etudiant->Nom." ".$etudiant->Prenom) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
    
        <div>
            <label for="matiere" class="block mb-1 font-medium">Matière :</label>
            <select name="CodeMat" id="matiere" class="border rounded p-2 w-full">
                <?php foreach ($matieres as $matiere): ?>
                    <option value="<?= $matiere->CodeMat ?>">
                        <?= htmlspecialchars($matiere->LibelleMat) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
    
        <div>
            <label for="date" class="block mb-1 font-medium">Date :</label>
            <input type="date" name="Date" id="date" class="border rounded p-2 w-full">
        </div>
    
        <div>
            <label for="note" class="block mb-1 font-medium">Note :</label>
            <input type="number" name="Note" id="note" step="0.01" class="border rounded p-2 w-full">
        </div>
    
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            Enregistrer
        </button>
    </form>
    
    
</div>
</body>
</html>