<?php
require_once "model/Etudiant.php";

class EtudiantController{

public function createEtudiant(){
        $nom=$_POST["nom"];
        $prenom=$_POST["prenom"];

        $etudiant=new Etudiant();
        $etudiant->create($nom,$prenom);

        require_once "view/etudiant/createEtudiant.php";


}
public function update(){
        $nom=$_POST["nom"];
        $prenom=$_POST["prenom"];
        $id=$_GET["id"];

        $etudiant=new Etudiant();
        $etudiant->update($nom,$prenom,$id);

        require_once "view/etudiant/updateEtudiant.php";
}

public function destroy(){
        $id=$_GET["id"];

        $etudiant=new Etudiant();
        $etudiant->destroy($id);


}
public function edit(){
        $id=$_GET["id"];

        $etudiant=new Etudiant();
        $etudiantInfos=$etudiant->edit($id);
        require_once "view/etudiant/updateEtudiant.php";


}

public function allEtudiant(){

        $etudiant=new Etudiant();
        $search= isset($_GET["search"])?$_GET["search"] : "" ;
        $limit=5;
        $page=isset($_GET["page"])? (int)$_GET["page"]:1;
        $offest=($page-1)*$limit;


        $allEtudiant=$etudiant->searchEtudiants($search,$limit,$offest);
        $countEtudiant=$etudiant->countEtudiant($search);
        $pages=ceil($countEtudiant/$limit);
        require_once "view/etudiant/listEtudiant.php";

}


public function infosEtudiant(){

        $id=$_GET["id"];

        $etudiant=new Etudiant();
        $infoEtudiant=$etudiant->infoEtudiant($id);
        require_once "view/etudiant/InfosEtudiant.php";
        

}

}

?>