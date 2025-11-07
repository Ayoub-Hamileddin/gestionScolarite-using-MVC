<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
     <div>
         <h1 class=" w-[80%]  mx-auto font-serif font-bold text-4xl mt-5  ">List of Etudiant: </h1>
       </div>

    

<div class="w-[80%] mx-auto mt-4">
  <form action="index.php?action=listEtudiant" method="get" class="max-w-md w-[80%] mr-auto">   
        <input type="hidden" name="action" value="listEtudiant">
      <label for="default-search" class="mb-2 text-sm font-medium text-gray-900 sr-only dark:text-white">Search</label>
      <div class="relative">
          <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
              <svg class="w-4 h-4 text-gray-500 dark:text-gray-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                  <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z"/>
              </svg>
          </div>
          <input name="search" type="search" id="default-search" class="block w-full p-4 ps-10 text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500" placeholder="Search Nom, Prenom..." required />
          <button type="submit" class="text-white absolute end-2.5 bottom-2.5 bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-4 py-2 dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">Search</button>
      </div>
  </form>
</div>




<div class="w-[80%] mx-auto mt-4">
         <a class=" w-[80%]  mx-auto" href="index.php?action=createEtudiant" ><button  class="bg-blue-500 text-white font-semibold px-4 cursor-pointer p-2 rounded-3xl " >nouvelle Etudiant +</button></a>
    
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
            <?php  foreach($allEtudiant as $etudiant):?>


            <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 border-gray-200">
                
                <td class="px-6 py-4">
                   <?php echo $etudiant->NEtudiant?>
                </td>
                <td class="px-6 py-4">
                   <?php echo $etudiant->Nom?>
                </td>
                <td class="px-6 py-4">
                    <?php echo $etudiant->Prenom?>
                </td>
                <td class="px-6 py-4">
                    <?php echo $etudiant->Evaluations?>
                </td>
                <td class="px-6 py-4">
                    <?php echo $etudiant->Moyenne?>
                </td>
                <td class="px-1 py-4 ">
                         <a  href="index.php?action=infoEtudiant&id=<?php echo $etudiant->NEtudiant?>"><button class="bg-blue-600 px-4 py-2 rounded-md text-white font-semibold cursor-pointer   ">info</button></a>
                         <a href="index.php?action=editEtudiant&id=<?php echo $etudiant->NEtudiant?>" ><button  class="bg-yellow-600 rounded-md  text-white font-semibold px-4 cursor-pointer p-2 " >update</button></a>

                          <button 
                             onclick="openDeleteModal(<?= $etudiant->NEtudiant ?>)" 
                             class="bg-red-600 rounded-md text-white font-semibold px-4 cursor-pointer p-2 ">
                                Supprimer
                          </button>
                </td>   
            </tr>



            <?php  endforeach ?>    

        </tbody>
    </table>

</div>


           <div class=" w-[80%] mx-auto mt-3 flex flex-row-reverse"> 
                    <?php  for($i=1; $i<=$pages ; $i++):  ?>
      
                      <nav aria-label="Page navigation example">
                        <ul class="flex -space-x-px text-sm">
                              <li class="mx-[2px]">
                                    <a href="index.php?action=listEtudiant&page=<?=$i?><?php echo !empty($search)? '&search='.$search : "" ?>" class="flex items-center justify-center px-3 h-8 ms-0 leading-tight  text-white hover:bg-blue-500 rounded-lg  <?= ($i==$page)?'bg-blue-400':' bg-blue-500 text-white' ?> "><?=$i?></a>
                              </li>
                        </ul>     
                      </nav>   
      
                    <?php endfor ?>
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

    function openDeleteModal(id) {
      confirmBtn.href = `index.php?action=deleteEtudiant&id=${id}`;
      deleteModal.classList.remove("hidden");
    }

    function closeDeleteModal() {
      deleteModal.classList.add("hidden");
    }
  </script>
</body>
</html>