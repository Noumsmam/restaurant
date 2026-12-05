<?php
    namespace app\models;
    use Flight;

    class Colis{
        private $db;

        public function __construct($db){
            $this->db = $db;
        }

        public function getAll(){
            $retour=array();
            $stmt = $this->db->prepare("SELECT * FROM Colis");
            $stmt->execute();   
            while($row = $stmt->fetch(\PDO::FETCH_ASSOC)){
                $retour[]=$row;
            }
            return $retour;
        }
    }
?>