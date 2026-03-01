<?php
include 'connexion.php';

if (isset($_POST['submit'])) {
    // Récupération et sécurisation des données du formulaire
    $point_depart = mysqli_real_escape_string($connexion, trim($_POST['point_depart']));
    $point_arrivee = mysqli_real_escape_string($connexion, trim($_POST['point_arrivee']));
    $dateheure = mysqli_real_escape_string($connexion, $_POST['dateheure']);
    $image_vehicule = $_FILES['image_vehicule']['name'];
    
    // Traitement de l'image
    $chemin = "";
    $extension = explode(".", $image_vehicule);
    $vraiExtension = strtolower(end($extension));
    $tablrExt = ["jpg", "jpeg", "png", "gif"];
    
    if (in_array($vraiExtension, $tablrExt)) {
        $nomFichier = date("Y-m-d") . "." . date("H-i-s");
        $vraiNomFichier = $nomFichier . "." . $vraiExtension;
        $chemin = "images/" . $vraiNomFichier;
        $fichierTemp = $_FILES['image_vehicule']['tmp_name'];
        
        // Créer le dossier images s'il n'existe pas
        if (!is_dir('images')) {
            mkdir('images', 0777, true);
        }
        
        if (move_uploaded_file($fichierTemp, $chemin)) {
            // Vérification que les champs ne sont pas vides
            if (!empty($point_depart) && !empty($point_arrivee) && !empty($dateheure)) {

                // Insertion avec statut "en attente" par défaut
                $requete = "INSERT INTO courses (point_depart, point_arrivee, date_heure, statut, image_vehicule)
                VALUES ('$point_depart', '$point_arrivee', '$dateheure', 'en attente', '$chemin')";
                $execution = mysqli_query($connexion, $requete);

                if ($execution) {
                    header("location: ajouter_course.php?success=1");
                    exit();
                } else {
                    header("location: ajouter_course.php?error=1");
                    exit();
                }
            } else {
                header("location: ajouter_course.php?error=1");
                exit();
            }
        } else {
            header("location: ajouter_course.php?error=1");
            exit();
        }
    } else {
        header("location: ajouter_course.php?error=1");
        exit();
    }
} else {
    header("location: ajouter_course.php");
    exit();
}
?>