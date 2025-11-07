<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once "model/Connection.php";

  class Etudiant{

    public function create($nom,$prenom){
       
        
        $pdo=Connection::connectDB();
        $newEtudiant=$pdo->prepare(" INSERT INTO ETUDIANT (Nom,Prenom) VALUES(?,?)");
        $newEtudiant->execute([$nom,$prenom]);
       


    }

    public function edit($id){
         $pdo=Connection::connectDB();
         $etudiants= $pdo->prepare("SELECT * FROM ETUDIANT where NEtudiant=? ");
         $etudiants->execute([$id]);
         return $etudiants->fetch(PDO::FETCH_OBJ);
    }

    public function update($nom,$prenom,$id){
        $pdo=Connection::connectDB();
        $getInfoEtudiant=$pdo->prepare("UPDATE ETUDIANT SET Nom=? , Prenom=? where NEtudiant=?");
        return $getInfoEtudiant->execute([$nom,$prenom,$id]);

    }
    public function destroy($id){
        $pdo=Connection::connectDB();
        $deleteUtudiant=$pdo->prepare("DELETE FROM ETUDIANT WHERE NEtudiant=?");
        return $deleteUtudiant->execute([$id]);
       
    }
    public function listEtudiant(){
            $pdo=Connection::connectDB();
            $etudiants= $pdo->prepare("SELECT * FROM ETUDIANT ");
            $etudiants->execute();
            return $etudiants->fetchAll(PDO::FETCH_OBJ);
    }


    public function infoEtudiant($id){
         $pdo=Connection::connectDB();
         $etudiants= $pdo->prepare("
                             SELECT 
                                e.NEtudiant,
                                e.Nom AS Nom,
                                e.Prenom AS Prenom,
                                COUNT(t.Note) AS Evaluations,
                                COALESCE(ROUND(SUM(t.Note * m.CoeffMat) / SUM(m.CoeffMat), 1), 0) AS Moyenne
                            FROM ETUDIANT e
                            LEFT JOIN EVALUER t ON e.NEtudiant = t.NEtudiant
                            LEFT JOIN Matiere m ON t.CodeMat = m.CodeMat
                            where  e.NEtudiant=? 
                            GROUP BY e.NEtudiant, e.Nom, e.Prenom
         
         
         ");
         $etudiants->execute([$id]);
         return $etudiants->fetch(PDO::FETCH_OBJ);
    }


    public function searchEtudiants($search,$limit=5,$offset=0){
        $pdo=Connection::connectDB();
        if (!empty($search)) {
                $stm=$pdo->prepare(
                    
                    "

                            SELECT 
                                e.NEtudiant,
                                e.Nom AS Nom,
                                e.Prenom AS Prenom,
                                COUNT(t.Note) AS Evaluations,
                                COALESCE(ROUND(SUM(t.Note * m.CoeffMat) / SUM(m.CoeffMat), 1), 0) AS Moyenne
                            FROM ETUDIANT e
                            LEFT JOIN EVALUER t ON e.NEtudiant = t.NEtudiant
                            LEFT JOIN Matiere m ON t.CodeMat = m.CodeMat
                            WHERE e.Nom LIKE ? OR e.Prenom LIKE ? OR CONCAT(e.Nom,' ',e.Prenom) LIKE ?
                            GROUP BY e.NEtudiant, e.Nom, e.Prenom
                            ORDER BY e.NEtudiant
                            LIMIT $limit OFFSET $offset
                
                ");
                

                $stm->execute(["%$search%","%$search%","%$search%"]);

                
                
            }else{
                $stm=$pdo->prepare(
                    
                    "SELECT 
                                e.NEtudiant,
                                e.Nom AS Nom,
                                e.Prenom AS Prenom,
                                COUNT(t.Note) AS Evaluations,
                                COALESCE(ROUND(SUM(t.Note * m.CoeffMat) / SUM(m.CoeffMat), 1), 0) AS Moyenne
                            FROM ETUDIANT e
                            LEFT JOIN EVALUER t ON e.NEtudiant = t.NEtudiant
                            LEFT JOIN Matiere m ON t.CodeMat = m.CodeMat
                            GROUP BY e.NEtudiant, e.Nom, e.Prenom
                            ORDER BY e.NEtudiant
                            LIMIT $limit OFFSET $offset
                
                ");

                $stm->execute();
            }

            return $stm->fetchAll(PDO::FETCH_OBJ);
    }


    public function countEtudiant($search){
        $pdo=Connection::connectDB();
        if (!empty($search)) {
            $stm=$pdo->prepare("SELECT COUNT(NEtudiant) as total
                                        from ETUDIANT where
                                         NOM LIKE ? OR PRENOM LIKE ?
                                    ");
             $stm->execute(["%$search%","%$search%"]) ;
             
        }else{
             $stm=$pdo->prepare("SELECT COUNT(NEtudiant) as total
                                        from ETUDIANT
                                    ");
             $stm->execute();
        }
         return $stm->fetch(PDO::FETCH_OBJ)->total;
    }

    

  }
?>