<?php 
require_once(__DIR__.'/../database/config.php');
require_once(__DIR__.'/PHPMailer/src/PHPMailer.php');
require_once(__DIR__.'/PHPMailer/src/SMTP.php');
require_once(__DIR__.'/PHPMailer/src/Exception.php');
// Session active
if (session_status() == PHP_SESSION_NONE) {
  session_start();
}

// Formattage des date - heures
function formatDateTime($datetime) {
  // Convert the date and time to a DateTime object
  $dateTimeObj = new DateTime($datetime);

  // Set the locale to French
  setlocale(LC_TIME, 'fr_FR.UTF-8');

  // Define the French format for dates
  $format = 'd F Y ';

  // Format the date and time
  $formattedDateTime = $dateTimeObj->format($format);

  // Return the formatted date and time
  return $formattedDateTime;
}

// Fonction pour hacher le mot de passe avec l'algorithme bcrypt
function hash_password($password) {
    $options = ['cost' => 12];
    return password_hash($password, PASSWORD_BCRYPT, $options);
}


// recherche par email
function user_search_by_email($bdd, $email){
      // Vérifier si l'adresse e-mail est déjà utilisée
    $query = $bdd->prepare('SELECT * FROM users WHERE email = ?');
    $query->execute([$email]);
    $result = $query->fetch();
    return $result;
}

// recherche par ID
function user_search_by_id($bdd, $user_id){
  // Vérifier si l'adresse e-mail est déjà utilisée
$query = $bdd->prepare('SELECT * FROM users WHERE id = ?');
$query->execute([$user_id]);
$result = $query->fetch();
return $result;
}

// Connexion
function user_login($bdd, $email, $pass) {
    // Vérification de l'email et du mot de passe
    $stmt = $bdd->prepare("SELECT * FROM users WHERE email = ? AND status = ?");
    $stmt->execute([$email, 1]);
    $user = $stmt->fetch();
    
    if (!$user || !password_verify($pass, $user['password'])) {
        // Les informations de connexion sont invalides
        return false;
    }
        
    $_SESSION['user_id'] = $user["id"];
    $_SESSION['email'] = $user["email"];
    $_SESSION['name'] = $user["name"];
    return $user['id'];
}

// Email de confirmation avec PHPMailer
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;


function user_send_confirmation_email($email, $activation_code, $app, $resend = false) {
  $mail = new PHPMailer(true);

  try {
    //Server settings
    $mail->SMTPDebug = 0;                      // Enable verbose debug output
    $mail->isSMTP();                                            // Send using SMTP
    $mail->Host = $app['smtp_host'];                    // Set the SMTP server to send through
    $mail->SMTPAuth = $app['smtp_auth'];                                   // Enable SMTP authentication
    $mail->Username = $app['smtp_email'];                     // SMTP username
    $mail->Password = $app['smtp_password'];                              // SMTP password
    $mail->SMTPSecure = $app['smtp_secure'];        // Enable TLS encryption; `PHPMailer::ENCRYPTION_SMTPS` also accepted
    $mail->Port = $app['smtp_port'];                                // TCP port to connect to

  // Envoi de l'email de confirmation
  $to = $email;
  // Vérification si c'est une activation ou recupération de compte
  if ($resend) {  // Si la valeur n'a pas changé (false)
    $subject = "Reinitialisation de mot de passe";
    $message = "Bonjour ,\r\n\r\n";
    $message .= "Bienvenue sur la pateforme ".$app['name']."! \n";
    $req = 'activate_reset.php?reset_code='.$activation_code;
    $message .= " Pour réinitialiser votre mot de passe, veuillez cliquer sur le lien suivant : \r\n";
  }else {
    $subject = "Activation de votre compte";
    $message = "Bonjour ,\r\n\r\n";
    $message .= "Bienvenue sur la pateforme ".$app['name']."! \n";
    $req ='activate.php?code='.$activation_code;
    $message .= "Pour activer votre compte, veuillez cliquer sur le lien suivant : \r\n";

  }
  $message .= $app['url'].$req. "\r\n\r\n";
  $message .= "Cordialement,\r\n";
  $message .= "L'équipe de ".$app['name'];

  $mail->setFrom($app['smtp_email'], $app['name']);
  $mail->addAddress($to);
  $mail->Subject = $subject;
  $mail->Body = $message;

    $mail->send();
    return true;
  } catch (Exception $e) {
    return false;
  }
}

// Email d'invitation
function user_send_invitation_email($email, $app, $expeditor) {
  $mail = new PHPMailer(true);

  try {
    //Server settings
    $mail->SMTPDebug = 0;                      // Enable verbose debug output
    $mail->isSMTP();                                            // Send using SMTP
    $mail->Host = $app['smtp_host'];                    // Set the SMTP server to send through
    $mail->SMTPAuth = $app['smtp_auth'];                                   // Enable SMTP authentication
    $mail->Username = $app['smtp_email'];                     // SMTP username
    $mail->Password = $app['smtp_password'];                              // SMTP password
    $mail->SMTPSecure = $app['smtp_secure'];        // Enable TLS encryption; `PHPMailer::ENCRYPTION_SMTPS` also accepted
    $mail->Port = $app['smtp_port'];                                // TCP port to connect to

    // Envoi de l'email de confirmation
    $to = $email;
    // Vérification si c'est une activation ou recupération de compte
    $subject = "Invitation à la plateforme Taskify";
    $message = "Bonjour ,\r\n\r\n";
    $message .= ucfirst($expeditor);
    $message .= " vous a invité à rejoindre son équipe sur ".$app['name']."! \n";
    $req = 'signup.php';
    $message .= "Pour vous inscrire à la plateforme Taskify, veuillez cliquer sur le lien suivant : \r\n";
    $message .= $app['url'].$req. "\r\n\r\n";
    $message .= "Cordialement,\r\n";
    $message .= "L'équipe de ".$app['name'];

    $mail->setFrom($app['smtp_email'], $app['name']);
    $mail->addAddress($to);
    $mail->Subject = $subject;
    $mail->Body = $message;

      $mail->send();
      return true;
  } catch (Exception $e) {
    return false;
  }
}



