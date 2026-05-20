<?php
    session_start();

    $response = null;
    include __DIR__ . '/../includes/header.incl.php';
    include __DIR__ . '/../includes/functions.incl.php';

    if ($_SERVER['REQUEST_METHOD'] == "GET") {

        $plan_id = isset($_GET['id']) ? htmlspecialchars($_GET['id']) : null;

        if (!$plan_id) {
            header("Location: " . BASE_URL . "/");
            exit();
        }

    }

    if(isset($_SESSION["user"])) {

        include __DIR__ . '/../includes/nav.auth.php';

        if ($_SERVER["REQUEST_METHOD"] == "POST") {

            $id = $_POST["id"];
            $trip_name = $_POST["trip_name"];
            $description = $_POST["description"];
            $detailed_description = $_POST["detailed_description"];

            if (empty($_FILES['image']['name'])) {
                $sql = "UPDATE trips SET trip_name = ?, description= ?, detailed_description = ? WHERE id = ?";
                Db::query($sql, [$trip_name, $description, $detailed_description, $id]);

                header("Location: " . BASE_URL . "/plan?id=" . $id);

            } else {
                $response = imageValidation($_FILES['image']['name'], $_FILES['image']['size'], $_FILES['image']['tmp_name'], $_FILES['image']['type']);

                echo $response;
            
            if ($response[0] == "Image uploaded successfully") {
                $sql = "UPDATE trips SET trip_name = ?, description= ?, detailed_description = ?, image_url = ? WHERE id = ?";
                Db::query($sql, [$trip_name, $description, $detailed_description, "/uploads/" . $response[1], $id]);
                
                header("Location: " . BASE_URL . "/plan?id=" . $id);

            } else {
                $result = $response;
            }
            }
        


        } elseif ($_SERVER["REQUEST_METHOD"] == "GET") {

            $sql = "SELECT users.username FROM users JOIN trips ON users.id = trips.posted_by WHERE trips.id = ?";
            $user_data = Db::select($sql, [$plan_id]);
            if ($_SESSION["user"] != $user_data[0]["username"]) {

            header("Location: " . BASE_URL . "/plan?id=" . $id);

            } else {

            $plan_id = htmlspecialchars($_GET['id']);
            $sql = "SELECT * FROM trips WHERE id = ?";
            $data = Db::select($sql, [$plan_id]);
            foreach ($data as $info) {
        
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
        <form action="<?= BASE_URL ?>/plan/edit" class="flex items-center justify-center h-screen px-10 py-10" method="post" enctype="multipart/form-data">
        <fieldset class="fieldset bg-white shadow-lg border-base-300 rounded-box w-xl border p-4">
            <h2 class="text-2xl/7 font-bold text-black sm:truncate sm:text-2xl sm:tracking-tight">Edit trip</h2>
            <input type="hidden" name="id" value="<?= $info["id"] ?>">
            <input type="hidden" name="posted_by" value="<?= $info["posted_by"] ?>">
            <label class="label">Trip name</label>
            <input type="text" class="input w-full" name="trip_name" id="" placeholder="Plan name" value="<?= $info["trip_name"] ?>" />

            <label class="label">Short description</label>
            <input type="text" class="input w-full" name="description" id="" placeholder="Short description / subheading" value="<?= $info["description"] ?>" />

            <label class="label">Detailed description</label>
            <textarea id="editor" name="detailed_description" class="hidden"><?= $info["detailed_description"] ?></textarea>
            <label class="label">Header image</label>
            <input type="file" class="file-input file-input-ghost" name="image">
            <input type="submit" class="btn" value="Save Changes">
        </fieldset>
        </form>
    </div>

    <?php
     }
        }
        }
    ?>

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
            ['unorderedList', 'orderedList'],
            ['link']
        ]
    });
    </script>


<?php
    } else {
        header("Location: " . BASE_URL . "/login");
    }
?>

<?php

    include __DIR__ . '/../includes/footer.incl.php';
?>