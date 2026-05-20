<script src="https://code.jquery.com/jquery-4.0.0.min.js" integrity="sha256-OaVG6prZf4v69dPg6PhVattBXkcOWQB62pdZ3ORyrao=" crossorigin="anonymous"></script>
<div class="min-h-screen bg-gray-50">
  <div class="px-10 pt-10 pb-4">
    <p class="text-sm font-medium text-gray-400 uppercase tracking-widest mb-1">Welcome back!</p>
    <h2 class="text-3xl font-bold text-gray-900">
      Hello, <?= htmlspecialchars($_SESSION["user"]) ?>
    </h2>
  </div>

   <?php
        $sql = "SELECT trips.id, trips.trip_name, trips.description, users.username FROM users JOIN trips ON users.id = trips.posted_by ORDER BY trips.id DESC";

        $data = Db::select($sql);
        $trips_sql = "SELECT COUNT(trips.id) AS number_of_trips FROM users JOIN trips ON users.id = trips.posted_by WHERE users.username = ?";

        $trips_data = Db::select($trips_sql, [$_SESSION["user"]]);

        $rating_sql = "SELECT ROUND(COALESCE(AVG(ratings.value), 0), 1) AS avg_rating FROM `ratings` JOIN trips ON ratings.trip_id = trips.id JOIN users ON trips.posted_by = users.id WHERE users.username = ?";

        $rating_data = Db::select($rating_sql, [$_SESSION["user"]]);

        $favs_sql = "SELECT COUNT(favourites.id) as favs FROM favourites JOIN trips ON favourites.trip_id = trips.id JOIN users ON trips.posted_by = users.id WHERE users.username = ?";

        $favs_data = Db::select($favs_sql, [$_SESSION["user"]]);

    ?>
  <div class="px-10 py-4">
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
            <p class="text-xs font-medium text-gray-400 uppercase tracking-widest mb-1">Trips</p>
            <p class="text-3xl font-bold text-gray-900"><?= $trips_data[0]["number_of_trips"] ?></p>
        </div>

        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
            <p class="text-xs font-medium text-gray-400 uppercase tracking-widest mb-1">Average rating of trips</p>
            <p class="text-3xl font-bold text-gray-900"><?= $rating_data[0]["avg_rating"] ?></p>
        </div>

        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
            <p class="text-xs font-medium text-gray-400 uppercase tracking-widest mb-1">Number of favourites</p>
            <p class="text-3xl font-bold text-gray-900"><?= $favs_data[0]["favs"] ?></p>
        </div>
    </div>
</div>
  <div class="px-10 py-6">
    <div class="flex items-center justify-between mb-4">
      <h3 class="text-lg font-semibold text-gray-700">Latest trips</h3>
    </div>

    <div class="flex items-center justify-between mb-4">
    <input 
        type="text" 
        placeholder="Search for trips..." 
        class="w-full bg-white border border-gray-200 rounded-2xl px-4 py-3 text-sm text-gray-700 shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-300" id="searchterm"
    />
</div>
    <div id="searchresult" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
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
</div>
<script>
  $(document).ready(function() {
  $("#searchterm").on("keyup", function() {
    let input = $(this).val();
    $.ajax({
      url: "api/search",
      method: "GET",
      data: { search: input },
      success: function(data) {
        $("#searchresult").html(data);
      }
    });
  });
});
</script>