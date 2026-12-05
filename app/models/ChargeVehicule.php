<?php
    namespace app\models;
    use Flight;

    class ChargeVehicule{
        private $db;

        public function __construct($db){
            $this->db = $db;
        }

        public function getAll(){
            $retour=array();
            $stmt = $this->db->prepare("SELECT * FROM ChargeVehicule");
            $stmt->execute();   
            while($row = $stmt->fetch(\PDO::FETCH_ASSOC)){
                $retour[]=$row;
            }
            return $retour;
        }
    }
?>