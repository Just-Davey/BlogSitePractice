<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'db_connect.php';

class BlogPost {

    private $conn;

    public function __construct($conn){
        $this->conn = $conn;
    }

    public function dodajPost($naslov, $slikaURL, $tekst, $autor){
        $sql = "INSERT INTO blog_post (Naslov, SLikaURL, Tekst, Autor) VALUES (?,?,?,?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssss", $naslov, $slikaURL, $tekst, $autor);
        return $stmt->execute();

    }

    public function prikaziSve(){
        $sql = "SELECT * FROM blog_post ORDER BY Datum DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $stmt->get_result();
    }


    public function nadjiPoID($id){
        $sql = "SELECT * FROM blog_post WHERE id=?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    public function obrisiPost($id){
        $sql = "DELETE * FROM blog_post WHERE id=?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

}