<?php
    
    require_once "model/Connection.php";

    class Matiere{


        public function listerParLibelle($searchLibelle,$limit,$offset){

            $pdo=Connection::connectDB();

             
        if (!empty($searchLibelle)) {
                $stm=$pdo->prepare(
                    
                    "SELECT * FROM matiere WHERE
                            LibelleMat LIKE ? 
                            limit $limit OFFSET $offset
                            
                
                ");

                $stm->execute(["%$searchLibelle%"]);

                
                
            }else{
                $stm=$pdo->prepare(
                    
                    "SELECT * FROM matiere limit $limit OFFSET $offset");

                $stm->execute();

            }

            return $stm->fetchAll(PDO::FETCH_OBJ);


        }


        public function countPageMatiere($searchLibelle){
             $pdo=Connection::connectDB();
            if(!empty($searchLibelle)){
                $stm=$pdo->prepare(
                    "SELECT COUNT(CodeMat) as total
                            from matiere
                            where  LibelleMat LIKE ?  
                     "
                    
                );
                $stm->execute(["%$searchLibelle%"]);
            }else{
                 $stm=$pdo->prepare(
                    "SELECT COUNT(CodeMat) as total
                            from matiere
                            "
                 );
                 $stm->execute();
            }
            return $stm->fetch(PDO::FETCH_OBJ)->total;

        }




        // !    ------------------CRUD----------------------
            //   CodeMat LibelleMat 	CoeffMat matiere   
	


         public function create($libelleMat,$coefMAt){
       
        
        $pdo=Connection::connectDB();
        $newMatiere=$pdo->prepare(" INSERT INTO matiere (LibelleMat,CoeffMat) VALUES(?,?)");
        $newMatiere->execute([$libelleMat,$coefMAt]);
       


    }

    public function edit($id){
         $pdo=Connection::connectDB();
         $matiere= $pdo->prepare("SELECT * FROM matiere where CodeMat=? ");
         $matiere->execute([$id]);
         return $matiere->fetch(PDO::FETCH_OBJ);
    }

    public function update($libelleMat,$coefMAt,$id){
        $pdo=Connection::connectDB();
        $getInfoEtudiant=$pdo->prepare("UPDATE matiere SET LibelleMat=? , CoeffMat=? where CodeMat=?");
        return $getInfoEtudiant->execute([$libelleMat,$coefMAt,$id]);

    }
    public function destroy($id){
        $pdo=Connection::connectDB();
        $deleteUtudiant=$pdo->prepare("DELETE FROM matiere WHERE CodeMat=?");
        return $deleteUtudiant->execute([$id]);
       
    }

       public function infoMatiere($id){
         $pdo=Connection::connectDB();
         $matiere= $pdo->prepare("SELECT * FROM matiere where CodeMat=? ");
         $matiere->execute([$id]);
         return $matiere->fetch(PDO::FETCH_OBJ);
    }


      public function listMatiere(){
            $pdo=Connection::connectDB();
            $matieres= $pdo->prepare("SELECT * FROM matiere ");
            $matieres->execute();
            return $matieres->fetchAll(PDO::FETCH_OBJ);
    }



    }
?>