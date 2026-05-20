<?php
    session_start();
    $response = null;
    include __DIR__ . '/../includes/header.incl.php';
    include __DIR__ . '/../includes/functions.incl.php';

    $result = "";


    if(isset($_SESSION["user"])) {
        include __DIR__ . '/../includes/nav.auth.php';

        if ($_SERVER["REQUEST_METHOD"] == "POST") {

            $trip_name = $_POST["trip_name"];
            $description = $_POST["description"];
            $detailed_description = $_POST["detailed_description"];

            $sql = "SELECT id FROM users WHERE username = ?";
            $user_data = Db::select($sql, [$_SESSION["user"]]);

            if ($trip_name == "" || $description == "" || $detailed_description == "") {
                $result = "Details are required!";
            } else {

            if (empty($_FILES['image']['name'])) {
                $sql = "INSERT INTO trips (trip_name, description, detailed_description, image_url, posted_by) VALUES (?, ?, ?, ?, ?)";
                Db::query($sql, [$trip_name, $description, $detailed_description, "/uploads/default.png", $user_data[0]["id"]]);
                header("Location: " . BASE_URL . "/");

            } else {
            $response = imageValidation($_FILES['image']['name'], $_FILES['image']['size'], $_FILES['image']['tmp_name'], $_FILES['image']['type']);
            
            if ($response[0] == "Image uploaded successfully") {
                $sql = "INSERT INTO trips (trip_name, description, detailed_description, image_url, posted_by) VALUES (?, ?, ?, ?, ?)";
                Db::query($sql, [$trip_name, $description, $detailed_description, "/uploads/" . $response[1], $user_data[0]["id"]]);
                header("Location: " . BASE_URL . "/");

            } else {
                $result = $response;
            }
        }
            }

        }
?>

<?php
    } else {
        header("Location: " . BASE_URL . "/login");
    }
?>

    <link href="https://cdnjs.cloudflare.com/ajax/libs/Trumbowyg/2.27.2/ui/trumbowyg.min.css" rel="stylesheet">

    <style>
    .trumbowyg-editor ul {
        list-style-type: disc;
        padding-left: 1.5rem;
        margin: 0.5rem 0;
    }

    .trumbowyg-editor ol {
        list-style-type: decimal;
        padding-left: 1.5rem;
        margin: 0.5rem 0;
    }
    </style>

    <div>
        <form action="<?= BASE_URL ?>/plan/add" class="flex items-center justify-center h-screen" method="post" enctype="multipart/form-data">
        <fieldset class="fieldset bg-white shadow-lg border-base-300 rounded-box w-xl border p-6 max-w-6xl mx-auto">
            <h2 class="text-2xl/7 font-bold text-black sm:truncate sm:text-2xl sm:tracking-tight">Add a new trip</h2>

            <label class="label">Trip name</label>
            <input type="text" class="input w-full" name="trip_name" id="" placeholder="Plan name" />

            <label class="label">Short description</label>
            <input type="text" class="input w-full" name="description" id="" placeholder="Short description / subheading" />

            <label class="label">Detailed description</label>
            <textarea id="editor" name="detailed_description" class="hidden"></textarea>
            <label class="label">Header image</label>
            <input type="file" class="file-input file-input-ghost" name="image">
            <input type="submit" class="btn" value="Add Trip">
            <?= $result ?>
        </fieldset>
        </form>
    </div>

    <!-- Import jQuery -->
    <script src="//ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
    <script>window.jQuery || document.write('<script src="js/vendor/jquery-3.3.1.min.js"><\/script>')</script>

    <!-- Import Trumbowyg -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Trumbowyg/2.27.2/trumbowyg.min.js"></script>


     <script>
    $('#editor').trumbowyg({
        tagsToKeep: ['ul', 'ol', 'li'],
        btns: [
            ['formatting'],
            ['strong', 'em'],
            ['unorderedList', 'orderedList'],  // adds the list buttons
            ['link']
        ]
    });
    </script>

<?php

    include __DIR__ . '/../includes/footer.incl.php';
?>