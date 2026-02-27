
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

  <!-- Custom JavaScript and CSS -->
  <link rel="icon" type="image/x-icon" href="/assets/images/favicon.ico">
  <link rel="stylesheet" href=" {{asset('assets/css/navigation-bar.css')}} ">
  <link rel="stylesheet" href="{{asset('assets/css/side-bar.css')}}">
  <link rel="stylesheet" href="{{asset('assets/css/portal-main-content.css')}}">
  <link rel="stylesheet" href="{{asset('assets/css/table.css')}}"> 
  <link rel="stylesheet" href="{{asset('assets/css/portal-texts.css')}}">
  <script src="{{asset('assets/js/sidebar.js')}}"></script>
  
</head>
<body>
    <!-- comment -->
    <!-- for convenience in development -->
    <!-- Reusable Code for navigation bar BOOTSTRAP -->
    @include('partials.user-navigation-bar')


    <div class="d-flex" id="wrapper">


            

      <div class="border-end"  id="sidebar-wrapper">
          <!-- comment -->
          <!-- for convenience in development -->
          <!-- Reusable Code for navigation bar BOOTSTRAP -->
          @include('partials.user-sidebar')
      </div>



      <!-- Page content -->
      <div id="page-content-wrapper">
      <div class="container-fluid main-content-img ">
      </div>
      
      <div class="container-fluid main-content-logo "></div>
        <div class="container-fluid main-content-outer ">



          <div class="sidebar-icon" onclick="show()"><i class="bi bi-list"></i></div>
          
          <div class="container-fluid main-content-inner p-5 text-center">





                        <!-- BOOKS TABLE -->
                        <div class="table-responsive-md">

                          <h3>Fines</h3>
          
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