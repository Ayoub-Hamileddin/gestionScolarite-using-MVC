<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
     <div>
         <h1 class=" w-[80%]  mx-auto font-serif font-bold text-4xl mt-3  ">Modifier Evaluation: </h1>
       </div>
     <form action="index.php?action=updateEvaluation&NEtudiant=<?php echo $evaluationInfos->NEtudiant ?>&CodeMat=<?php echo $evaluationInfos->CodeMat ?>" class="flex flex-col items-center    " method="post"  >
        
            
            <input  type="text" readonly class="mt-4 p-2 border rounded w-[80%] placeholder:font-sans font-semibold focus:border-none"  value="<?php echo $evaluationInfos->NomEtudiant ." ".$evaluationInfos->PrenomEtudiant ?>"  >
            <input  type="text" readonly class="mt-4 p-2 border rounded w-[80%] placeholder:font-sans font-semibold focus:border-none"  value="<?php echo $evaluationInfos->LibelleMat ?>"  >

            <input  type="text" class="mt-4 p-2 border rounded w-[80%] placeholder:font-sans font-semibold focus:border-none"  value="<?php echo $evaluationInfos->Note ?>"    name="Note" placeholder="modifier Note ">
         <input  type="text" class= "mt-4 p-2 border rounded w-[80%] placeholder:font-sans font-semibold focus:border-none" value="<?php echo $evaluationInfos->Date ?>"    name="Date" placeholder="modifier Date ">
        
    

        <button class="bg-blue-600 w-[80%] text-white px-4 py-2 mt-5 rounded cursor-pointer font-semibold " type="submit" name="modifier">modifier</button>
    </form>

</body>
</html>