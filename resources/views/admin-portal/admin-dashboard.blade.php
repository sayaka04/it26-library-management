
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
  <link rel="stylesheet" href="{{asset('assets/css/portal-texts.css')}}">
  <script src="{{asset('assets/js/sidebar.js')}}"></script>



</head>
<body>
    <!-- comment -->
    <!-- for convenience in development -->
    <!-- Reusable Code for navigation bar BOOTSTRAP -->
    @include('partials.admin-navigation-bar')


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

              <div class="mb-1">
                <label for="search-filter" class="form-label"><i class="bi bi-filter"></i>Dashboard Filter</label>
                <select class="form-control" id="search-filter">
                  <option value="1" selected>TODAY</option>
                  <option value="2">THIS MONTH</option>
                  <option value="3">THIS YEAR</option>
                </select>
              </div>



              <div class="row">
                <h3>Transactions</h3>
                <div class="col-sm-3">
                  <div class="container-fluid container_box p-5 text-center ">
                    <h5>Pending Approval:</h5>
                    <h2>{{ $pendings }}</h2>
                  </div>
                </div>
  
                <div class="col-sm-3">
                  <div class="container-fluid container_box p-5 text-center ">
                    <h5>Pending Return:</h5>
                    <h2>{{ $returns }}</h2>
                  </div>
                </div>

                <div class="col-sm-3">
                    <div class="container-fluid container_box p-5 text-center ">
                        <h5>Fines:</h5>
                        <h2>{{ $fines }}</h2>
                    </div>
                </div>

                <div class="col-sm-3">
                    <div class="container-fluid container_box p-5 text-center ">
                        <h5>Total Transactions:</h5>
                        <h2>{{ $total }}</h2>
                    </div>
                </div>
    
              </div>







    </div>  
  </div>

      
</div>

</div>



</body>
</html>