<?php
    session_start();

    include __DIR__ . '/../includes/header.incl.php';
    include __DIR__ . '/../includes/functions.incl.php';

    if(isset($_SESSION["user"])) {
        include __DIR__ . '/../includes/nav.auth.php';
        include __DIR__ . '/../includes/user.incl.content.php';
?>


<?php
    } else {
        include __DIR__ . '/../includes/nav.incl.php';
        include __DIR__ . '/../includes/hero.incl.php';
    }

    include __DIR__ . '/../includes/footer.incl.php';
?>