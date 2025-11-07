<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Matiere</title>
</head>
<body >
    
       <div>
         <h1 class=" w-[80%]  mx-auto font-serif font-bold text-4xl mt-3  ">Create Matiere: </h1>
       </div>
     <form action="index.php?action=createMatiere" class="flex flex-col items-center " method="post">
        
            
            <input  type="text" class="mt-4 p-2 border rounded w-[80%] placeholder:font-sans font-semibold focus:border-none  " name="LibelleMat" placeholder="entrer Libelle ">
        
         <input  type="text" class= "mt-4 p-2 border rounded w-[80%] placeholder:font-sans font-semibold focus:border-none  " name="CoeffMat" placeholder="entrer Coeff ">
        
    

        <button class="bg-blue-600 w-[80%] text-white px-4 py-2 mt-5 rounded cursor-pointer font-semibold " type="submit" name="ajouter">ADD</button>
    </form>

</body>
</html>