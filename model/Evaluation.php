<?php
    require_once "model/Connection.php";
    class Evaluation{




        public function create($NEtudiant, $CodeMat, $Date, $Note){
                 $pdo = Connection::connectDB();

                $stmt = $pdo->prepare("
                    INSERT INTO evaluer (NEtudiant, CodeMat, Date, Note)
                    VALUES (?, ?, ?, ?)
                ");

                $stmt->execute([$NEtudiant, $CodeMat, $Date, $Note]);
        }



        public function listEvaluation(){
            $pdo=Connection::connectDB();
            $evaluation= $pdo->prepare("
            SELECT 
                t.NEtudiant,
                e.Nom AS NomEtudiant,
                e.Prenom AS Prenom,
                t.CodeMat,
                m.LibelleMat,
                m.CoeffMat,
                t.Date,
                t.Note
            FROM evaluer t
            JOIN Etudiant e ON t.NEtudiant = e.NEtudiant
            JOIN Matiere m ON t.CodeMat = m.CodeMat
            
            ");
            $evaluation->execute();
            return $evaluation->fetchAll(PDO::FETCH_OBJ);
    }

     public function edit($NEtudiant,$CodeMat){
         $pdo=Connection::connectDB();
         $evaluation= $pdo->prepare("

            SELECT 
                t.NEtudiant,
                e.Nom AS NomEtudiant,
                e.Prenom AS PrenomEtudiant,
                t.CodeMat,
                m.LibelleMat,
                m.CoeffMat,
                t.Date,
                t.Note
            FROM evaluer t
            JOIN Etudiant e ON t.NEtudiant = e.NEtudiant
            JOIN Matiere m ON t.CodeMat = m.CodeMat
            WHERE t.NEtudiant=? AND  t.CodeMat=?


         ");
         $evaluation->execute([$NEtudiant,$CodeMat]);
         return $evaluation->fetch(PDO::FETCH_OBJ);
    }



    public function update($Note,$Date,$NEtudiant,$CodeMat){
        $pdo=Connection::connectDB();
        $getInfoEtudiant=$pdo->prepare("UPDATE evaluer SET Note=? , Date=?  where NEtudiant=? AND CodeMat=?");
        return $getInfoEtudiant->execute([$Note,$Date,$NEtudiant,$CodeMat]);

    }


    public function destroy($NEtudiant,$CodeMat){
        $pdo=Connection::connectDB();
        $deleteUtudiant=$pdo->prepare("DELETE FROM evaluer WHERE NEtudiant=? AND CodeMat=?");
        return $deleteUtudiant->execute([$NEtudiant,$CodeMat]);
       
    }

    }


?>