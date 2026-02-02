<?php
// app/models/User.php
declare(strict_types=1);

class User extends Model {
    public function findByEmail(string $email): ?array {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");
        $stmt->execute(['email' => $email]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(string $name, string $email, string $password): bool {
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $this->db->prepare("INSERT INTO users(name,email,password,role) VALUES(:n,:e,:p,'user')");
        return $stmt->execute(['n'=>$name,'e'=>$email,'p'=>$hash]);
    }
}
