<div class="navbar bg-base-100 shadow-sm">
  <div class="navbar-start">
    <div class="dropdown">
      <div tabindex="0" role="button" class="btn btn-ghost lg:hidden">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h8m-8 6h16" />
        </svg>
      </div>
      <ul
        tabindex="-1"
        class="menu menu-sm dropdown-content bg-base-100 rounded-box z-1 mt-3 w-52 p-2 shadow">
        <li><a href="<?= BASE_URL ?>/">Home</a></li>
        <li><a href="<?= BASE_URL ?>/plan/all">All Trips</a></li>
        <li>
          <a>My Trips</a>
          <ul class="p-2">
            <li><a href="<?= BASE_URL ?>/plan/add">Add Trip</a></li>
            <li><a href="<?= BASE_URL ?>/plan/my">Edit Trips</a></li>
            <li><a href="<?= BASE_URL ?>/plan/favourites">Favourited Trips</a></li>
          </ul>
        </li>
      </ul>
    </div>
    <a class="btn btn-ghost text-xl">RateMyTrip</a>
  </div>
  <div class="navbar-center hidden lg:flex">
    <ul class="menu menu-horizontal px-1">
      <li><a href="<?= BASE_URL ?>/">Home</a></li>
      <li><a href="<?= BASE_URL ?>/plan/all">All Trips</a></li>
      <li>
        <details>
          <summary>My Trips</summary>
          <ul class="p-3 min-w-40">
            <li><a href="<?= BASE_URL ?>/plan/add">Add Trip</a></li>
            <li><a href="<?= BASE_URL ?>/plan/my">Edit Trips</a></li>
            <li><a href="<?= BASE_URL ?>/plan/favourites">Favourited Trips</a></li>
          </ul>
        </details>
      </li>
    </ul>
  </div>
  <div class="navbar-end gap-2">
    <a href="<?= BASE_URL ?>/logout" class="btn">Logout</a>
  </div>
</div>