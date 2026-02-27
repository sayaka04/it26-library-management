
<div class="sidebar-heading">
    <hr>
    <h3>Welcome!<h3>
    <p class="normal plus" id="user-display-name"><i class="bi bi-person-fill"> </i>{{ Auth::user()->User_Name }}</p>
    <p class="normal" id="user-display-name">ID# {{ Auth::id() }}<p>
    <hr>
    </div>

    <div class="list-group list-group-flush">
        <a href="/admin/admin-dashboard" class="list-group-item list-group-item-action"><i class="bi bi-house"> </i>Dashboard</a>
        <a href="/admin/admin-books" class="list-group-item list-group-item-action"><i class="bi bi-book"> </i>Books</a>
        <a href="/admin/admin-transaction" class="list-group-item list-group-item-action"><i class="bi bi-arrow-left-right"> </i>Transactions</a>
        <a href="/admin/admin-returns" class="list-group-item list-group-item-action"><i class="bi bi-hourglass-split"> </i>Pending Returns</a>
        <a href="/admin/admin-fines" class="list-group-item list-group-item-action"><i class="bi bi-exclamation-triangle"> </i>Fines</a>
        <a href="/admin/admin-archive" class="list-group-item list-group-item-action"><i class="bi bi-archive"> </i>Archive</a>
        <a href="/admin/admin-library-report" class="list-group-item list-group-item-action"><i class="bi bi-clipboard2-data"> </i>Library Report</a>    </div>