// Créer un compte
function user_create_account($bdd, $name, $email, $password, $activation_code, $app) {
  
    // Vérifier si l'adresse e-mail est déjà utilisée
    $result = user_search_by_email($bdd,$email);
  
    if ($result) {
      $errors = 'Cette adresse e-mail est déjà utilisée.';
      return $errors;
    }
  
    // Si l'adresse e-mail n'est pas déjà utilisée, créer un nouvel utilisateur
    if (!isset($errors)) {
      

        // insertion du nouvel utilisateur dans la base de données
        $query = $bdd->prepare('INSERT INTO users (name, email, password, activation_code) VALUES (:name, :email, :password, :activation_code)');
        $query->bindValue(':name', $name);
        $query->bindValue(':email', $email);
        $query->bindValue(':password', password_hash($password, PASSWORD_DEFAULT));
        $query->bindValue(':activation_code', $activation_code);
        $result = $query->execute();
        $lastInserted = $bdd->lastInsertId();
        
        if ($result) {
            // envoi de l'email de confirmation d'activation
            $result = user_send_confirmation_email($email, $activation_code, $app);
            if (!$result) {
                $errors = "Erreur lors de l'envoi du mail. Veuillez réessayer s'il vous plaît.";
                // Supprimer l'invitation de la table tasks_invitations
                $stmt = $bdd->prepare("DELETE FROM users WHERE id = ? ");
                $stmt->execute([$lastInserted]);
                return $errors;
            }else {
              return false; // Pas d'erreur
            }
        }else {
            $errors = "Erreur lors de l'ajout de l'utilisateur à notre base de données \n 
            Veuillez réessayer s'il vous plaît.";
            return $errors;
        }
  
      
    }
  
    $errors = "Erreur inconnue. Réessayez s'il vous plaît.";
    return $errors;
  }
  
  function user_account_activate($bdd, $user_id){
    $stmt = $bdd->prepare("UPDATE users SET status = 1, activation_code = ? WHERE id = ?");
    $activate = $stmt->execute([ NULL, $user_id]);
    if ($activate) {
      return true;
    }
  }

  function user_forgot_password($bdd, $email, $app, $resend = false) {
    // Vérification de l'existence de l'email de l'utilisateur
    $user = user_search_by_email($bdd, $email);
    if(!$user) {
        return "L'adresse email n'a pas été trouvée.";
    }
    // Générer le code d'activation
    $activation_code = bin2hex(random_bytes(16));

    // Ajouter le code d'activation et désactiver le statut du compte
    $stmt = $bdd->prepare("UPDATE `users` SET `activation_code` = :activation_code, `status` = 0 WHERE `email` = :email");
    $stmt->bindParam(':activation_code', $activation_code);
    $stmt->bindParam(':email', $email);
    $stmt->execute();
    
    // Envoi de l'email de récupération de compte
    $send_reset_email = user_send_confirmation_email($email, $activation_code, $app , true);
    if(!$send_reset_email) {
        return "Erreur lors de l'envoi de l'email de récupération de compte.";
    }
    
    return null;
}

// Vérifier le code d'activatio
function user_check_activation_code($bdd, $activation_code) {
  // Vérifier que le code d'activation existe en base de données et n'est pas expiré
  $stmt = $bdd->prepare("SELECT * FROM users WHERE activation_code = :activation_code AND status = 0 ");
  $stmt->execute(['activation_code' => $activation_code]);
  $user = $stmt->fetch(PDO::FETCH_ASSOC);

  if (!$user) {
    return false; // Le code d'activation n'existe pas ou a expiré
  }

  return $user; // Retourne l'email de l'utilisateur associé au code d'activation
}

function user_update_password($bdd, $email, $new_password, $confirm_password) {
  // Vérification que les mots de passe sont identiques
  if ($new_password !== $confirm_password) {
    return "Les mots de passe ne correspondent pas.";
  }

  // Vérification que le nouveau mot de passe ne correspond pas à l'ancien
  $user = user_search_by_email($bdd, $email);
  if ($user) {
    if (password_verify($new_password, $user['password'])) {
      return "Le nouveau mot de passe doit être différent de l'ancien.";
    }
  }

  if(strlen($new_password) < 6) {
    return 'Le mot de passe doit avoir au moins 6 caractères.';
  }
  
  // Ajouter nouveau mot de passe, changer le status et enlever le code de vérification
  $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
  $query = "UPDATE users SET password = :password, status = 1, activation_code = NULL WHERE email = :email";
  $stmt = $bdd->prepare($query);
  $stmt->bindParam(':password', $hashed_password);
  $stmt->bindParam(':email', $email);
  $stmt->execute();

  return null;
}

