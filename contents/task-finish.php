<?php 
//SOUMISSION DU FORMULAIRE DE VALIDATION
if (isset($_POST['task_finish'])) {
    $taskID = $_POST['task_finish'];
    
    // Normailsation de l'ajout de données requis
    if (isset($_POST['task_finish'])) {
        $task = task_get_by_id($bdd, $taskID );

        $errors = [];
        // Vérifications des informations requises (fichier | text)
        if ($task['file_required']) {
            // Fichier requis
            if (empty($_FILES['member_file']['name'])) {
                $errors []= 'Le fichier est requis pour valider cette tâche.';
            }
            // préparation de l'Upload
            $file_name = $taskID. '_' . $user_id . '_' . $task['designation'];
            $file_extension = pathinfo($_FILES['member_file']['name'], PATHINFO_EXTENSION);
            $fileSent = $file_name . '.' . $file_extension;
            $file_path = 'assets/files/tasks/' . $fileSent;
        }
        if ($task['text_required']) {
            // Texte requis
            if (!isset($_POST['member_text']) || trim($_POST['member_text']) == '') {
                $errors []= 'Le texte est requis pour valider cette tâche.';
            }
            $textSent = $_POST['member_text'];
        }

        // Validation
        if (empty($errors)) {
            $file = isset($fileSent) ? $fileSent : NULL;
            $text = isset($textSent) ? $textSent : NULL;
    
            $validated = task_validation($bdd, $file, $text, $taskID, $user_id);
            if ($validated) {
                if ($file) {
                    // Déplacement du fichier vers le répertoire approprié
                    move_uploaded_file($_FILES['member_file']['tmp_name'], $file_path);                       
                }
                // Activation de la session
                if (session_status() == PHP_SESSION_NONE) {
                    session_start();
                }
                // Nouveau message de succès à afficher dans tasks.php avec $_SESSION['info]
                $_SESSION['info'] = 'Vous avez valider la tâche avec succès !';
                
                // GESTION DES MESSAGE
                if (isset($_SESSION['info'])) {
                    ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    
                        <strong><?= $_SESSION['info']; unset($_SESSION['info']); ?></strong> 
                    </div>
                    <?php
                }
            }else {
                $errors [] = "Erreur lors de l'enregistrement. Veuillez réessayer s'il vous plaît." ;
            }
        }
    }

    // Message d'erreur
    if (isset($errors)): 
        ?>
        <div class=" d-grid text-center alert-warning">
            <ul>
            <?php    
            foreach ($errors as $error ) {
                    echo "<li>" . $error . "</li>";
                }
            ?>
            </ul>
        </div>    
        <?php
    endif ;

//PRÉPARATION DU FORMULAIRE DE VALIDATION
}else if (isset($_GET['task_finish'])) {
    $taskID = $_GET['task_finish'];

?>
<div class="modal-body">
        <!-- Contenu du modal -->
        <table class="table">
            <?php $task = task_get_by_id($bdd, $taskID )?>
            <caption class="text-center" align="top">
                <h3><?= $task['designation']. ' : Finaliser...' ?></h3>
                <div class="mt-3"><u><b>Description</b></u> : <?= $task['description'] ?></div>
                <div class="mt-2">
                    <u><b>Créé par</b></u> : <?= $task['name'] ?> <b>le </b> <?= formatDateTime($task['created_at']) ?>
                </div>
            </caption>
        </table>
        
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <div class="card-title">
                                <span>Ajouter les informations requises pour finaliser la tâche</span>
                            </div>
                        </div>
                        <div class="card-body">                            
                            <form action="tasks.php" method="post" enctype="multipart/form-data" onsubmit="return confirm('Confirmez la validation de cette tâche ? \n NB: Cette action est irreversible. Vous ne pourrez pas modifier votre réponse.');">
                                <div class="row g-3 align-items-center">
                                    <?php if ($task['file_required']): ?>
                                        <div class="col-auto">
                                            <label for="member_file" class="form-label">
                                                <i class="fas fa-file"></i> Fichier requis :
                                            </label>
                                        </div>
                                        <div class="col-auto">
                                            <input type="file" id="member_file" name="member_file" class="form-control" required>
                                        </div>
                                    <?php endif; ?>
                                    <?php if ($task['text_required']): ?>
                                        <div class="col-auto">
                                            <label for="member_text" class="form-label">
                                                <i class="fas fa-pencil-alt"></i> Texte requis :
                                            </label>
                                        </div>
                                        <div class="col">
                                            <textarea id="member_text" name="member_text" class="form-control" required></textarea>
                                        </div>
                                    <?php endif; ?>
                                    <div class=" d-grid text-center">
                                        <input type="hidden" name="task_finish" value="<?= $taskID ?>">
                                        <button type="submit" value="Finaliser la tâche" name="task_finish_submit" class="btn btn-primary">
                                            <i class="fas fa-check"></i> Valider la tâche
                                        </button>
                                    </div>
                                    <div class=" d-grid text-center alert-warning">
                                        <ul>
                                        <?php if (isset($errors)): 
                                                foreach ($errors as $error ) {
                                                    echo "<li>" . $error . "</li>";
                                                }
                                              endif 
                                        ?>
                                        </ul>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

</div>
<?php

}
?>


