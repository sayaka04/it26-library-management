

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
  <script src="{{asset('assets/js/fine.js')}}"></script>
  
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
              <form action="/ActionFines" method="post">
                @csrf

            <br>

                <div class="row">

                <div class="col-sm-4">
                      <div class="mb-1">
                        <label for="fine-id" id="fine-label" class="form-label">Fine ID: </label>
                        <input type="hidden" class="form-control" id="fine-id" name="fine_id" placeholder="Fine ID#" readonly>
                      </div>
                    </div>
  
                    <div class="col-sm-4">
                      <div class="mb-1">
                        <label for="transaction-id" id="transaction-label" class="form-label">Transaction ID: </label>
                        <input type="hidden" class="form-control" id="transaction-id" name="transaction_id" placeholder="Transaction ID#" readonly>
                      </div>
                    </div>

                    <div class="col-sm-4">
                      <div class="mb-1">
                        <label for="user-id" id="user-label" class="form-label">User ID: </label>
                        <input type="hidden" class="form-control" id="user-id" name="user_id" placeholder="User ID#" readonly>
                      </div>
                    </div>
        </div>

        <br>


                  <div class="row">
  
                    <div class="col-sm-4">
                        <div class="mb-1">
                          <label for="reason" class="form-label">Reason</label>
                          <input type="text" class="form-control" id="reason" name="reason" placeholder="Reason">
                        </div>
                      </div>
                      
                      <div class="col-sm-4">
                        <div class="mb-1">
                          <label for="amount" class="form-label">Amount</label>
                          <input type="text" class="form-control" id="amount" name="amount" placeholder="#">
                        </div>
                      </div>
  
                      <div class="col-sm-4">
                      <div class="mb-1">
                        <label for="paid" class="form-label">Paid</label>
                        <input type="text" class="form-control" id="paid" name="paid" placeholder="true/false">
                      </div>
                    </div>
  
                  </div>
  
  

  
                  <div class="row">
  
                    <div class="col-sm-5">
                    </div>
  
                      <div class="col-sm-2">
                        <div class="mb-1">
                            <label for="reserve-book-button" class="form-label">Submit ↓</label>
                            <button type="submit" class="form-control btn btn-dark" id="reserve-book-button" value="Reserve Book" onclick="reserve()">Submit</button>
                          </div>
                      </div>
  
                      <div class="col-sm-5">
                      </div>
  
                  </div>
  
                </form>
  
              </div>
              













            <!-- SEARCH SECTION -->
            <div class="container-fluid container_inner-inner p-5 text-center ">
                <h3>SEARCH</h3>
                <form method="get" action="{{ route('admin-fines') }}">
                @csrf
                <div class="row">
                  <div class="col-sm-8">
                    <div class="">
                      <label for="search-book" class="form-label"><i class="bi bi-search"> </i>Search Fines</label>
                      <input type="text" class="form-control" id="search-fines" name="search_fines" placeholder="Search">
                    </div>
                  </div>
                  <div class="col-sm-4">
                    <div class="mb-1">
                      <label for="search-filter" class="form-label"><i class="bi bi-filter"></i>Search Filter</label>
                      <select class="form-control" id="search-filter" name="search_filter">
                        <option value="Fine_ID" selected>Fine ID</option>
                        <option value="Fines.Transaction_ID">Transaction ID</option>
                        <option value="Transaction.User_ID">User ID</option>
                        <option value="Transaction.Book_ID">Book ID</option>
                        <option value="Book.Book_Title">Book Title</option>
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
                        <option value="Fine_ID" selected>Fine ID</option>
                        <option value="Transaction_ID">Transaction ID</option>
                        <option value="Reason">Reason</option>
                        <option value="Amount">Amount</option>
                      </select>
                    </div>
                  </div>
                  <div class="col-sm-2">
                    <div class="mb-3">
                      <label for="order" class="form-label"><i class="bi bi-filter"></i>Order</label>
                      <select class="form-control" id="order" name="order">
                        <option value="DESC"selected>DESC</option>
                        <option value="ASC">ASC</option>
                      </select>
                    </div>
                  </div>
                  <div class="col-sm-2">
                    <div class="mb-1">
                      <label for="confirm" class="form-label"><i class="bi bi-arrow-repeat"></i>Confirm Changes</label>
                      <button type="submit" class="form-control btn btn-dark" id="confirm" onclick="alert('Search result change')"><i class="bi bi-arrow-repeat"></i>Confirm</button>
                    </div>
                  </div>
                </div>
                </form>
              </div>
  
  
  
  
  
  


            <!-- BOOKS TABLE -->
            <div class="table-responsive-md">

                <h3>User Fines</h3>

                <table class="table">
                  <caption>OverDue Fines</caption>
                  <thead>
                    <tr>
                      <th scope="col">Fine ID</th>
                      <th scope="col">Transaction ID</th>
                      <th scope="col">User_ID</th>
                      <th scope="col">Book ID</th>
                      <th scope="col">Book Title</th>
                      <th scope="col">Reason</th>
                      <th scope="col">Amount</th>
                      <th scope="col">Fine Settled</th>
                      <th scope="col">Paid</th>
                    </tr>
                  </thead>

                  <tbody>
                    @foreach ($fines as $fine)
                    <tr onclick="a_getTableValues(this)">
                        <th scope="row">{{ $fine['Fine_ID'] }}</th>
                        <td>{{ $fine['Transaction_ID'] }}</td>
                        <td>{{ $fine['User_ID'] }}</td>
                        <td>{{ $fine['Book_ID'] }}</td>
                        <td>{{ $fine['Book_Title'] }}</td>
                        <td>{{ $fine['Reason'] }}</td>
                        <td>{{ $fine['Amount'] }}</td>
                        <td>{{ $fine['Paid'] }}</td>
                        <td scope="col"><a href="{{ route('fines.paid', ['fineID' => $fine['Fine_ID']]) }}">Fine paid</a></td>
                        
                    </tr>
                    @endforeach
                </tbody>

                </table>
              </div>
              


              


              <p>Handle the book with care, don't lose it, and make sure to return the books on time to avoid any fees!</p>



    </div>  
  </div>

      
</div>

</div>



</body>
</html>