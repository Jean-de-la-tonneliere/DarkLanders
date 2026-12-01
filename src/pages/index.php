<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

require __DIR__ . '/../../vendor/autoload.php';

session_start();

function check_honeypot()
{
    // check the honeypot
    if (filter_has_var(INPUT_POST, 'honeypot')) {
        $honeypot = trim($_POST['honeypot']);
        if ($honeypot) {
            header($_SERVER['SERVER_PROTOCOL'] . ' 405 Method Not Allowed');
            exit;
        }
    }
}

function send_email($from_email, $message, $subject, $recipient_email)
{
    $mail = new PHPMailer(true);

    try {
        // Gmail SMTP configuration
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;

        // Your actual Gmail account
        $mail->Username = $from_email; //'darklandersfr@gmail.com';

        // Google App Password (16 characters)
        $mail->Password = 'ryrwcvzehbfaxlte';       //TODO : Remove clear 

        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        // Debug
        $mail->SMTPDebug = SMTP::DEBUG_OFF; //SMTP::DEBUG_SERVER;

        // Sender: your Gmail account
        $mail->setFrom(
            $from_email, //darklandersfr@gmail.com',
            'DarkLanders'
        );

        // Recipient: your Hotmail address
        $mail->addAddress(
            $recipient_email //'jeanne.porcher@hotmail.com'
        );

        $mail->addReplyTo(
            $_POST['email'],
            $_POST['name']
        );

        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body = "E-mail d'envoi : " . $_POST['email'] . "<br>";
        $mail->Body .= "Nom de l'envoyeur : " . $_POST['name'] . "<br>";
        $mail->Body .= "Contenu du message : " . $message;

        $mail->send();
        return true;

        //echo 'Email successfully sent!';

    } catch (Exception $e) {

        //echo 'Sending failed: ' . $mail->ErrorInfo;
        return false;
    }
}

