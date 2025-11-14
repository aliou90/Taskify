<?php
require_once("config.php");

// Fonction pour hacher le mot de passe avec l'algorithme bcrypt
function hash_password($password) {
    $options = ['cost' => 9];
    return password_hash($password, PASSWORD_BCRYPT, $options);
}

// Exemple d'ajout de trois utilisateurs
// Les mots de passe sont hachés avec l'algorithme bcrypt
$users = [
    [
        'name' => 'user1',
        'email' => 'user1@example.com',
        'password' => hash_password('password1'),
        'status' => 1
    ],
    [
        'name' => 'user2',
        'email' => 'user2@example.com',
        'password' => hash_password('password2'),
        'status' => 1
    ],
    [
        'name' => 'user3',
        'email' => 'user3@example.com',
        'password' => hash_password('password3'),
        'status' => 1
    ],
    [
        'name' => 'user4',
        'email' => 'user4@example.com',
        'password' => hash_password('password4'),
        'status' => 1
    ],
    [
        'name' => 'user5',
        'email' => 'user5@example.com',
        'password' => hash_password('password5'),
        'status' => 1
    ],
    [
        'name' => 'user6',
        'email' => 'user6@example.com',
        'password' => hash_password('password6'),
        'status' => 1
    ],
    [
        'name' => 'user7',
        'email' => 'user7@example.com',
        'password' => hash_password('password7'),
        'status' => 1
    ],
    [
        'name' => 'user8',
        'email' => 'user8@example.com',
        'password' => hash_password('password8'),
        'status' => 1
    ],
    [
        'name' => 'user9',
        'email' => 'user9@example.com',
        'password' => hash_password('password9'),
        'status' => 1
    ]
];

try {
    foreach ($users as $user) {
        $stmt = $bdd->prepare("INSERT INTO users (name, email, password, status) VALUES (:name, :email, :password, :status)");
        $stmt->bindParam(':name', $user['name']);
        $stmt->bindParam(':email', $user['email']);
        $stmt->bindParam(':password', $user['password']);
        $stmt->bindParam(':status', $user['status']);
        $stmt->execute();
    }
    $user = $users[0];
    $stmt = $bdd->prepare("INSERT INTO users (name, email, password, status) VALUES (:name, :email, :password, :status)");
        $stmt->bindParam(':name', $user['name']);
        $stmt->bindParam(':email', $user['email']);
        $stmt->bindParam(':password', $user['password']);
        $stmt->bindParam(':status', $user['status']);
        $stmt->execute();
    
    echo "Utilisateurs insérés avec succès !".PHP_EOL;;
} catch (PDOException $e) {
    throw $e;
}



?>
