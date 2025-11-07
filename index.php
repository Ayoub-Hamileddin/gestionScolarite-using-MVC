<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <title>Document</title>
</head>
<body>
    <?php    
    
        require "view/include/Nav.php";
        require "controller/EtudiantController.php";
        require "controller/MatiereController.php";
        require "controller/EvaluationController.php";


        $controllerEtudiant=new EtudiantController();
        $controllerMatiere=new MatiereController();
        $controllerEvaluation=new EvaluationController();



            if (isset($_GET['action'])) {
            $action = $_GET['action'];

    switch ($action) {

        //* --------------------------ETUDIANT ACTION---------------------------------*//

        case 'createEtudiant':
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $controllerEtudiant->createEtudiant();
                header("location:index.php?action=listEtudiant");
                
            } else {
                require "view/etudiant/createEtudiant.php";
            }
            break;


          case "listEtudiant": 
            $controllerEtudiant->allEtudiant();
            break;


          case "infoEtudiant": 
            $controllerEtudiant->infosEtudiant();
                break;


          case "editEtudiant": 
            $controllerEtudiant->edit();
                break;

                case "updateEtudiant": 
                    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                         $controllerEtudiant->update();
                        header("location:index.php?action=listEtudiant");
                
                     }
               
                break;


            case "deleteEtudiant": 
               $controllerEtudiant->destroy();
               header("location:index.php?action=listEtudiant"); 
                break;



                //* --------------------------MATIERE ACTION---------------------------------*//

           case 'createMatiere':
            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                $controllerMatiere->create();
                header("location:index.php?action=listMatiere");
                
            } else {
                require "view/matiere/create.php";
            }
            break;

            
          case "listMatiere": 
            $controllerMatiere->allMatiere();
            break;


          case "infoMatiere": 
            $controllerMatiere->infosMatiere();
                break;


          case "editMatiere": 
            $controllerMatiere->edit();
                break;

                case "updateMatiere": 
                    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                         $controllerMatiere->update();
                        header("location:index.php?action=listMatiere");
                
                     }
               
                break;


            case "deleteMatiere": 
               $controllerMatiere->destroy();
               header("location:index.php?action=listMatiere"); 
            break;

                //* --------------------------Evaluation ACTION---------------------------------*//
                
                case 'createForm':
                    $controllerEvaluation->createForm();
                    break;

                 case 'createEvaluation':
                    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                        $controllerEvaluation->create();
                        header("location:index.php?action=listEvaluation");
                        
                    } else {
                        require "view/evaluation/create.php";
                    }
                    break;


                 case "listEvaluation": 
                     $controllerEvaluation->listEvaluation();
                 break;


                 case "editEvaluation": 
                         $controllerEvaluation->edit();
                break;


                case "deleteEvaluation": 
                         $controllerEvaluation->destroy();
                          header("location:index.php?action=listEvaluation");
                break;


                case "updateEvaluation": 
                    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                         $controllerEvaluation->update();
                        header("location:index.php?action=listEvaluation");
                
                     }
               
                break;

            default:
             
            
            

       
    }
}
    
    
    
    
    
    
    
    ?>
        

</body>
</html>