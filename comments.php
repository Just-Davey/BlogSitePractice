<?php

// include 'db_connect.php';

class Comments{

    private $conn;

    public function __construct($conn){
        $this->conn = $conn;
    }

    public function dodajKomentar($blogId, $userId, $content){
        $sql = "INSERT INTO comments (post_id, user_id, content) VALUES (?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("iis", $blogId, $userId, $content);

        return $stmt->execute();
    }

public function prikaziSve($post_id) {
    $sql = "SELECT c.content, c.created_at, u.username 
            FROM comments c
            JOIN users u ON c.user_id = u.id
            WHERE c.post_id = ?
            ORDER BY c.created_at DESC";
    $stmt = $this->conn->prepare($sql);
    if(!$stmt){
        die("Greška pripreme: " . $this->conn->error);
    }
    $stmt->bind_param("i", $post_id);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result;
}

    public function nadjiPoID($id){
        $sql = "SELECT * FROM comments WHERE id=?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    public function obrisiKomentar($id){
        $sql = "DELETE FROM comments WHERE id=?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    // public function izmeniKomentar($id){}
}

?>