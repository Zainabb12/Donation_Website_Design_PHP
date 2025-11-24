<?php
// db/ContactDAO.php - Data Access Object for contacts
class ContactDAO {
    private $pdo;
    public function __construct() {
        $this->pdo = Database::getInstance();
    }

    public function save($name, $email, $message) {
        $sql = "INSERT INTO contacts (name, email, message, created_at) VALUES (:name, :email, :message, NOW())";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([':name'=>$name, ':email'=>$email, ':message'=>$message]);
    }

    public function all() {
        $stmt = $this->pdo->query("SELECT * FROM contacts ORDER BY created_at DESC");
        return $stmt->fetchAll();
    }
}
?>