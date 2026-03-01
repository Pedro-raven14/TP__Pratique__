<?php
include "connexion.php";

// Vérifier d'abord si la connexion est réussie
if (!$connexion) {
    die("Erreur de connexion: " . mysqli_connect_error());
}

// Récupérer toutes les courses avec le nom du chauffeur
$requete = "SELECT c.course_id, c.point_depart, c.point_arrivee, c.date_heure, 
                   c.chauffeur_id, c.statut, c.image_vehicule,
                   CONCAT(ch.prenom, ' ', ch.nom) AS chauffeur
            FROM courses c
            LEFT JOIN chauffeurs ch ON c.chauffeur_id = ch.chauffeur_id
            ORDER BY c.date_heure DESC";

$execution = mysqli_query($connexion, $requete);

// Vérifier si la requête a réussi
if (!$execution) {
    die("Erreur dans la requête: " . mysqli_error($connexion));
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RAPIDO - Liste des Courses</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
</head>
<body>
    <div class="fixed-top mb-3">
        <?php include('menu.php'); ?>
    </div>

    <div class="container mt-5 pt-5">
        <div class="pt-3 mb-3 text-primary fw-bold">Liste de toutes les Courses</div>

        <!-- Alerte de succès pour suppression -->
        <?php if (isset($_GET['delete'])): ?>
        <div class="alert alert-warning alert-dismissible fade show" role="alert">
            Course supprimée avec succès !
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>

        <!-- Vérifier s'il y a des résultats -->
        <?php if (mysqli_num_rows($execution) > 0): ?>
        <table class="table table-bordered table-hover mt-3">
            <thead class="table-primary">
                <tr>
                    <th>ID</th>
                    <th>Point De Départ</th>
                    <th>Point d'Arrivée</th>
                    <th>Date et Heure</th>
                    <th>Chauffeur</th>
                    <th>Statut</th>
                    <th>Image</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($course = mysqli_fetch_assoc($execution)): ?>
                <tr>
                    <td><?php echo $course['course_id']; ?></td>
                    <td><?php echo htmlspecialchars($course['point_depart']); ?></td>
                    <td><?php echo htmlspecialchars($course['point_arrivee']); ?></td>
                    <td><?php echo date('d/m/Y H:i', strtotime($course['date_heure'])); ?></td>
                    <td><?php echo !empty($course['chauffeur']) ? htmlspecialchars($course['chauffeur']) : "Non affecté"; ?></td>
                    <td>
                        <?php 
                        // Afficher le statut avec une couleur
                        $badge_class = '';
                        if ($course['statut'] == 'en attente') $badge_class = 'bg-warning';
                        else if ($course['statut'] == 'en cours') $badge_class = 'bg-primary';
                        else if ($course['statut'] == 'terminé') $badge_class = 'bg-success';
                        ?>
                        <span class="badge <?php echo $badge_class; ?>"><?php echo $course['statut']; ?></span>
                    </td>
                    <td>
                        <?php if (!empty($course['image_vehicule'])): ?>
                        <img src="<?php echo $course['image_vehicule']; ?>" alt="Véhicule" style="width:50px; height:40px; object-fit:cover;">
                        <?php else: ?>
                        <span class="text-muted">Pas d'image</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="modifier_course.php?id=<?php echo $course['course_id']; ?>" class="btn btn-sm btn-warning">Modifier</a>
                        <a href="supprimer_course.php?id=<?php echo $course['course_id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Voulez-vous vraiment supprimer cette course?')">Supprimer</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <?php else: ?>
        <div class="alert alert-info">
            Aucune course trouvée.
        </div>
        <?php endif; ?>
    </div>

    <script src="js/bootstrap.bundle.min.js"></script>
</body>
</html>