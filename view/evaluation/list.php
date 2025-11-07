<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    





     <div>
         <h1 class=" w-[80%]  mx-auto font-serif font-bold text-4xl mt-5  ">All Evaluation</h1>
       </div>


<div class="w-[80%] mx-auto mt-4">
         <a class=" w-[80%]  mx-auto" href="index.php?action=createForm" ><button  class="bg-blue-500 text-white font-semibold px-4 cursor-pointer p-2 rounded-3xl " >nouvelle evaluation +</button></a>
    
</div>







<div class="relative overflow-x-auto mt-4">
    <table class="w-[80%] mx-auto text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
        <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
            <tr>
                <th scope="col" class="px-6 py-3">
                    Date
                </th>
                <th scope="col" class="px-6 py-3">
                    Etudiant
                </th>
                <th scope="col" class="px-6 py-3">
                    Matiere
                </th>
                <th scope="col" class="px-6 py-3">
                    Coeff
                </th>
                <th scope="col" class="px-6 py-3">
                    Note
                </th>
                <th scope="col" class="px-6 py-3">
                    Actions
                </th>
               
            </tr>
        </thead>
        <tbody>
            <?php  foreach($evaluer as $value):?>


            <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 border-gray-200">
                
                <td class="px-6 py-4">
                   <?php echo $value->Date?>
                </td>
                <td class="px-6 py-4">
                   <?php echo $value->NomEtudiant." ".$value->Prenom ?> 
                </td>
                <td class="px-6 py-4">
                    <?php echo $value->LibelleMat?>
                </td>
                <td class="px-6 py-4">
                    <?php echo $value->CoeffMat?>
                </td>
                <td class="px-6 py-4">
                    <?php echo $value->Note?>
                </td>
                <td class="px-1 py-4 ">
                         <!-- <a  href="index.php?action=infoEvaluation&NEtudiant=<?php echo $value->NEtudiant?>&NEtudiant=<?php echo $value->CodeMat?>"><button class="bg-blue-600 px-4 py-2 rounded-md text-white font-semibold cursor-pointer   ">info</button></a> -->
                         <a href="index.php?action=editEvaluation&NEtudiant=<?php echo $value->NEtudiant?>&CodeMat=<?php echo $value->CodeMat?>" ><button  class="bg-yellow-600 rounded-md  text-white font-semibold px-4 cursor-pointer p-2 " >update</button></a>

                          <button 
                             onclick="openDeleteModal(<?= $value->NEtudiant ?>,<?= $value->CodeMat ?>)" 
                             class="bg-red-600 rounded-md text-white font-semibold px-4 cursor-pointer p-2 ">
                                Supprimer
                          </button>
                </td>   
            </tr>



            <?php  endforeach ?>    

        </tbody>
    </table>

</div>



 <!-- Delete Confirmation Modal -->
  <div id="deleteModal" class="hidden fixed inset-0 bg-gray-800 bg-opacity-50 flex justify-center items-center">
    <div class="bg-white p-6 rounded-lg shadow-lg w-[400px]">
      <h2 class="text-lg font-semibold text-gray-800 mb-4">confirmation</h2>
      <p class="text-gray-600 mb-6">Are you sure you want to delete this student</p>
      <div class="flex justify-end gap-4">
        <button 
          onclick="closeDeleteModal()" 
          class="bg-gray-400 hover:bg-gray-500 text-white px-4 py-2 rounded">
          cancel
        </button>
        <a id="confirmDeleteBtn" href="#">
          <button 
            class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded">
            yes sure
          </button>
        </a>
      </div>
    </div>
  </div>


<script>
    let deleteModal = document.getElementById("deleteModal");
    let confirmBtn = document.getElementById("confirmDeleteBtn");

    function openDeleteModal(NEtudiant,CodeMat) {
      confirmBtn.href = `index.php?action=deleteEvaluation&NEtudiant=${NEtudiant}&CodeMat=${CodeMat}`;
      deleteModal.classList.remove("hidden");
    }

    function closeDeleteModal() {
      deleteModal.classList.add("hidden");
    }
  </script>
</body>
</html>