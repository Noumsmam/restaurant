<?php
    namespace app\models;
    use Flight;

    class BeneficeModel{
        private $db;

        public function __construct($db){
            $this->db = $db;
        }

        public function getAll(){
            $retour=array();
            $stmt = $this->db->prepare("SELECT * FROM v_benefice_livraison");
            $stmt->execute();   
            while($row = $stmt->fetch(\PDO::FETCH_ASSOC)){
                $retour[]=$row;
            }
            return $retour;
        }

        public function getBy($critere){
            $retour=array();
            $stmt = $this->db->prepare("SELECT * FROM v_benefice_par_".$critere);
            $stmt->execute();   
            while($row = $stmt->fetch(\PDO::FETCH_ASSOC)){
                $retour[]=$row;
            }
            return $retour;
        }
    }
?>