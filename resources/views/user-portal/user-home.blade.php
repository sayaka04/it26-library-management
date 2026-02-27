
<!DOCTYPE html>
<html lang="en">
<head>
  <title>The Book Vault</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta http-equiv="pragma" content="no-cache">
<meta http-equiv="expires" content="0">
<meta http-equiv="Cache-Control" content="nocache, no-store, max-age=0, must-revalidate">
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


              <!-- Main content here -->

             
              <h1>FrontPage</h1>
    
              <h3>Start</h3>
              <br>
    
              <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit...</p>
              <p>Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris...</p>
              <br>
                        
              <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit...</p>
              <p>Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris...</p>
              <br>
    
              <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit...</p>
              <p>Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris...</p>
              <br>
    
              <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit...</p>
              <p>Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris...</p>
              <br>
    
              <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit...</p>
              <p>Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris...</p>
              <br>
                
              <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit...</p>
              <p>Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris...</p>
              <br>
    
              <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit...</p>
              <p>Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris...</p>
              <br>
    
              <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit...</p>
              <p>Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris...</p>
              <br>

              
    
              <h3>END</h3>



    </div>  
  </div>

      
</div>

</div>



</body>
</html>