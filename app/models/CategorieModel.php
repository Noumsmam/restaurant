<?php
    namespace app\models;
    use Flight;

    class CategorieModel{
        private $db;

         public function __construct(){
            $this->db = Flight::db();
        }

        public function getAllCategories(){
            $query = "SELECT * FROM categorie";
            $stmt = $this->db->prepare($query);
            $stmt->execute();
            return $stmt->fetchAll(\PDO::FETCH_ASSOC);
        }

        public function getCategorieById($id){
            $query = "SELECT * FROM categorie WHERE id = :id";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':id', $id, \PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetch(\PDO::FETCH_ASSOC);
        }

        public function createCategorie($libelle, $id_mere){
            $query = "INSERT INTO categorie (libelle, id_mere) VALUES (:libelle, :id_mere)";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':libelle', $libelle, \PDO::PARAM_STR);
            $stmt->bindParam(':id_mere', $id_mere, \PDO::PARAM_INT);
            return $stmt->execute();
        }

        public function updateCategorie($id, $libelle, $id_mere){
            $query = "UPDATE categorie SET libelle = :libelle, id_mere = :id_mere WHERE id = :id";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':id', $id, \PDO::PARAM_INT);
            $stmt->bindParam(':libelle', $libelle, \PDO::PARAM_STR);
            $stmt->bindParam(':id_mere', $id_mere, \PDO::PARAM_INT);
            return $stmt->execute();
        }

        public function deleteCategorie($id){
            $query = "DELETE FROM categorie WHERE id = :id";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':id', $id, \PDO::PARAM_INT);
            return $stmt->execute();
        }
    }
?>