<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
     <div>
         <h1 class=" w-[80%]  mx-auto font-serif font-bold text-4xl mt-3  ">Info Etudiant</h1>
       </div>







<div class="relative overflow-x-auto mt-4">
    <table class="w-[80%] mx-auto text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
        <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
            <tr>
                  <th scope="col" class="px-6 py-3">
                    ID
                </th>
                <th scope="col" class="px-6 py-3">
                    Nom
                </th>
                <th scope="col" class="px-6 py-3">
                    Prenom
                </th>
                <th scope="col" class="px-6 py-3">
                    Evaluations
                </th>
                <th scope="col" class="px-6 py-3">
                    moyenne
                </th>
                <th scope="col" class="px-6 py-3">
                    Actions
                </th>
                
               
            </tr>
        </thead>
        <tbody>
            
            <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 border-gray-200">
                
                <td class="px-6 py-4">
                   <?php echo $infoEtudiant->NEtudiant?>
                </td>
                <td class="px-6 py-4">
                   <?php echo $infoEtudiant->Nom?>
                </td>
                <td class="px-6 py-4">
                    <?php echo $infoEtudiant->Prenom?>
                </td>
                <td class="px-6 py-4">
                    <?php echo $infoEtudiant->Evaluations?>
                </td>
                <td class="px-6 py-4">
                    <?php echo $infoEtudiant->Moyenne?>
                </td>
                
            </tr> 

        </tbody>
    </table>
</div>

</body>
</html>