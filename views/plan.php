<?php
session_start();

include __DIR__ . '/../includes/header.incl.php';
include __DIR__ . '/../includes/functions.incl.php';

$plan_id = isset($_GET['id']) ? htmlspecialchars($_GET['id']) : null;

if (!$plan_id) {
    header("Location: " . BASE_URL . "/");
    exit();
}

if (isset($_SESSION["user"])) {
    include __DIR__ . '/../includes/nav.auth.php';
} else {
    include __DIR__ . '/../includes/nav.incl.php';
}
?>

<style>
    .prose ul {
        list-style-type: disc;
        padding-left: 1.5rem;
        margin: 0.5rem 0;
    }

    .prose ol {
        list-style-type: decimal;
        padding-left: 1.5rem;
        margin: 0.5rem 0;
    }

    .prose li {
        margin: 0.25rem 0;
    }
</style>

<body class="min-h-screen bg-gray-50">
    <div class="px-10 py-10">
        <?php
        $sql  = "SELECT trips.id, trips.trip_name, trips.description, trips.detailed_description, trips.image_url, users.username FROM users JOIN trips ON users.id = trips.posted_by WHERE trips.id = ?";
        $data = Db::select($sql, [$plan_id]);

        foreach ($data as $trip):
        ?>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 max-w-6xl mx-auto">
            <div class="mb-4">
                <span class="text-xs text-gray-400 bg-gray-100 px-2 py-1 rounded-full">Potovanje</span>
            </div>
            <div class="w-full h-56 bg-white-100 rounded-xl mb-5 overflow-hidden">
                <img src="<?= htmlspecialchars(BASE_URL . $trip["image_url"]) ?>" alt="<?= htmlspecialchars($trip["trip_name"]) ?>" class="w-full h-full object-cover border-0">
            </div>
            <h2 class="text-2xl font-bold text-gray-900 mb-2">
                <?= htmlspecialchars($trip["trip_name"]) ?>
            </h2>
            <?php if (!empty($trip["description"])): ?>
                <p class="text-sm text-gray-500 mb-4">
                    <?= htmlspecialchars($trip["description"]) ?>
                </p>
            <?php endif; ?>
            <?php if (!empty($trip["detailed_description"])): ?>
                <div class="prose max-w-none text-sm text-gray-700 mb-6">
                    <p><?= $trip["detailed_description"] ?></p>
                </div>
                <p class="text-sm text-gray-500 mb-4">
                    <b>Posted by: </b><?= htmlspecialchars($trip["username"]) ?>
                </p>
            <?php endif; ?>
            
            <style>
                .rating:has(input:checked) input {
                background-color: #facc15;
                }
                .rating input:checked ~ input {
                    background-color: #9ca3af;
                }
                .rating input {
                    background-color: #9ca3af;
                }
            </style>

            <?php
                $trip_id = $_GET["id"];
                if (isset($_SESSION["user"])) {
                $sql = "SELECT id FROM users WHERE username = ?";
                $user_data = Db::select($sql, [$_SESSION["user"]]);
                $user_id = $user_data[0]["id"];

                if ($_SERVER["REQUEST_METHOD"] == "POST") {
                    $form_action = $_POST['form_action'] ?? '';

                    if ($form_action === 'rate') {
                        $rating = (int)$_POST['rating'];
                        $sql = "INSERT INTO ratings (trip_id, user_id, value) VALUES (?, ?, ?)
                                ON DUPLICATE KEY UPDATE value = ?";
                        Db::query($sql, [$trip_id, $user_id, $rating, $rating]);

                    } elseif ($form_action === 'favourite') {
                        $sql = "INSERT IGNORE INTO favourites (trip_id, user_id) VALUES (?, ?)";
                        Db::query($sql, [$trip_id, $user_id]);
                    } elseif ($form_action === 'unfavourite') {
                        $sql = "DELETE FROM favourites WHERE trip_id = ? AND user_id = ?";
                        Db::query($sql, [$trip_id, $user_id]);
                    } elseif ($form_action === 'delete') {
                        $delete_ratings = "DELETE FROM ratings WHERE trip_id = ?";
                        Db::query($delete_ratings, [$trip_id]);

                        $delete_favs = "DELETE FROM favourites WHERE trip_id = ?";
                        Db::query($delete_favs, [$trip_id]);

                        $delete_trip = "DELETE FROM trips WHERE id = ?";
                        Db::query($delete_trip, [$trip_id]);

                        header("Location: " . BASE_URL . "/");
                        exit();
                    }

                    header("Location: ?id=$trip_id");
                    exit();
                }

                $sql = "SELECT id FROM favourites WHERE trip_id = ? AND user_id = ?";
                $existing_fav = Db::select($sql, [$trip_id, $user_id]);
                $is_favourited = !empty($existing_fav);

                $sql = "SELECT value FROM ratings WHERE trip_id = ? AND user_id = ?";
                $existing = Db::select($sql, [$trip_id, $user_id]);
                $user_rating = $existing ? (int)$existing[0]["value"] : null;
            ?>


            <form action="" method="post">
                <input type="hidden" name="form_action" value="rate">
                <div class="rating mb-4">
                    <?php for($i = 1; $i <= 5; $i++): ?>
                        <input type="radio" name="rating" class="mask mask-star"
                            aria-label="<?= $i ?> star" value="<?= $i ?>"
                            <?= $user_rating === $i ? 'checked' : '' ?> />
                    <?php endfor; ?>
                </div>
            </form>

            <?php if ($is_favourited): ?>
            <form action="" method="post">
                <input type="hidden" name="form_action" value="unfavourite">
                <button type="submit" class="text-sm font-medium text-red-400 hover:underline">
                    Remove from favourites
                </button>
            </form>
        <?php else: ?>
            <form action="" method="post">
                <input type="hidden" name="form_action" value="favourite">
                <button type="submit" class="text-sm font-medium text-green-500 hover:underline">
                    Add to favourites
                </button>
            </form>
        <?php endif; ?>

            <script>
                document.querySelectorAll('input[name="rating"]').forEach(input => {
                    input.addEventListener('change', function() {
                        this.form.submit();
                    });
                });
            </script>
            <div class="flex gap-3">
                <?php } ?>

                <?php
                    if (isset($_SESSION["user"])) {
                    if (htmlspecialchars($trip["username"]) == $_SESSION["user"]) {
                ?>
                    
                <a href="<?= BASE_URL ?>/plan/edit?id=<?= htmlspecialchars($trip["id"]) ?>" class="text-sm font-medium text-blue-600 hover:underline">Edit trip</a>

                <form action="" method="post">
                <input type="hidden" name="form_action" value="delete">
                <button type="submit" class="text-sm font-medium text-red-400 hover:underline">
                    Delete trip
                </button>
                </form>

                <?php } } else { ?>
                <div>
                <a href="<?= BASE_URL ?>/login" class="text-sm font-medium text-blue-600 hover:underline">Login to rate</a>
                </div>
                <?php } ?>
                <a href="<?= BASE_URL ?>/"
                   class="text-sm font-medium text-gray-400 hover:underline">Back to trips →</a>
            </div>

        </div>

        <?php endforeach; ?>
    </div>
</body>

<?php include __DIR__ . '/../includes/footer.incl.php'; ?>