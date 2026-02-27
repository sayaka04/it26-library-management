

<!DOCTYPE html>
<html lang="en">
<head>
  <title>The Book Vault</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap Links and Sources -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>

  <!-- Custom JavaScript and CSS -->
  <link rel="icon" type="image/x-icon" href="/assets/images/favicon.ico">
  <link rel="stylesheet" href=" {{asset('assets/css/navigation-bar.css')}} ">
  <link rel="stylesheet" href="{{asset('assets/css/side-bar.css')}}">
  <link rel="stylesheet" href="{{asset('assets/css/portal-main-content.css')}}">
  <link rel="stylesheet" href="{{asset('assets/css/table.css')}}"> 
  <link rel="stylesheet" href="{{asset('assets/css/portal-texts.css')}}">
  <script src="{{asset('assets/js/sidebar.js')}}"></script>
  <script src="{{asset('assets/js/transaction.js')}}"></script>
  
</head>
<body>

    <!-- comment -->
    <!-- for convenience in development -->
    <!-- Reusable Code for navigation bar BOOTSTRAP -->
    @include('partials.admin-navigation-bar')

    <?php use Illuminate\Support\Facades\Session; ?>
    @if(session('alertShow'))
      <script>
          swal.fire({
              title: "{{ session('alertTitle') }}",
              text: "{{ session('alertText') }}",
              icon: "{{ session('alertIcon') }}",
              confirmButtonColor: "#3085d6",
              confirmButtonText: "OK",
              allowOutsideClick: false,
              allowEscapeKey: false,
              allowEnterKey: false
          }).then((result) => {
              if (result.isConfirmed) {
                  <?php Session::forget('alertShow'); ?>
                  <?php Session::forget('alertTitle'); ?>
                  <?php Session::forget('alertText'); ?>
                  <?php Session::forget('alertIcon'); ?>
              }
          });
      </script>
    @endif
    

    <div class="d-flex" id="wrapper">


            

      <div class="border-end"  id="sidebar-wrapper">
          <!-- comment -->
          <!-- for convenience in development -->
          <!-- Reusable Code for navigation bar BOOTSTRAP -->

          @include('partials.admin-sidebar')
      </div>



      <!-- Page content -->
      <div id="page-content-wrapper">
      <div class="container-fluid main-content-img ">
      </div>
      
      <div class="container-fluid main-content-logo "></div>
        <div class="container-fluid main-content-outer ">



          <div class="sidebar-icon" onclick="show()"><i class="bi bi-list"></i></div>
          
          <div class="container-fluid main-content-inner p-5 text-center">


              <!-- Main content here -->


          <!-- UPDATE, ADD to TABLE SECTION -->
          <div class="container-fluid container_inner-inner p-5 text-center ">
            <h3>UPDATE</h3>
            
            <form action="/ActionTransaction" method="post">
              @csrf

              <br>

              <div class="row">

                <div class="col-sm-6">
                  <div class="mb-1">
                      <label class="form-label" for="transaction-id" id="transaction-label">Transaction ID:</label>
                      <input type="hidden" class="form-control" id="transaction-id" name="transaction_id" readonly>
                  </div>
                </div>



                <div class="col-sm-6">
                  <div class="mb-1">
                      <label for="user-id" class="form-label" id="user-label">User ID: </label>
                      <input type="hidden" class="form-control" id="user-id" name="user_id" readonly>
                  </div>
                </div>

              </div>

              <br>

              <div class="row">

                  <div class="col-sm-3"></div>

                  <div class="col-sm-6">
                    <div class="mb-1">
                      <label for="book-id" class="form-label">Book ID</label>
                      <input type="text" class="form-control" id="book-id" name="book_id" placeholder="Book ID#">
                    </div>
                  </div>

                </div>



              <div class="row">
                  
                  <div class="col-sm-6">
                    <div class="mb-1">
                      <label for="borrow-date" class="form-label">Borrow Date</label>
                      <input type="text" class="form-control" id="borrow-date" name="borrow_date" placeholder="Borrow Date">
                    </div>
                  </div>

                  <div class="col-sm-6">
                    <div class="mb-1">
                      <label for="return-date" class="form-label">Return Date</label>
                      <input type="text" class="form-control" id="return-date" name="return_date" placeholder="Return Date">
                    </div>
                  </div>

              </div>

              <div class="row">

                <div class="col-sm-3">
                  <div class="mb-1">
                    <!-- 
                    <label for="approved" class="form-label">Approved</label>
                    -->
                    <input type="hidden" class="form-control" id="approved" name="approved" placeholder="Available">
                  </div>
                </div>
                  
                <div class="col-sm-3">
                  <div class="mb-1">
                    <!-- 
                    <label for="returned" class="form-label">Returned</label>
                    -->
                    <input type="hidden" class="form-control" id="returned" name="returned" placeholder="Copies">
                  </div>
                </div>

              </div>



              <div class="row">

                <div class="col-sm-5"></div>

                <div class="col-sm-2">
                  <div class="mb-1">
                      <label for="reserve-book-button" class="form-label">Submit ↓</label>
                      <button type="submit" class="form-control btn btn-dark" id="reserve-book-button" name="submit" value="submit">Submit</button>
                    </div>
                </div>

                <div class="col-sm-5"></div>

              </div>

            </form>

          </div>













            <!-- SEARCH SECTION -->
            <div class="container-fluid container_inner-inner p-5 text-center ">
              <h3>SEARCH</h3>
              <form method="get" action="{{ route('admin-transaction') }}">
              @csrf
              <div class="row">
                <div class="col-sm-8">
                  <div class="">
                    <label for="search-transaction" class="form-label"><i class="bi bi-search"> </i>Search Transaction</label>
                    <input type="text" class="form-control" id="search-transaction" name="search_transaction" placeholder="Search">
                  </div>
                </div>
                <div class="col-sm-4">
                  <div class="mb-1">
                    <label for="search-filter" class="form-label"><i class="bi bi-filter"></i>Search Filter</label>
                    <select class="form-control" id="search-filter" name="search_filter">
                      <option value="Transaction_ID" selected>Transaction ID</option>
                      <option value="User_ID">User ID</option>
                      <option value="Book_ID">Book ID</option>
                      <option value="Borrow_Date">Borrow Date</option>
                      <option value="Return_Date">Return Date</option>
                    </select>
                  </div>
                </div>
              </div>
              <div class="row">
                <div class="col-sm-2">
                  <div class="mb-1">
                    <label for="result-set" class="form-label">Result Set #</label>
                    <input type="text" class="form-control" id="result-set" name="result_set" placeholder="Must have value#" value="0">
                  </div>
                </div>
                <div class="col-sm-2">
                  <div class="mb-1">
                    <label for="result-limit" class="form-label">Result Limit #</label>
                    <input type="text" class="form-control" id="result-limit" name="result_limit" placeholder="Must have value#" value="25">
                  </div>
                </div>
                <div class="col-sm-4">
                  <div class="mb-3">
                    <label for="order-by-column" class="form-label"><i class="bi bi-filter"></i>Order By Column</label>
                    <select class="form-control" id="order-by-column" name="order_by_column">
                    <option value="Transaction_ID" selected>Transaction ID</option>
                      <option value="User_ID">User ID</option>
                      <option value="Book_ID">Book ID</option>
                      <option value="Borrow_Date">Borrow Date</option>
                      <option value="Return_Date">Return Date</option>
                    </select>
                  </div>
                </div>
                <div class="col-sm-2">
                  <div class="mb-3">
                    <label for="order" class="form-label"><i class="bi bi-filter"></i>Order</label>
                    <select class="form-control" id="order" name="order">
                      <option value="DESC" selected>DESC</option>
                      <option value="ASC">ASC</option>
                    </select>
                  </div>
                </div>
                <div class="col-sm-2">
                  <div class="mb-1">
                    <label for="confirm" class="form-label"><i class="bi bi-arrow-repeat"></i>Confirm Changes</label>
                    <button type="submit" class="form-control btn btn-dark" id="confirm" name="confirm"><i class="bi bi-arrow-repeat"></i>Confirm</button>
                  </div>
                </div>
              </div>
              </form>
            </div>







            <!-- BOOKS TABLE -->
            <div class="table-responsive-md">

                <h3>Pending Transactions</h3>

                <table class="table">
                    <caption>The Book Vault books table</caption>
                    <thead>
                        <tr>
                        <th scope="col">Transaction ID</th>
                        <th scope="col">User ID</th>
                        <th scope="col">Book ID</th>      
                        <th scope="col">Book Title</th>
                        <th scope="col">Borrow Date</th>
                        <th scope="col">Return Date</th>
                        <th scope="col">Approved</th>
                        <th scope="col">Returned</th>
                        <th scope="col">Approve Transaction</th>
                        <th scope="col">Reject Transaction</th>
                        </tr>
                      </thead>

                      <tbody>
                        @foreach ($transactions as $transaction)
                        <tr onclick="a_getTableValues(this)">
                            <th scope="row">{{ $transaction['Transaction_ID'] }}</th>
                            <td>{{ $transaction['User_ID'] }}</td>
                            <td>{{ $transaction['Book_ID'] }}</td>
                            <td>{{ $transaction['Book_Title'] }}</td>
                            <td>{{ $transaction['Borrow_Date'] }}</td>
                            <td>{{ $transaction['Return_Date'] }}</td>
                            <td>{{ $transaction['Approved'] }}</td>
                            <td>{{ $transaction['Returned'] }}</td>
                            <td scope="col"><a href="{{ route('transactions.approve', ['transactionID' => $transaction['Transaction_ID']]) }}">Approve</a></td>
                            <td scope="col"><a href="{{ route('transactions.reject', ['transactionID' => $transaction['Transaction_ID']]) }}">Reject</a></td>
                        </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>



          </div>
        </div>

            
      </div>
      
    </div>







</body>
</html>