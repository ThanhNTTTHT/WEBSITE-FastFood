<?php

class FB {
    private PDO $PDO;

    public function __construct(PDO $dbConnection) {
        $this->PDO = $dbConnection;
    }

    public function submitContact($fullname, $email, $phone, $subject, $message, $user_id): bool {
        $created_at = date('Y-m-d H:i:s'); 

        $stmt = $this->PDO->prepare(
            "INSERT INTO contacts (fullname, email, phone, subject, message, user_id, created_at) 
            VALUES (:fullname, :email, :phone, :subject, :message, :user_id, :created_at)"
        );

        $stmt->bindParam(':fullname', $fullname, PDO::PARAM_STR);
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->bindParam(':phone', $phone, PDO::PARAM_STR);
        $stmt->bindParam(':subject', $subject, PDO::PARAM_STR);
        $stmt->bindParam(':message', $message, PDO::PARAM_STR);
        $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
        $stmt->bindParam(':created_at', $created_at, PDO::PARAM_STR); 

        return $stmt->execute(); 
    }

    public function getContactsByUserId($user_id): array {
        $stmt = $this->PDO->prepare("SELECT * FROM contacts WHERE user_id = :user_id");
        $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC); 
    }
}
