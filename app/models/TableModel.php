<?php
    namespace app\models;
    use Flight;

    class TableModel{
        private $db;

         public function __construct(){
            $this->db = Flight::db();
        }

        public function getAllTable(){
            $query = "SELECT * FROM resto_table";
            $stmt = $this->db->prepare($query);
            $stmt->execute();
            return $stmt->fetchAll(\PDO::FETCH_ASSOC);
        }

        public function getTableById($id){
            $query = "SELECT * FROM resto_table WHERE id = :id";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':id', $id, \PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetch(\PDO::FETCH_ASSOC);
        }

        public function createTable($libelle){
            $query = "INSERT INTO resto_table (libelle) VALUES (:libelle)";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':libelle', $libelle, \PDO::PARAM_STR);
            return $stmt->execute();
        }

        public function deleteTable($id){
            $query = "DELETE FROM resto_table WHERE id = :id";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':id', $id, \PDO::PARAM_INT);
            return $stmt->execute();
        }
    }
?>