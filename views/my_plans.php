<?php
session_start();

include_once __DIR__ . '/../includes/header.incl.php';
include_once __DIR__ . '/../includes/functions.incl.php';

if (isset($_SESSION["user"])) {
    include __DIR__ . '/../includes/nav.auth.php';

    $sql = "SELECT trips.id, trips.trip_name, trips.description, users.username FROM users JOIN trips ON users.id = trips.posted_by WHERE users.username = ?";


    $data = Db::select($sql, [$_SESSION["user"]]);
    ?>
    <div class="px-10 pt-10 pb-4 bg-gray-50">
        <p class="text-sm font-medium text-gray-400 uppercase tracking-widest mb-1">Your trips</p>
        <h2 class="text-3xl font-bold text-gray-900">
            <?= htmlspecialchars($_SESSION["user"]) ?>
        </h2>
    </div>
    <div class="min-h-screen bg-gray-50 px-6 py-10">
        <div id="searchresult" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($data as $trip): ?>
                <div
                    class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 hover:shadow-md transition-shadow duration-200">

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
                    <p class="text-sm text-gray-500 line-clamp-2"><b>Posted by </b><?= htmlspecialchars($trip["username"]) ?>
                    </p>
                    <div class="mt-4">
                        <a href="<?= BASE_URL ?>/plan?id=<?= htmlspecialchars($trip["id"]) ?>"
                            class="text-sm text-blue-600 font-medium hover:underline">See more →</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    </div>
    <?php
} else {
    header("Location: " . BASE_URL . "/");
}

include __DIR__ . '/../includes/footer.incl.php';
?>