function validate()
{

    $inputs = [];
    $errors = [];

    // validate name
    if (filter_has_var(INPUT_POST, 'name')) {
        $inputs['name'] = trim($_POST['name']);
        if (trim($inputs['name']) === '') {
            $errors['name'] = 'Entrez votre nom';
        }
    }

    // validate email
    if (filter_has_var(INPUT_POST, 'email')) {
        $inputs['email'] = trim($_POST['email']);
        // validate email
        if (!filter_var($inputs['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Entrez une adresse email valide';
        }
    } else {
        $errors['email'] = 'Entrez une adresse email';
    }


    // validate subject
    if (filter_has_var(INPUT_POST, 'subject')) {
        $inputs['subject'] = trim($_POST['subject']);
        if (trim($inputs['subject']) === '') {
            $errors['subject'] = 'Entrez un objet';
        }
    } else {
        $errors['subject'] = 'Entrez un objet';
    }

    // validate message
    if (filter_has_var(INPUT_POST, 'message')) {
        $inputs['message'] = trim($_POST['message']);
        if (trim($inputs['message']) === '') {
            $errors['message'] = 'Entrez un message';
        }
    } else {
        $errors['message'] = 'Entrez un message';
    }

    return [$inputs, $errors];
}


$request_method = $_SERVER['REQUEST_METHOD'];

if ($request_method === 'POST') {

    header('Content-Type: application/json; charset=UTF-8');

    $config = [
        'mail' => [
            'to_email' => 'darklandersfr@gmail.com'
        ]
    ];

    check_honeypot();

    [$inputs, $errors] = validate();

    if (empty($errors)) {

        $from_email = $config['mail']['to_email'];
        $subject = $inputs['subject'];
        $message = nl2br(htmlspecialchars(
            $inputs['message'],
            ENT_QUOTES,
            'UTF-8'
        ));

        $sent = send_email(
            $from_email,
            $message,
            $subject,
            $inputs['email']
        );

        if ($sent) {
            echo json_encode([
                'success' => true,
                'message' => 'Merci de nous avoir contactés ! Nous vous répondrons très prochainement.'
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'message' => "Une erreur est survenue lors de l'envoi. Veuillez réessayer."
            ]);
        }

        exit;
    }
}

if ($request_method === 'GET') {

    if (isset($_SESSION['success_message'])) {
        $success_message = $_SESSION['success_message'];
        unset($_SESSION['success_message']);
    } elseif (isset($_SESSION['inputs'], $_SESSION['errors'])) {
        $error_message = $_SESSION['error_message'];
        $errors = $_SESSION['errors'];
        $inputs = $_SESSION['inputs'];
        unset($_SESSION['errors'], $_SESSION['inputs'], $_SESSION['error_message']);
    }
}

?>


<!DOCTYPE html>
<html lang="fr" data-bs-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Dark Landers</title>

    <!-- Bootstrap first, our stylesheet LAST so it can override Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow:wght@400;500;600&family=Special+Elite&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../styles/styles.css">

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/4.1.0/jquery.min.js"></script>
    <script src="../scripts/data_loader.js"></script>
</head>

<body class="d-flex flex-column min-vh-100">
    <header>
        <nav class="navbar navbar-expand-lg sticky-top">
            <div class="container-fluid">

                <!-- Logo -->
                <a class="navbar-brand" href="#">
                    <img src="../../assets/logos/dark_landers_logo_nobackground.png" alt="Dark Landers - haut de page">
                </a>

                <!-- Toggler -->
                <button class="navbar-toggler custom-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false"
                    aria-label="Ouvrir le menu">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <!-- Navigation -->
                <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
                    <div class="navbar-nav ms-auto mx-auto align-items-lg-center">
                        <a class="nav-link" href="#">Accueil</a>
                        <a class="nav-link" href="#about">Qui sommes-nous ?</a>
                        <a class="nav-link" href="#to-come">Concerts à venir</a>
                        <a class="nav-link" href="#performance-videos">Prestations</a>
                        <a class="nav-link" href="#song-list">Répertoire</a>
                        <a class="nav-link" href="#contact">Contactez-nous</a>
                        <a class="nav-link rounded px-3 m-1 text-center" style="background-color: #3b5998;"
                            href="https:www.facebook.com/people/Dark-Landers/61594253280382/" role="button"><i
                                class="fa fa-facebook fa-2x"></i></a>
                        <a class="nav-link rounded px-3 m-1 text-center" style="background-color: #ed302f;" href="https://www.youtube.com/channel/UCXOC8pQ2K-TbK2Z056lqFFQ" role="button"><i
                                class="fa fa-youtube fa-2x"></i></a>
                    </div>
                </div>

            </div>
        </nav>
    </header>

    <main class="main flex-grow-1">

        <!-- HERO -->
        <section id="hero" class="hero">
            <div class="container">
                <h2 class="mb-4">Dark Landers</h2>
                <div class="d-flex flex-md-row flex-column gap-3">
                    <img src="../../assets/photos/group-photo.jpg" class="hero-logo mb-4 mr-auto img-fluid rounded-start embed-responsive"
                        alt="Dark Landers">
                    <p class="lead mb-4">Dark Landers, c'est un groupe de quatre musiciens qui vous propose un voyage musical mêlant l'énergie et le rêve du Rock, les sonorités du Blues et les atmosphères Folk britanniques, le tout porté par une section rythmique pleine de groove.<br></br>
                        Notre répertoire se compose de créations originales ainsi que de quelques reprises, interprétées en live dans un esprit authentique et convivial.<br></br>
                        Les morceaux sont en anglais, notre chanteur étant originaire d'Écosse, ce qui apporte une couleur toute particulière à notre univers musical.
                    </p>
                </div>
                <div class="d-flex flex-wrap justify-content-center gap-3">
                    <a href="#to-come" class="btn btn-primary btn-lg">Voir les concerts à venir</a>
                    <a href="#contact" class="btn btn-outline-light btn-lg">Nous contacter</a>
                </div>
            </div>
        </section>

        <!-- ABOUT (inverted section: bone background, black text) -->
        <section id="about">
            <div class="container">

                <h3 class="mt-5 mb-4">Membres du groupe</h3>
                <div class="row row-cols-2 row-cols-lg-4 g-3">
                    <div class="col">
                        <div class="card h-100">
                            <img src="../../assets/photos/brulon_27092026_les-playing.jpg"
                                class="card-img-top member-photo" alt="Les en train de jouer">
                            <div class="card-body">
                                <h4 class="card-title h5">Les</h4>
                                <p class="card-text mb-0">Compositeur / Interprète</p>
                            </div>
                        </div>
                    </div>

                    <div class="col">
                        <div class="card h-100">
                            <img src="../../assets/photos/fulvio-portrait.jpg"
                                class="card-img-top member-photo" alt="Portrait de Fulvio">
                            <div class="card-body">
                                <h4 class="card-title h5">Fulvio</h4>
                                <p class="card-text mb-0">Guitariste</p>
                            </div>
                        </div>
                    </div>

                    <div class="col">
                        <div class="card h-100">
                            <img src="../../assets/photos/brulon_27092026_loic_playing.jpg"
                                class="card-img-top member-photo" alt="Lolo en train de jouer">
                            <div class="card-body">
                                <h4 class="card-title h5">Lolo</h4>
                                <p class="card-text mb-0">Bassiste</p>
                            </div>
                        </div>
                    </div>

                    <div class="col">
                        <div class="card h-100">
                            <img src="../../assets/photos/phil-portrait.jpg"
                                class="card-img-top member-photo" alt="Portrait de Phil">
                            <div class="card-body">
                                <h4 class="card-title h5">Phil</h4>
                                <p class="card-text mb-0">Batteur</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- UPCOMING CONCERTS -->
        <section id="to-come">
            <div class="container">
                <h2 class="mb-4">Concerts à venir</h2>
                <ul class="list-group" id="future-concerts-content">

                </ul>
            </div>
        </section>

        <!-- PAST PERFORMANCES -->
        <section id="performance-videos">
            <div class="container">
                <h2 class="mb-4">Prestations</h2>

                <div id="carouselCaptions" class="carousel slide">

                    <!-- Videos / Photos -->
                    <div class="carousel-inner" id="past-concerts-content">
                    </div>

                    <!-- Controls -->
                    <div class="d-flex justify-content-center align-items-center gap-3 mt-3">

                        <button class="btn btn-outline-light"
                            type="button"
                            data-bs-target="#carouselCaptions"
                            data-bs-slide="prev">
                            Précédent
                        </button>

                        <div id="past-concerts-indicators"
                            class="carousel-indicators position-static m-0">
                        </div>

                        <button class="btn btn-outline-light"
                            type="button"
                            data-bs-target="#carouselCaptions"
                            data-bs-slide="next">
                            Suivant
                        </button>

                    </div>

                    <!-- Concert information -->
                    <div id="concert-caption" class="text-center mt-4">
                        <h4 id="concert-title"></h4>
                        <p id="concert-description"></p>
                    </div>

                </div>
            </div>
        </section>

        <!-- REPERTOIRE -->
        <section id="song-list">
            <div class="container">
                <h2 class="mb-4">Répertoire</h2>
                <div class="table-responsive">
                    <table class="table table-striped text-center" id="song-list-content">
                        <thead>
                            <tr>
                                <th scope="col" class="mb-5">TITRE</th>
                                <th scope="col" class="mb-5">ARTISTE / GROUPE ORIGINAL</th>
                                <th scope="col" class="mb-5"></th>
                            </tr>
                        </thead>
                        <tbody>

                        </tbody>
                    </table>
                </div>
                <div id="loader" class="d-flex justify-content-center">
                    <div class="spinner-border" role="status">
                        <span class="visually-hidden">Chargement...</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- CONTACT -->
        <section id="contact">
            <div class="container">
                <?php if (isset($success_message)) : ?>
                    <div class="alert alert-success" role="alert">
                        <?= $success_message ?>
                    </div>
                <?php endif ?>

                <?php if (isset($error_message)) : ?>
                    <div class="alert alert-danger" role="alert">
                        <?= $error_message ?>
                    </div>
                <?php endif ?>

                <div class="card contact-form overflow-hidden">
                    <div class="row g-0">

                        <!-- Image -->
                        <div class="col-md-4">
                            <img src="../../assets/logos/dark_landers_logo.jpg" class="contact-image" alt="Dark Landers">
                        </div>

                        <!-- Form -->
                        <div class="col-md-8">
                            <div class="card-body p-4 p-lg-5">
                                <h2 class="card-title h3 mb-3">Contactez-nous !</h2>

                                <p class="mb-4">
                                    Pour toute demande d'information ou réservation,
                                    vous pouvez nous contacter par mail via le formulaire suivant :
                                </p>

                                <form id="contactForm" method="post">
                                    <div class="mb-3">
                                        <label for="name" class="form-label">Nom</label>
                                        <input type="text" value="<?= $inputs['name'] ?? '' ?>" name="name" id="name" placeholder="Exemple : DUPONT" class="form-control" autocomplete="name">
                                        <small class="text-danger"><?= $errors['name'] ?? '' ?></small>
                                    </div>

                                    <div class="mb-3">
                                        <label for="email" class="form-label">Email</label>
                                        <input type="email" name="email" id="email" value="<?= $inputs['email'] ?? '' ?>" placeholder="Exemple : monsieur.dupont@gmail.fr" class="form-control" autocomplete="email">
                                        <small class="text-danger"><?= $errors['email'] ?? '' ?></small>
                                    </div>

                                    <div class="mb-3">
                                        <label for="subject" class="form-label">Objet</label>
                                        <input type="text" name="subject" id="subject" value="<?= $inputs['subject'] ?? '' ?>" placeholder="Objet de votre demande" class="form-control">
                                        <small class="text-danger"><?= $errors['subject'] ?? '' ?></small>
                                    </div>

                                    <div class="mb-4">
                                        <label for="message" class="form-label">Message</label>
                                        <textarea id="message" name="message" rows="5" placeholder="Votre message..." class="form-control"><?= $inputs['message'] ?? '' ?></textarea>
                                        <small class="text-danger"><?= $errors['message'] ?? '' ?></small>
                                    </div>

                                    <label for="honeypot" aria-hidden="true" class="user-cannot-see form-label" style="display:none"> Nickname
                                        <input type="text" name="honeypot" id="honeypot" class="form-control user-cannot-see" tabindex="-1" autocomplete="off">
                                    </label>

                                    <button type="submit" class="btn btn-primary btn-lg">Envoyer</button>
                                    <div id="formResponse" class="mt-3" aria-live="polite"></div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer id="footer" class="footer position-relative text-center">
        <div class="container">
            <div class="copyright">
                <span>Copyright 2027 </span> <strong class="px-1 sitename">Jeanne PORCHER</strong> <span>Tous droits
                    réservés</span>
            </div>
            <div class="credits">
                Créé avec <a href="https://getbootstrap.com">Bootstrap</a>
            </div>
        </div>
    </footer>
    <script src="../scripts/email_processings.js"></script>
    <script src="../scripts/play.js"></script>
</body>

</html>