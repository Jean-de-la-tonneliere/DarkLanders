<?php
session_start();
$isAdmin = !empty($_SESSION["admin_authenticated"]);
?>

<!DOCTYPE html>
<html lang="fr" data-bs-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Dark Landers - Administration</title>

    <!-- Bootstrap first, our stylesheet LAST so it can override Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow:wght@400;500;600&family=Special+Elite&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../styles/styles.css">
</head>

<body class="d-flex flex-column min-vh-100">

    <header>
        <nav class="navbar navbar-expand-lg sticky-top">
            <div class="container-fluid">

                <a class="navbar-brand" href="index.php">
                    <img src="../../assets/logos/dark_landers_logo_nobackground.png" alt="Dark Landers - retour à l'accueil">
                </a>

                <button class="navbar-toggler custom-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false"
                    aria-label="Ouvrir le menu">

                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
                    <div class="navbar-nav ms-auto mx-auto align-items-lg-center">
                        <a class="nav-link" href="index.php">Accueil</a>
                        <a class="nav-link" href="index.php#about">Qui sommes-nous ?</a>
                        <a class="nav-link" href="index.php#to-come">Concerts à venir</a>
                        <a class="nav-link" href="index.php#performance-videos">Prestations</a>
                        <a class="nav-link" href="index.php#song-list">Répertoire</a>
                        <a class="nav-link" href="index.php#contact">Contactez-nous</a>
                    </div>
                </div>

            </div>
        </nav>
    </header>

    <main class="main flex-grow-1">

        <section class="container py-5">
            <?php if (!$isAdmin): ?>
                <!-- LOGIN FORM -->
                <div class="login-card">
                    <div class="card">
                        <div class="card-body p-4 p-md-5">

                            <h1 class="h3 mb-4">Accès administrateur</h1>

                            <?php if (isset($_GET["error"])): ?>
                                <div class="alert alert-danger" role="alert">
                                    Mot de passe incorrect, veuillez réessayer.
                                </div>
                            <?php endif; ?>

                            <form action="../api/admin.php" method="POST">

                                <div class="mb-4">
                                    <label for="adminPassword" class="form-label">
                                        Mot de passe
                                    </label>

                                    <input
                                        type="password"
                                        class="form-control"
                                        id="adminPassword"
                                        name="password"
                                        autocomplete="current-password"
                                        autofocus
                                        required>
                                </div>

                                <button type="submit" class="btn btn-primary w-100 py-2">
                                    Connexion
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

            <?php else: ?>

                <!-- ADMIN DASHBOARD -->
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                    <h1 class="admin-title">Administration du site</h1>
                    <a href="../api/logout.php" class="btn btn-outline-light">
                        <i class="fa fa-sign-out" aria-hidden="true"></i> Déconnexion
                    </a>
                </div>

                <!-- MUSIC -->
                <div class="admin-group">
                    <h2>Répertoire</h2>
                    <div class="row g-3">
                        <div class="col-12 col-md-4">
                            <button class="btn btn-primary w-100"
                                data-bs-toggle="modal"
                                data-bs-target="#adminModal"
                                data-category="music"
                                data-action="add">
                                <i class="fa fa-plus" aria-hidden="true"></i>
                                Ajouter une musique au répertoire
                            </button>
                        </div>
                        <div class="col-12 col-md-4">
                            <button class="btn btn-outline-light w-100"
                                data-bs-toggle="modal"
                                data-bs-target="#adminModal"
                                data-category="music"
                                data-action="edit">
                                <i class="fa fa-pencil" aria-hidden="true"></i>
                                Modifier une musique du répertoire
                            </button>
                        </div>
                        <div class="col-12 col-md-4">
                            <button class="btn btn-outline-danger w-100"
                                data-bs-toggle="modal"
                                data-bs-target="#adminModal"
                                data-category="music"
                                data-action="remove">
                                <i class="fa fa-trash" aria-hidden="true"></i>
                                Retirer une musique du répertoire
                            </button>
                        </div>
                    </div>
                </div>

                <!-- PAST CONCERTS -->
                <div class="admin-group">
                    <h2>Concerts passés</h2>
                    <div class="row g-3">
                        <div class="col-12 col-md-4">
                            <button class="btn btn-primary w-100"
                                data-bs-toggle="modal"
                                data-bs-target="#adminModal"
                                data-category="past"
                                data-action="add">
                                <i class="fa fa-plus" aria-hidden="true"></i>
                                Ajouter une prestation
                            </button>
                        </div>
                        <div class="col-12 col-md-4">
                            <button class="btn btn-outline-light w-100"
                                data-bs-toggle="modal"
                                data-bs-target="#adminModal"
                                data-category="past"
                                data-action="edit">
                                <i class="fa fa-pencil" aria-hidden="true"></i>
                                Modifier une prestation
                            </button>
                        </div>
                        <div class="col-12 col-md-4">
                            <button class="btn btn-outline-danger w-100"
                                data-bs-toggle="modal"
                                data-bs-target="#adminModal"
                                data-category="past"
                                data-action="remove">
                                <i class="fa fa-trash" aria-hidden="true"></i>
                                Retirer une prestation
                            </button>
                        </div>
                    </div>
                </div>

                <!-- UPCOMING CONCERTS -->
                <div class="admin-group">
                    <h2>Concerts à venir</h2>
                    <div class="row g-3">
                        <div class="col-12 col-md-4">
                            <button class="btn btn-primary w-100"
                                data-bs-toggle="modal"
                                data-bs-target="#adminModal"
                                data-category="tocome"
                                data-action="add">
                                <i class="fa fa-plus" aria-hidden="true"></i>
                                Ajouter une date de concert
                            </button>
                        </div>
                        <div class="col-12 col-md-4">
                            <button class="btn btn-outline-light w-100"
                                data-bs-toggle="modal"
                                data-bs-target="#adminModal"
                                data-category="tocome"
                                data-action="edit">
                                <i class="fa fa-pencil" aria-hidden="true"></i>
                                Modifier une date de concert
                            </button>
                        </div>
                        <div class="col-12 col-md-4">
                            <button class="btn btn-outline-danger w-100"
                                data-bs-toggle="modal"
                                data-bs-target="#adminModal"
                                data-category="tocome"
                                data-action="remove">
                                <i class="fa fa-trash" aria-hidden="true"></i>
                                Retirer une date de concert
                            </button>
                        </div>
                    </div>
                </div>

                <!-- REUSABLE ADMIN MODAL (IDs and names unchanged: data_controller.js relies on them) -->
                <div class="modal fade" id="adminModal" tabindex="-1"
                    aria-labelledby="adminModalTitle" aria-hidden="true">
                    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                        <div class="modal-content">
                            <form id="adminForm">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="adminModalTitle">
                                        Administration
                                    </h5>
                                    <button type="button" class="btn-close"
                                        data-bs-dismiss="modal"
                                        aria-label="Fermer">
                                    </button>
                                </div>
                                <div class="modal-body">

                                    <!-- STATUS MESSAGE -->
                                    <div id="adminMessage"></div>

                                    <!-- HIDDEN OPERATION INFORMATION -->
                                    <input type="hidden" id="currentAction" name="action">
                                    <input type="hidden" id="currentCategory" name="category">

                                    <!-- SELECT EXISTING ITEM -->
                                    <div class="mb-3" id="selectionContainer" hidden>
                                        <label for="itemSelect" class="form-label">
                                            Sélectionner
                                        </label>

                                        <select class="form-select" id="itemSelect">
                                            <option value="">Choisir quoi modifier...</option>
                                        </select>
                                    </div>

                                    <!-- MUSIC FIELDS -->
                                    <div id="musicFields" hidden>
                                        <div class="mb-3">
                                            <label for="musicTitle" class="form-label">
                                                Titre de la musique
                                            </label>
                                            <input type="text" class="form-control"
                                                id="musicTitle" name="title">
                                        </div>

                                        <div class="mb-3">
                                            <label for="musicArtist" class="form-label">
                                                Artiste/Groupe original
                                            </label>
                                            <input type="text" class="form-control"
                                                id="musicArtist" name="artist">
                                        </div>
                                    </div>

                                    <!-- CONCERT FIELDS -->
                                    <div id="concertFields" hidden>
                                        <div class="row g-3">
                                            <div class="col-12 col-md-6">
                                                <label for="concertDate" class="form-label">
                                                    Date de concert
                                                </label>
                                                <input type="date" class="form-control"
                                                    id="concertDate" name="date">
                                            </div>

                                            <div class="col-12 col-md-6">
                                                <label for="concertTime" class="form-label">
                                                    Heure
                                                </label>
                                                <input type="text" class="form-control"
                                                    id="concertTime" name="time">
                                            </div>

                                            <div class="col-12 col-md-6">
                                                <label for="concertTitle" class="form-label">
                                                    Titre du concert
                                                </label>
                                                <input type="text" class="form-control"
                                                    id="concertTitle" name="title">
                                            </div>

                                            <div class="col-12 col-md-6">
                                                <label for="concertLocation" class="form-label">
                                                    Lieu
                                                </label>
                                                <input type="text" class="form-control"
                                                    id="concertLocation" name="location">
                                            </div>

                                            <div class="col-12">
                                                <label for="concertDescription" class="form-label">
                                                    Description
                                                </label>
                                                <textarea class="form-control"
                                                    id="concertDescription"
                                                    name="description" rows="3"></textarea>
                                            </div>

                                            <div class="col-12 col-md-6">
                                                <label for="concertUrl" class="form-label">
                                                    URL de vidéo Youtube (si elle existe)
                                                </label>
                                                <input type="url" class="form-control"
                                                    id="concertUrl" name="url">
                                            </div>

                                            <div class="col-12 col-md-6">
                                                <label for="concertAltUrl" class="form-label">
                                                    URL d'une image sinon
                                                </label>
                                                <input type="text" class="form-control"
                                                    id="concertAltUrl" name="alt_url">
                                            </div>
                                        </div>
                                    </div>

                                    <!-- DELETE CONFIRMATION -->
                                    <div id="deleteConfirmation" hidden>
                                        <p class="text-danger mb-0">
                                            Êtes-vous sûr de vouloir supprimer cet élément ?
                                            Cette opération ne peut pas être annulée.
                                        </p>
                                    </div>

                                </div>

                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary"
                                        data-bs-dismiss="modal">
                                        Annuler
                                    </button>

                                    <button type="submit" class="btn btn-primary"
                                        id="submitButton">
                                        Sauvegarder
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

            <?php endif; ?>
        </section>
    </main>

    <footer id="footer" class="footer position-relative text-center">
        <div class="container">
            <div class="copyright">
                <span>Copyright 2027</span>
                <strong class="px-1 sitename">
                    Jeanne PORCHER
                </strong>
                <span>Tous droits réservés</span>
            </div>
            <div class="credits">
                Créé avec
                <a href="https://getbootstrap.com">Bootstrap</a>
            </div>
        </div>
    </footer>

    <!-- Same version as the CSS (was 5.3.3 vs 5.3.8) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

    <?php if ($isAdmin): ?>
        <script src="../scripts/data_controller.js"></script>
    <?php endif; ?>

</body>

</html>