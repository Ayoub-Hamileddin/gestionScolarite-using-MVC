<?php

require_once "model/Evaluation.php";
require_once "model/Etudiant.php";
require_once "model/Matiere.php";


    class EvaluationController{


        public function createForm(){
                 $etudiantModel = new Etudiant();
                 $matiereModel = new Matiere();

        $etudiants = $etudiantModel->listEtudiant();
        $matieres = $matiereModel->listMatiere();

               require "view/evaluation/createForm.php";

        }

        public function create(){
                  $NEtudiant=$_POST["NEtudiant"];
                  $CodeMat=$_POST["CodeMat"];
                  $Note=$_POST["Note"];
                  $Date=$_POST["Date"];
               $evaluation=new Evaluation();
               $evaluation->create($NEtudiant,$CodeMat,$Date,$Note);

        }

        public function listEvaluation(){
            $evaluation=new Evaluation();
            $evaluer=$evaluation->listEvaluation();
            require "view/evaluation/list.php";
        }



        public function edit(){
                  $NEtudiant=$_GET["NEtudiant"];
                  $CodeMat=$_GET["CodeMat"];


                    $evaluation=new Evaluation();
                    $evaluationInfos=$evaluation->edit($NEtudiant,$CodeMat);
                    require "view/evaluation/update.php";


            }






               public function update(){
                    $NEtudiant=$_GET["NEtudiant"];
                    $CodeMat=$_GET["CodeMat"];
                    $Note=$_POST["Note"];
                    $Date=$_POST["Date"];
                    
                   
                    $evaluation=new Evaluation();
                    $evaluation->update($Note,$Date,$NEtudiant,$CodeMat);

                   
            }


            

            public function destroy(){
                    $NEtudiant=$_GET["NEtudiant"];
                    $CodeMat=$_GET["CodeMat"];

                    $evaluation=new Evaluation();
                    $evaluation->destroy($NEtudiant,$CodeMat);


            }

            

    }

?>