// Modifier Informations de profile
function user_modify_infos($bdd, $userID, $name, $birthday, $country, $city, $job, $picture)
{
    // Vérifier si une image a été sélectionnée
    if (!empty($picture['name'])) {
        // Récupérer l'extension de l'image
        $extension = pathinfo($picture['name'], PATHINFO_EXTENSION);

        // Chemin de destination pour enregistrer l'image
        $destination = 'assets/images/profiles/profile-' . $userID . '.' . $extension;
        $picture_name = 'profile-' . $userID . '.' . $extension;

        // Enregistrer l'image dans le dossier de destination
        move_uploaded_file($picture['tmp_name'], $destination);

        try {
          // Mettre à jour le chemin de l'image dans la base de données
          $stmt = $bdd->prepare("UPDATE users SET name = ?, birthday = ?, country = ?, city = ?, job = ?, picture = ? WHERE id = ?");
          $stmt->execute([$name, $birthday, $country, $city, $job, $picture_name, $userID]);
          return true;
        } catch (Throwable $th) {
          return false;
        }
    } else {
        try {
          // Pas d'image sélectionnée, mettre à jour les autres informations sans modifier l'image
          $stmt = $bdd->prepare("UPDATE users SET name = ?, birthday = ?, country = ?, city = ?, job = ? WHERE id = ?");
          $stmt->execute([$name, $birthday, $country, $city, $job, $userID]);
          return true;
        } catch (Throwable $th) {
          return false;
        }
    }
}


// INSCRIPTION À LA NEWSLETTER
function user_newsletter_subscription($bdd, $email) {
  try {
      // Vérifie si l'utilisateur est déjà inscrit
      $stmt = $bdd->prepare("SELECT * FROM newsletter_subscribers WHERE email = ?");
      $stmt->execute([$email]);
      $user = $stmt->fetch(PDO::FETCH_ASSOC);
      if ($user) {
          // L'utilisateur est déjà inscrit
          $error = "L'utilisateur avec l'adresse e-mail " . $email . " est déjà inscrit à la newsletter.";
          return $error;
      } else {
          // L'utilisateur n'est pas encore inscrit, on l'ajoute à la table
          $stmt = $bdd->prepare("INSERT INTO newsletter_subscribers (email) VALUES (?)");
          $stmt->execute([$email]);
          $success = "L'utilisateur avec l'adresse e-mail " . $email . " a été inscrit avec succès à la newsletter.";
          return $success;
      }
  } catch(PDOException $e) {
      // En cas d'erreur, on affiche le message d'erreur
      echo "Erreur : " . $e->getMessage();
      return false;
  }
}

// Créer une équipe par défaut pour l'utilisateur connecté
function user_default_team($bdd, $created_by, $creator_name) {
  // Vérifier si l'utilisateur a déjà une équipe
  $stmt = $bdd->prepare("SELECT COUNT(*) as teamNumber FROM teams WHERE created_by = ?");
  $stmt->execute([$created_by]);
  $row = $stmt->fetch(PDO::FETCH_ASSOC);
  $teamCount = $row['teamNumber'];

  if ($teamCount == 0) {
    // Créer une équipe par défaut pour l'utilisateur
    $teamName = 'Équipe de '. $creator_name;
    $teamDescription = 'Cette équipe a été créée par défaut pour l\'utilisateur ' . $creator_name . '.';
    
    $stmt = $bdd->prepare("INSERT INTO teams (team_name, description, created_by) VALUES (?, ?, ?)");
    $stmt->execute([$teamName, $teamDescription, $created_by]);

    // Récupérer l'ID de l'équipe nouvellement créée
    $teamID = $bdd->lastInsertId();

    // Ajouter l'utilisateur à l'équipe en tant que membre
    $stmt = $bdd->prepare("INSERT INTO team_members (team_id, user_id) VALUES (?, ?)");
    $stmt->execute([$teamID, $created_by]);

    // Retourner l'ID de l'équipe créée
    return $teamID;
  }

  // Retourner null si l'utilisateur a déjà une équipe
  return null;
}


