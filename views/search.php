<?php
    session_start();

    include __DIR__ . '/../includes/header.incl.php';
    include __DIR__ . '/../includes/functions.incl.php';

    $sql = "SELECT trips.id, trips.trip_name, trips.description, users.username FROM users JOIN trips ON users.id = trips.posted_by WHERE trips.trip_name LIKE ? OR trips.description LIKE ?";

    $search_param = isset($_GET["search"]) ? $_GET["search"] . "%" : "%";    
    $data = Db::select($sql, [$search_param, $search_param]);
?>
      <?php foreach($data as $trip): ?>
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 hover:shadow-md transition-shadow duration-200">
          
          <div class="flex items-center justify-between mb-3">
            <span class="text-xs text-gray-400 bg-gray-100 px-2 py-1 rounded-full">Potovanje</span>
          </div>

          <h4 class="text-base font-semibold text-gray-800 mb-1">
            <?= htmlspecialchars($trip["trip_name"]) ?>
          </h4>

          <?php if(!empty($trip["description"])): ?>
            <p class="text-sm text-gray-500 line-clamp-2">
              <?= htmlspecialchars($trip["description"]) ?>
            </p>
          <?php endif; ?>
          <p class="text-sm text-gray-500 line-clamp-2"><b>Posted by </b><?= htmlspecialchars($trip["username"]) ?></p>

          <div class="mt-4">
            <a href="<?= BASE_URL ?>/plan?id=<?= htmlspecialchars($trip["id"]) ?>" class="text-sm text-blue-600 font-medium hover:underline">See more →</a>
          </div>

        </div>
      <?php endforeach; ?>
  </div>
</div>


