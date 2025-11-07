<?php
require "model/Matiere.php";
    class MatiereController{


        
            public function allMatiere(){

                    $matiere=new Matiere();
                    $searchLibelle= isset($_GET["searchLibelle"])?$_GET["searchLibelle"] : "" ;
                    $limit=5;
                    $page=isset($_GET["page"])? (int)$_GET["page"]:1;
                    $offset=($page-1)*$limit;


                    $allMatiere=$matiere->listerParLibelle($searchLibelle,$limit,$offset);
                    $countMatiere=$matiere->countPageMatiere($searchLibelle);
                    $pages=ceil($countMatiere/$limit);
                    require_once "view/matiere/list.php";

            }



                public function create(){
                    $LibelleMat=$_POST["LibelleMat"];
                    $CoeffMat=$_POST["CoeffMat"];

                    $matiere=new Matiere();
                    $matiere->create($LibelleMat,$CoeffMat);

                    require_once "view/matiere/create.php";


            }
            public function update(){
                    $LibelleMat=$_POST["LibelleMat"];
                    $CoeffMat=$_POST["CoeffMat"];
                    $id=$_GET["id"];

                    $matiere=new Matiere();
                    $matiere->update($LibelleMat,$CoeffMat,$id);

                    require_once "view/matiere/update.php";
            }

            public function destroy(){
                    $id=$_GET["id"];

                    $matiere=new Matiere();
                    $matiere->destroy($id);


            }

            public function edit(){
                    $id=$_GET["id"];

                    $matiere=new Matiere();
                    $matiereInfos=$matiere->edit($id);
                    require_once "view/matiere/update.php";


            }

            

            public function infosMatiere(){

                    $id=$_GET["id"];

                    $matiere=new Matiere();
                    $infoEtudiant=$matiere->infoMatiere($id);
                    require_once "view/matiere/info.php";
                    

            }



    }


?>