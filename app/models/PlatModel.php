<?php
    namespace app\models;
    use Flight;

    class PlatModel{
        private $db;

         public function __construct(){
            $this->db = Flight::db();
        }

        public function getAllPlats(){
            $query = "SELECT plats.id, plats.libelle, plats.description, plats.id_categorie, plats.prix,
                             categorie.libelle AS categorie,
                             categorie_mere.libelle AS categorie_mere
                      FROM plats
                      JOIN categorie ON categorie.id = plats.id_categorie
                      LEFT JOIN categorie AS categorie_mere ON categorie_mere.id = categorie.id_mere
                      ORDER BY categorie.libelle, plats.libelle";
            $stmt = $this->db->prepare($query);
            $stmt->execute();
            return $stmt->fetchAll(\PDO::FETCH_ASSOC);
        }

        public function getCategoriesWithPlats(){
            $query = "SELECT DISTINCT categorie.id, categorie.libelle,
                             categorie_mere.libelle AS categorie_mere
                      FROM categorie
                      JOIN plats ON plats.id_categorie = categorie.id
                      LEFT JOIN categorie AS categorie_mere ON categorie_mere.id = categorie.id_mere
                      ORDER BY categorie_mere.libelle, categorie.libelle";
            $stmt = $this->db->prepare($query);
            $stmt->execute();
            return $stmt->fetchAll(\PDO::FETCH_ASSOC);
        }

        public function getplatsById($id){
            $query = "SELECT * FROM plats WHERE id = :id";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':id', $id, \PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetch(\PDO::FETCH_ASSOC);
        }

        public function createPlats($libelle, $description, $idCategorie, $prix){
            $query = "INSERT INTO plats (libelle,description,id_categorie,prix)
                      VALUES (:libelle,:description,:idCategorie,:prix)";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':libelle', $libelle, \PDO::PARAM_STR);
            $stmt->bindParam(':description', $description, \PDO::PARAM_STR);
            $stmt->bindParam(':idCategorie', $idCategorie, \PDO::PARAM_STR);
            $stmt->bindParam(':prix', $prix, \PDO::PARAM_STR);
            $stmt->execute();
        }

        public function deletePlats($id){
            $query = "DELETE FROM plats WHERE id = :id";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':id', $id, \PDO::PARAM_INT);
            return $stmt->execute();
        }

        public function updatePlats($id, $libelle, $description, $idCategorie, $prix){
            $query = "UPDATE plats
                      SET libelle = :libelle, description = :description,
                          id_categorie = :idCategorie, prix = :prix
                      WHERE id = :id";
            $stmt = $this->db->prepare($query);
            $stmt->bindParam(':id', $id, \PDO::PARAM_INT);
            $stmt->bindParam(':libelle', $libelle, \PDO::PARAM_STR);
            $stmt->bindParam(':description', $description, \PDO::PARAM_STR);
            $stmt->bindParam(':idCategorie', $idCategorie, \PDO::PARAM_STR);
            $stmt->bindParam(':prix', $prix, \PDO::PARAM_STR);
            return $stmt->execute();
        }
    }
?>