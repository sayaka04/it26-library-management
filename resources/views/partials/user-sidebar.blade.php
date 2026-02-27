<div class="sidebar-heading">
  <br>
  <h3>Welcome!<h3>
  <p class="normal plus" id="user-display-name"><i class="bi bi-person-fill"> </i>{{ Auth::user()->User_Name }}</p>
  <p class="normal" id="user-display-name">ID# {{ Auth::id() }}<p>
  <br>
  </div>

  <div class="list-group list-group-flush">
      <a href="/user/user-dashboard" class="list-group-item list-group-item-action"><i class="bi bi-house"> </i>Dashboard</a>
      <a href="/user/user-books" class="list-group-item list-group-item-action"><i class="bi bi-book"> </i>Books</a>
      <a href="/user/user-transaction" class="list-group-item list-group-item-action"><i class="bi bi-arrow-left-right"> </i>Transactions</a>
      <a href="/user/user-returns" class="list-group-item list-group-item-action"><i class="bi bi-hourglass-split"> </i>Pending Returns</a>
      <a href="/user/user-fines" class="list-group-item list-group-item-action"><i class="bi bi-exclamation-triangle"> </i>Fines</a>
      <a href="/user/user-bookmarks" class="list-group-item list-group-item-action"><i class="bi bi-bookmark"> </i>Bookmarks</a>
  </div>