// Afficher tous les équipes de l'utilisateur connecté
function user_get_teams($bdd, $id) {
  $stmt = $bdd->prepare("SELECT teams.id, teams.team_name, teams.description, users.name AS created_by, team_members.role
                          FROM teams
                          INNER JOIN team_members ON teams.id = team_members.team_id
                          INNER JOIN users ON teams.created_by = users.id
                          WHERE teams.created_by = ? OR team_members.user_id = ?
                          GROUP BY teams.id");
  $stmt->execute([$id, $id]);
  $teams = $stmt->fetchAll();
  return $teams;
}


// Récupération des tâches de l'utilisateur
function user_get_tasks($bdd, $id) {
    $stmt = $bdd->prepare("SELECT tasks.id, tasks.designation, tasks.created_by, tasks.created_at, tasks.status, tasks.start_date, tasks.end_date, users.name as created_by, task_assignments_users.role
                            FROM tasks 
                            LEFT JOIN task_assignments_users ON tasks.id = task_assignments_users.task_id
                            LEFT JOIN users ON tasks.created_by = users.id
                            WHERE task_assignments_users.user_id = ?
                            OR tasks.created_by = ?
                            GROUP BY tasks.id
                            ORDER BY tasks.end_date DESC
                            ");
    $stmt->execute([$id, $id]);
    $tasks = $stmt->fetchAll();
    return $tasks;
}

// Récupération des tâches de l'utilisateur
function user_get_last_tasks($bdd, $id) {
  $stmt = $bdd->prepare("SELECT tasks.id, tasks.designation, tasks.created_by, tasks.created_at, tasks.status, tasks.start_date, tasks.end_date, users.name as created_by, task_assignments_users.role
                          FROM tasks 
                          LEFT JOIN task_assignments_users ON tasks.id = task_assignments_users.task_id
                          LEFT JOIN users ON tasks.created_by = users.id
                          WHERE task_assignments_users.user_id = ?
                          OR tasks.created_by = ?
                          GROUP BY tasks.id
                          ORDER BY tasks.end_date DESC 
                          LIMIT 3
                          ");
  $stmt->execute([$id, $id]);
  $tasks = $stmt->fetchAll();
  return $tasks;
}

// Recupérer les membres de mes équipes
function user_get_all_my_contacts($bdd, $user_id) {
  $stmt = $bdd->prepare("SELECT DISTINCT users.id, users.name, users.email, team_members.role, teams.created_by FROM users 
                          INNER JOIN team_members ON users.id = team_members.user_id 
                          INNER JOIN teams ON team_members.team_id = teams.id 
                          WHERE teams.created_by = ? OR team_members.user_id = ? GROUP BY users.id ");
  $stmt->execute([$user_id, $user_id]);
  $members = $stmt->fetchAll(PDO::FETCH_ASSOC);
  return $members;
}

// Récupérer les notifications de l'utilisateur
function user_set_notifications($bdd, $user_id) {
  try {
      // Sélectionner les notifications des tâches dont l'utilisateur est membre
      $stmt = $bdd->prepare("SELECT n.id, n.created_by, n.task_id, n.type, n.message, n.created_at
                            FROM notifications n
                            INNER JOIN task_assignments_users t ON n.task_id = t.task_id AND t.user_id = ?
                            WHERE n.type = 'update' OR n.type = 'comment' OR n.type = 'deadline'
                            ORDER BY n.created_at DESC ");
      $stmt->execute([$user_id]);
      $notifications = $stmt->fetchAll(PDO::FETCH_ASSOC);

      // Ajouter l'utilisateur dans les vues des tâches correspondantes
      foreach ($notifications as $notification) {
          $notification_id = $notification['id'];
          $stmtView = $bdd->prepare("INSERT INTO notification_views (notification_id, user_id, seen)
                                     SELECT ?, ?, 0
                                     WHERE NOT EXISTS (
                                         SELECT 1
                                         FROM notification_views
                                         WHERE notification_id = ? AND user_id = ?
                                     )");
          $stmtView->execute([$notification_id, $user_id, $notification_id, $user_id]);
      }

      return $notifications;
  } catch (Throwable $th) {
      return $th;
  }
}

// Récupérer les notifications non vues d'un utilisateur
function user_get_unread_notifications($bdd, $user_id) {
  try {
      // Sélectionner les notifications non vues de l'utilisateur
      $stmt = $bdd->prepare("SELECT n.id, n.created_by, n.task_id, n.type, n.message, n.created_at
                            FROM notifications n
                            INNER JOIN notification_views v ON n.id = v.notification_id
                            WHERE v.user_id = ? AND v.seen = 0
                            ORDER BY n.created_at DESC");
      $stmt->execute([$user_id]);
      $notifications = $stmt->fetchAll(PDO::FETCH_ASSOC);

      return $notifications;
  } catch (Throwable $th) {
      return false;
  }
}

// Compter le nombre de notifications non vues d'un utilisateur
function user_count_unread_notifications($bdd, $user_id) {
  try {
      // Compter les notifications non vues de l'utilisateur
      $stmt = $bdd->prepare("SELECT COUNT(*) AS count
                            FROM notifications n
                            INNER JOIN notification_views v ON n.id = v.notification_id
                            WHERE v.user_id = ? AND v.seen = 0");
      $stmt->execute([$user_id]);
      $result = $stmt->fetch(PDO::FETCH_ASSOC);

      if ($result) {
          return $result['count'];
      } else {
          return 0;
      }
  } catch (Throwable $th) {
      return false;
  }
}

// Marquer une notification comme vue pour un utilisateur et une tâche spécifiques
function user_notification_viewed($bdd, $user_id, $task_id) {
  try {
    $stmt = $bdd->prepare("UPDATE notification_views SET seen = 1 WHERE user_id = ? AND notification_id IN (SELECT id FROM notifications WHERE task_id = ?)");
    $stmt->execute([$user_id, $task_id]);
    return true;
  } catch (Throwable $th) {
    return $th;
  }
}



// Afficher les membres d'une tâche
function task_show_members($bdd, $task_id) {
  $stmt = $bdd->prepare("SELECT users.id, users.name, users.email,task_assignments_users.role , task_assignments_users.state, task_assignments_users.member_file, task_assignments_users.member_text 
                          FROM users
                          INNER JOIN task_assignments_users ON users.id = task_assignments_users.user_id
                          WHERE task_assignments_users.task_id = ? ");
  $stmt->execute([$task_id]);
  $members = $stmt->fetchAll();
  return $members;
}

// Récupération des role de l'utilisateur dans la tâche
function task_get_my_role($bdd, $user_id, $task_id) {
  $stmt = $bdd->prepare("SELECT role FROM task_assignments_users WHERE task_id = ? AND user_id = ?");
  $stmt->execute([$task_id, $user_id]);
  $row = $stmt->fetch(PDO::FETCH_ASSOC);

  if ($row) {
      $role = $row['role'];
      return $role;
  }

  return null;
}

// Voir le texte envoyé par un membre spécifique
function task_get_member_text($bdd, $memberID, $taskID) {
  $stmt = $bdd->prepare("SELECT member_text FROM task_assignments_users WHERE task_id = ? AND user_id = ?");
  $stmt->execute([$taskID, $memberID]);
  $row = $stmt->fetch(PDO::FETCH_ASSOC);

  if ($row) {
      $text = $row['member_text'];
      return $text;
  }

  return null;
}

// Voir le fichier envoyé par un membre spécifique
function task_get_member_file($bdd, $memberID, $taskID) {
  $stmt = $bdd->prepare("SELECT member_file FROM task_assignments_users WHERE task_id = ? AND user_id = ?");
  $stmt->execute([$taskID, $memberID]);
  $row = $stmt->fetch(PDO::FETCH_ASSOC);

  if ($row) {
      $file = $row['member_file'];
      return $file;
  }

  return null;
}


// Recupérer mon état dans la tâche
function task_show_my_state($bdd, $user_id, $task_id) {
  $stmt = $bdd->prepare("SELECT state FROM task_assignments_users WHERE task_id = ? AND user_id = ?");
  $stmt->execute([$task_id, $user_id]);
  $row = $stmt->fetch(PDO::FETCH_ASSOC);

  if ($row) {
      $state = $row['state'];

      if ($state == 0) {
          return false;
      } elseif ($state == 1) {
          return true;
      } 
  }

  return false;
}


// tache par ID
function task_get_by_id($bdd, $id) {
  $stmt = $bdd->prepare("SELECT * FROM tasks INNER JOIN users ON tasks.created_by = users.id WHERE tasks.id = ?");
  $stmt->execute([$id]);
  $task = $stmt->fetch(PDO::FETCH_ASSOC);
  return $task;
}

// Mettre à jour le status des tâches selon la date
function tasks_status_update($bdd) {
  $currentDate = date('Y-m-d');

  // Mettre à jour le statut des tâches en cours ou en attente
  $stmt = $bdd->prepare("UPDATE tasks SET status = 
      CASE
          WHEN start_date > ? AND end_date > ? THEN 'En attente'
          WHEN start_date <= ? AND end_date > ? THEN 'En cours'
          WHEN end_date <= ? AND status != 'Suspendue' THEN 'Terminée'
          ELSE status
      END
  ");
  $stmt->execute([$currentDate, $currentDate, $currentDate, $currentDate, $currentDate]);

  $affectedRows = $stmt->rowCount();

  return $affectedRows;
}


// Modifier les infos d'une tâche
function task_modify_infos($bdd, $task_id, $designation, $description, $start_date, $end_date, $file_required, $text_required ) {
  $currentDatetime = date('Y-m-d:H:m:s');
  // Récupérer le nom de l'utilisateur qui a effectué la modification
  $stmtUser = $bdd->prepare("SELECT id, name FROM users WHERE id = (SELECT created_by FROM tasks WHERE id = ?) ");
  $stmtUser->execute([$task_id]);
  $user = $stmtUser->fetch(PDO::FETCH_ASSOC);
  $createdByName = $user['name'];
  $createdById = $user['id'];

  // Récupérer le nom de la tâche
  $stmtTask = $bdd->prepare("SELECT designation FROM tasks WHERE id = ?");
  $stmtTask->execute([$task_id]);
  $task = $stmtTask->fetch(PDO::FETCH_ASSOC);
  $taskName = $task['designation'];

  // Mettre à jour les informations de la tâche
  $stmt = $bdd->prepare("UPDATE tasks SET designation = ?, description = ?, start_date = ?, end_date = ?, file_required = ?, text_required = ? WHERE id = ?");
  $stmt->execute([$designation, $description, $start_date, $end_date, $file_required, $text_required, $task_id]);

  $affectedRows = $stmt->rowCount();

  if ($affectedRows >= 1) {
      // Créer le message de notification
      $notificationMessage = $createdByName . " a modifié la tâche " . $taskName;

      // Insérer la notification dans la table des notifications
      $stmtNotification = $bdd->prepare("INSERT INTO notifications (created_by, task_id, type, message, created_at) VALUES (?, ?, 'update', ?, ?)");
      $stmtNotification->execute([$createdById, $task_id, $notificationMessage, $currentDatetime]);

      return true;
  } else {
      return false;
  }
}


// Vérifier si jl'utilisateur est dans une tâch spécifique
function task_verify_me($bdd, $userID, $taskID){
  // Rechercher les invitations en attente pour l'utilisateur
  $stmt = $bdd->prepare("SELECT user_id FROM task_assignments_users WHERE user_id = ? AND task_id = ?");
  $stmt->execute([$userID, $taskID]);
  $verify = $stmt->fetchAll(PDO::FETCH_ASSOC);
  if ($verify) {
    return true;
  }
  return false;
}

// Ajouter un membre à la tâche
function task_add_member($bdd, $member_id, $task_id) {
  $stmt = $bdd->prepare("INSERT INTO task_assignments_users (task_id, user_id) VALUES (?, ?)");
  $stmt->execute([$task_id, $member_id]);
  return true;
}

// Supprimer un membre de la tâche
function task_del_member($bdd, $member_id, $task_id) {
  $stmt = $bdd->prepare("DELETE FROM task_assignments_users WHERE task_id = ? AND user_id = ? ");
  $stmt->execute([$task_id, $member_id]);
}

// Modifier role d'un membre dans la tâche
function task_change_member_role($bdd, $member_id, $task_id, $role) {
  $stmt = $bdd->prepare("UPDATE task_assignments_users SET role = ? WHERE task_id = ? AND user_id = ? ");
  $stmt->execute([$role, $task_id, $member_id]);
}

// Ajouter une nouvelle tâche
function task_add($bdd, $designation, $description, $start_date, $end_date, $created_by, $file_required, $text_required) {
  $currentDate = date('Y-m-d');
  $stmt = $bdd->prepare("INSERT INTO tasks (designation, description, created_by, created_at, start_date, end_date, file_required, text_required, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'En attente' )");
  $stmt->execute([$designation, $description, $created_by, $currentDate, $start_date, $end_date, $file_required, $text_required]);
  $lastID = $bdd->lastInsertId();
  task_asign_creator($bdd, $lastID, $created_by);
  
  return $lastID;
}

// Ajouter créateur à la tàche qu'il a créé avec role admin
function task_asign_creator($bdd, $task_id, $creator_id) {
  // Vérifier si la tâche existe et si le créateur est associé à cette tâche
  $stmt = $bdd->prepare("SELECT * FROM tasks WHERE id = ? AND created_by = ?");
  $stmt->execute([$task_id, $creator_id]);
  $task = $stmt->fetch(PDO::FETCH_ASSOC);
  
  if ($task) {
    // Mettre à jour le rôle du créateur à 'admin' dans la table task_assignments_users
    $stmt = $bdd->prepare("INSERT INTO task_assignments_users (task_id, user_id, role) VALUES (?, ?, 'admin')");
    $stmt->execute([$task_id, $creator_id]);
    
    return true; // Retourner true pour indiquer que l'assignation du créateur a été effectuée avec succès
  }
  
  return false; // Retourner false si la tâche n'existe pas ou si le créateur n'est pas associé à cette tâche
}

// Ajouter nom fichier du créateur
function task_add_creator_filename($bdd, $file_name, $task_id){
  // Mettre à jour le champ creator_file dans la base de données avec le nom du fichier
  $stmt = $bdd->prepare("UPDATE tasks SET creator_file = ? WHERE id = ?");
  $stmt->execute([$file_name, $task_id]);
}
// Recupérer nom du fichier du créateur
function task_get_creator_filename($bdd, $task_id) {
  $stmt = $bdd->prepare("SELECT creator_file FROM tasks WHERE id = ?");
  $stmt->execute([$task_id]);
  $result = $stmt->fetch(PDO::FETCH_ASSOC);
  
  if ($result && !empty($result['creator_file'])) {
      return $result['creator_file'];
  } else {
      return null;
  }
}

// Suspendre une tâche
function task_suspend($bdd, $task_id) {
  $currentDate = date('Y-m-d');
  $stmt = $bdd->prepare("UPDATE tasks SET status = 'Suspendue', end_date = ? WHERE id = ?");
  $stmt->execute([$currentDate, $task_id]);
}

// Supprimer une tâche
function task_delete($bdd, $task_id) {
  // Supprimer les membres de la tâche
  $stmt = $bdd->prepare("DELETE FROM task_assignments_users WHERE task_id = ?");
  $stmt->execute([$task_id]);
  
  // Supprimer les fichiers associés
  $file_prefix = $task_id . '_';
  $file_directory = 'assets/files/tasks/';
  
  // Récupérer la liste des fichiers commençant par le préfixe de la tâche
  $file_pattern = $file_directory . $file_prefix . '*';
  $files = glob($file_pattern);
  
  // Supprimer les fichiers
  foreach ($files as $file) {
    if (is_file($file)) {
      unlink($file);
    }
  }
  
  // Supprimer la tâche
  $stmt = $bdd->prepare("DELETE FROM tasks WHERE id = ?");
  $stmt->execute([$task_id]);
  
  return true;
}

// Validation de Tâche pour un membre
function task_validation($bdd, $file, $text, $task_id, $user_id) {
  $currentDatetime = date('Y-m-d:H:m:s');
  // Récupérer le nom du créateur de la tâche
  $stmtCreator = $bdd->prepare("SELECT name FROM users WHERE id = ?");
  $stmtCreator->execute([$user_id]);
  $creator = $stmtCreator->fetch(PDO::FETCH_ASSOC);
  $creatorName = $creator['name'];

  // Récupérer le nom de la tâche
  $stmtTask = $bdd->prepare("SELECT designation FROM tasks WHERE id = ?");
  $stmtTask->execute([$task_id]);
  $task = $stmtTask->fetch(PDO::FETCH_ASSOC);
  $taskName = $task['designation'];

  if ($file) {
      $file_name = $file;
      try {
          // Enregistrement du nom du fichier dans la table des assignations des tâches
          $stmt = $bdd->prepare("UPDATE task_assignments_users SET member_file = ? WHERE task_id = ? AND user_id = ?");
          $stmt->execute([$file_name, $task_id, $user_id]);
      } catch (Throwable $th) {
          return false;
      }
  }

  if ($text) {
      try {
          // Enregistrement du texte dans la base de données
          $stmt = $bdd->prepare("UPDATE task_assignments_users SET member_text = ? WHERE task_id = ? AND user_id = ?");
          $stmt->execute([$text, $task_id, $user_id]);
      } catch (Throwable $th) {
          return false;
      }
  }

  try {
      // Mise à jour du statut (1) dans la table des assignations des tâches
      $stmt = $bdd->prepare("UPDATE task_assignments_users SET state = 1 WHERE task_id = ? AND user_id = ?");
      $stmt->execute([$task_id, $user_id]);
  } catch (Throwable $th) {
      return false;
  }

  // Créer le message de notification
  $notificationMessage = $creatorName . " a validé la tâche " . $taskName;

  // Insérer la notification dans la table des notifications
  $stmtNotification = $bdd->prepare("INSERT INTO notifications (created_by, task_id, type, message, created_at) VALUES (?, ?, 'deadline', ?, ?)");
  $stmtNotification->execute([$user_id, $task_id, $notificationMessage, $currentDatetime]);

  return true;
}

// Vérifier l'accomplissement d'une tâche 
function task_verify_member_state($bdd) {
  // Récupérer toutes les tâches
  $stmt = $bdd->query("SELECT * FROM tasks");
  $tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);

  foreach ($tasks as $task) {
      $taskId = $task['id'];
      $textRequired = $task['text_required'];
      $fileRequired = $task['file_required'];

      // Récupérer les membres assignés à la tâche
      $stmt = $bdd->prepare("SELECT * FROM task_assignments_users WHERE task_id = ?");
      $stmt->execute([$taskId]);
      $members = $stmt->fetchAll(PDO::FETCH_ASSOC);

      foreach ($members as $member) {
          $memberId = $member['user_id'];
          $memberState = $member['state'];
          $memberText = $member['member_text'];
          $memberFile = $member['member_file'];

          // Vérifier si la tâche n'est pas accomplie
          if (($textRequired && empty($memberText)) || ($fileRequired && empty($memberFile))) {
              // Remettre le statut du membre à 0
              if ($memberState != 0) {
                  $stmt = $bdd->prepare("UPDATE task_assignments_users SET state = 0 WHERE task_id = ? AND user_id = ?");
                  $stmt->execute([$taskId, $memberId]);
              }
          }
      }
  }
}

// Récupérer les commentaires d'une tâche
function task_get_comments($bdd, $taskID) {
  $stmt = $bdd->prepare("SELECT comments.comment, users.name, comments.comment_date FROM comments INNER JOIN users ON comments.user_id = users.id WHERE comments.task_id = ? ORDER BY comments.comment_date DESC ");
  $stmt->execute([$taskID]);
  return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Ajouter un commentaire à une tâche
function task_add_comment($bdd, $userID, $taskID, $comment) {
  $currentDatetime = date('Y-m-d:H:m:s');
  $stmt = $bdd->prepare("INSERT INTO comments (task_id, user_id, comment, comment_date) VALUES (?, ?, ?, ?)");
  $stmt->execute([$taskID, $userID, $comment, $currentDatetime]);
  
  // Récupérer le nom de l'utilisateur
  $stmtUser = $bdd->prepare("SELECT name FROM users WHERE id = ?");
  $stmtUser->execute([$userID]);
  $user = $stmtUser->fetch(PDO::FETCH_ASSOC);
  $userName = $user['name'];
  
  // Récupérer le nom de la tâche
  $stmtTask = $bdd->prepare("SELECT designation FROM tasks WHERE id = ?");
  $stmtTask->execute([$taskID]);
  $task = $stmtTask->fetch(PDO::FETCH_ASSOC);
  $taskName = $task['designation'];
  
  // Créer le message de notification
  $notificationMessage = $userName . " a commenté la tâche " . $taskName;
  
  // Insérer la notification dans la table des notifications
  $stmtNotification = $bdd->prepare("INSERT INTO notifications (created_by, task_id, type, message, created_at) VALUES (?, ?, 'comment', ?, ? )");
  $stmtNotification->execute([$userID, $taskID, $notificationMessage, $currentDatetime]);
}



// Réinitialiser l'accomplissement d'une tâche
function task_reinit_all_member_state($bdd, $task_id){
  // Mise à jour status (0) dans la table des assignations des tâches
  try {
    $stmt = $bdd->prepare("UPDATE task_assignments_users SET state = 0 WHERE task_id = ? ");
  $stmt->execute([$task_id]); 
  return 1;
  } catch (Throwable $th) {
    return 0;
  }
}

// recupérer tous mes coéquipiers
function team_get_by_id($bdd, $teamID) {
  $stmt = $bdd->prepare("SELECT * FROM teams INNER JOIN users ON teams.created_by = users.id WHERE teams.id = ?");
  $stmt->execute([$teamID]);
  $row = $stmt->fetch(PDO::FETCH_ASSOC);

  return $row;
}


// Recupérer les membres d'une équipe
// Afficher les membres d'une tâche
function team_show_members($bdd, $team_id) {
  $stmt = $bdd->prepare("SELECT users.id, users.name, users.email, team_members.role 
                          FROM users
                          INNER JOIN team_members ON users.id = team_members.user_id
                          WHERE team_members.team_id = ? ");
  $stmt->execute([$team_id]);
  $members = $stmt->fetchAll();
  return $members;
}

// recupérer les membres d'une équipe
function team_this_members($bdd, $team_id) {
  $stmt = $bdd->prepare("SELECT DISTINCT users.id, users.name, users.email, team_members.role FROM users 
                          INNER JOIN team_members ON users.id = team_members.user_id 
                          INNER JOIN teams ON team_members.team_id = teams.id 
                          WHERE teams.id = ?");
  $stmt->execute([$team_id]);
  $members = $stmt->fetchAll(PDO::FETCH_ASSOC);
  return $members;
}


// Créer une nouvelle équipe
function team_add($bdd, $teamName, $description, $createdBy) {
  // Créer une nouvelle équipe
  $stmt = $bdd->prepare("INSERT INTO teams (team_name, description, created_by) VALUES (?, ?, ?)");
  $stmt->execute([$teamName, $description, $createdBy]);

  // Récupérer l'ID de l'équipe nouvellement créée
  $teamID = $bdd->lastInsertId();

  // Ajouter le créateur à l'équipe en tant que membre avec le rôle "admin"
  $stmt = $bdd->prepare("INSERT INTO team_members (team_id, user_id, role) VALUES (?, ?, 'admin')");
  $stmt->execute([$teamID, $createdBy]);

  // Retourner l'ID de l'équipe créée
  return $teamID;
}

// Ajouter un membre à l'équipe
function team_add_member($bdd, $team_id, $member_id) {
  $stmt = $bdd->prepare("INSERT INTO team_members (team_id, user_id) VALUES (?, ?)");
  $stmt->execute([$team_id, $member_id]);
  return true;
}

// Ajouter un membre à l'équipe
function team_del_member($bdd, $team_id, $member_id) {
  $stmt = $bdd->prepare("DELETE FROM team_members WHERE team_id = ? AND user_id = ? ");
  $stmt->execute([$team_id, $member_id]);
  return true;
}

// Changer rôle d'un membre dans une équipe
function team_change_member_role($bdd, $role, $member_id, $team_id) {
  $stmt = $bdd->prepare("UPDATE team_members SET role = ? WHERE user_id = ? AND team_id = ?  ");
  $stmt->execute([$role, $member_id, $team_id]);
}
// modifier une équipe
function team_modify($bdd, $teamID, $teamName, $description) {
  // Mettre à jour les informations de l'équipe
  $stmt = $bdd->prepare("UPDATE teams SET team_name = ?, description = ? WHERE id = ?");
  $stmt->execute([$teamName, $description, $teamID]);

  // Vérifier si des lignes ont été affectées
  if ($stmt->rowCount() > 0) {
    return true; // Mise à jour réussie
  } else {
    return false; // Aucune mise à jour effectuée
  }
}

// Supprimer une équipe
function team_delete($bdd, $teamID) {
  
  // Supprmer membres de l'équipe 
  $stmt = $bdd->prepare("DELETE FROM team_members WHERE team_id = ? ");
  $stmt->execute([$teamID]);

  // Supprmer l'équipe 
  $stmt = $bdd->prepare("DELETE FROM teams WHERE id = ? ");
  $stmt->execute([$teamID]);
}

// Récupération des role de l'utilisateur dans l'équipe
function team_get_my_role($bdd, $user_id, $team_id) {
  $stmt = $bdd->prepare("SELECT role FROM team_members WHERE team_id = ? AND user_id = ?");
  $stmt->execute([$team_id, $user_id]);
  $row = $stmt->fetch(PDO::FETCH_ASSOC);

  if ($row) {
      $role = $row['role'];
      return $role;
  }

  return null;
}

// Vérifier si jl'utilisateur est dans une équipe spécifique
function team_verify_me($bdd, $userID, $teamID){
  // Rechercher les invitations en attente pour l'utilisateur
  $stmt = $bdd->prepare("SELECT user_id FROM team_members WHERE user_id = ? AND team_id = ?");
  $stmt->execute([$userID, $teamID]);
  $verify = $stmt->fetchAll(PDO::FETCH_ASSOC);
  if ($verify) {
    return true;
  }
  return false;
}

// Fonction d'invitation à une équipe
function team_invitation($bdd, $guest_email, $team_id, $app, $expeditor) {
  // Vérifier si l'utilisateur existe
  $user = user_search_by_email($bdd, $guest_email);
  if ($user) {
    $verify = team_verify_me($bdd, $user['id'], $team_id);
      if (!$verify) {
      // Ajouter l'utilisateur à l'équipe en tant que membre
        $added = team_add_member($bdd, $team_id, $user['id']);
        if ($added) {
          return 1;
        }else {
          return 0;
        }
      } else {
        return 0;      
      }
      
  } else {
      // Envoyer une invitation par email à l'utilisateur
      $sended = user_send_invitation_email($guest_email, $app, $expeditor);
      if ($sended) {
         // Enregistrer l'invitation dans la table teams_invitations
         $stmt = $bdd->prepare("INSERT INTO teams_invitations (team_id, email) VALUES (?, ?)");
         $stmt->execute([$team_id, $guest_email]);
         return 2;
      }else {
        return 0;
      }

  }
}

// Fonction d'invitation à une tâche
function task_invitation($bdd, $guest_email, $task_id, $app, $expeditor) {
  // Vérifier si l'utilisateur existe
  $user = user_search_by_email($bdd, $guest_email);
  if ($user) {
    $verify = task_verify_me($bdd, $user['id'], $task_id);
    if (!$verify) {
        // Ajouter l'utilisateur à la tâche en tant que membre
        $added = task_add_member($bdd, $user['id'], $task_id);
        if ($added) {
          return 1;
        }else {
          return 0;
        }
      }else {
        return 0;      
      }

  } else {
      // Envoyer une invitation par email à l'utilisateur
      $sended = user_send_invitation_email($guest_email, $app, $expeditor );
      if ($sended) {
        // Enregistrer l'invitation dans la table tasks_invitations
        $stmt = $bdd->prepare("INSERT INTO tasks_invitations (task_id, email) VALUES (?, ?)");
        $stmt->execute([$task_id, $guest_email]);
        return 2;
      }else {
        return 0;
      }
  }
}

// Fonction pour rejoindre une équipe avec une invitation en attente
function join_team($bdd, $user_email, $user_id) {
  // Rechercher les invitations en attente pour l'utilisateur
  $stmt = $bdd->prepare("SELECT team_id FROM teams_invitations WHERE email = ?");
  $stmt->execute([$user_email]);
  $invitations = $stmt->fetchAll(PDO::FETCH_ASSOC);

  foreach ($invitations as $invitation) {
      // Ajouter l'utilisateur à l'équipe en tant que membre
      $verify = team_verify_me($bdd, $user_id, $invitation['team_id']);
      if (!$verify) {
        team_add_member($bdd, $invitation['team_id'], $user_id);        
      }

      // Supprimer l'invitation de la table teams_invitations
      $stmt = $bdd->prepare("DELETE FROM teams_invitations WHERE team_id = ? AND email = ?");
      $stmt->execute([$invitation['team_id'], $user_email]);
  }
}

// Fonction pour rejoindre une tâche avec une invitation en attente
function join_task($bdd, $user_email, $user_id) {
  // Rechercher les invitations en attente pour l'utilisateur
  $stmt = $bdd->prepare("SELECT task_id FROM tasks_invitations WHERE email = ?");
  $stmt->execute([$user_email]);
  $invitations = $stmt->fetchAll(PDO::FETCH_ASSOC);

  foreach ($invitations as $invitation) {
    $verify = task_verify_me($bdd, $user_id, $invitation['task_id']);
    if (!$verify) {
      // Ajouter l'utilisateur à la tâche en tant que membre
      task_add_member($bdd, $user_id, $invitation['task_id']);
    }

      // Supprimer l'invitation de la table tasks_invitations
      $stmt = $bdd->prepare("DELETE FROM tasks_invitations WHERE task_id = ? AND email = ?");
      $stmt->execute([$invitation['task_id'], $user_email]);
  }
}
