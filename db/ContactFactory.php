<?php
require_once __DIR__ . '/ContactDAO.php';
class ContactFactory {
    // Simple factory to return a DAO instance, allows extension later
    public static function create() {
        return new ContactDAO();
    }
}
?>