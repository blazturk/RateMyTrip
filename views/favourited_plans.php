<?php
session_start();

include_once __DIR__ . '/../includes/header.incl.php';
include_once __DIR__ . '/../includes/functions.incl.php';

if (isset($_SESSION["user"])) {
    include __DIR__ . '/../includes/nav.auth.php';
    if ($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['trip_id'])) {
        $trip_id = $_POST['trip_id'];
        $user_id_sql = "SELECT id FROM users WHERE username = ?";
        $user = Db::select($user_id_sql, [$_SESSION["user"]]);
        $user_id = $user[0]["id"];

        $sql = "DELETE FROM favourites WHERE trip_id = ? AND user_id = ?";
        Db::query($sql, [$trip_id, $user_id]);

        header("Location: " . BASE_URL . "/plan/favourites");
        exit();
    }

    $sql = "SELECT trips.id, trips.trip_name, trips.description, users.username 
            FROM trips 
            JOIN users ON trips.posted_by = users.id
            JOIN favourites ON favourites.trip_id = trips.id
            WHERE favourites.user_id = (SELECT id FROM users WHERE username = ?)";

    $data = Db::select($sql, [$_SESSION["user"]]);
?>

<div class="px-10 pt-10 pb-4 bg-gray-50">
    <p class="text-sm font-medium text-gray-400 uppercase tracking-widest mb-1">Your favourite trips</p>
    <h2 class="text-3xl font-bold text-gray-900">
        <?= htmlspecialchars($_SESSION["user"]) ?>
    </h2>
</div>

<div class="min-h-screen bg-gray-50 px-6 py-10">
    <?php if (empty($data)): ?>
        <p class="text-gray-400 text-sm">You have no favourited trips yet.</p>
    <?php else: ?>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($data as $trip): ?>
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 hover:shadow-md transition-shadow duration-200">

                    <div class="flex items-center justify-between mb-3">
                        <span class="text-xs text-gray-400 bg-gray-100 px-2 py-1 rounded-full">Potovanje</span>
                    </div>
                    <h4 class="text-base font-semibold text-gray-800 mb-1">
                        <?= htmlspecialchars($trip["trip_name"]) ?>
                    </h4>

                    <?php if (!empty($trip["description"])): ?>
                        <p class="text-sm text-gray-500 line-clamp-2">
                            <?= htmlspecialchars($trip["description"]) ?>
                        </p>
                    <?php endif; ?>
                    <p class="text-sm text-gray-500 line-clamp-2"><b>Posted by </b><?= htmlspecialchars($trip["username"]) ?></p>

                    <div class="mt-4 flex items-center">
                        <a href="<?= BASE_URL ?>/plan?id=<?= htmlspecialchars($trip["id"]) ?>"
                            class="text-sm text-blue-600 font-medium hover:underline">See more →</a>
                        </div>
                        <form action="" method="post">
                            <input type="hidden" name="trip_id" value="<?= htmlspecialchars($trip['id']) ?>">
                            <button type="submit" class="text-sm font-medium text-red-400 hover:underline">
                                Remove from favourites
                            </button>
                        </form>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php
} else {
    header("Location: " . BASE_URL . "/");
    exit();
}

include __DIR__ . '/../includes/footer.incl.php';
?>