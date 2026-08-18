<?php

class ContactModel
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public function saveContact($first_name, $last_name, $subject, $message)
    {
        $sql = "INSERT INTO contacts
                (first_name, last_name, subject, message)
                VALUES (?, ?, ?, ?)";

        $stmt = mysqli_prepare($this->conn, $sql);

        mysqli_stmt_bind_param(
            $stmt,
            "ssss",
            $first_name,
            $last_name,
            $subject,
            $message
        );

        return mysqli_stmt_execute($stmt);
    }

    public function getContacts()
    {
        $sql = "SELECT * FROM contacts ORDER BY id DESC";

        return mysqli_query($this->conn, $sql);
    }
}