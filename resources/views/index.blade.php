

<!DOCTYPE html>
<html lang="en">
<head>
  <title>The Book Vault</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

  <link rel="icon" type="image/x-icon" href="/assets/images/favicon.ico">
  <link rel="stylesheet" href=" {{asset('assets/css/navigation-bar.css')}} ">
  <link rel="stylesheet" href="{{asset('assets/css/main-content.css')}}">
  <link rel="stylesheet" href="{{asset('assets/css/texts.css')}}">


</head>
<body>

    <!-- comment -->
    <!-- for convenience in development -->
    <!-- Reusable Code for navigation bar BOOTSTRAP -->
    @include('partials.navigation-bar')

    <!-- comment -->
    <!-- main DIV for body -->
      <!-- Page content -->
      <div id="page-content-wrapper">
      <div class="container-fluid main-content-img ">
      </div>
      
      <div class="container-fluid main-content-logo "></div>
        <div class="container-fluid main-content-outer ">




          
          <div class="container-fluid main-content-inner p-5 text-center">


            <div class="cont">
              <div class="b1">

                <h1>Welcome to TheBookVault: Your Premier Library Management System</h3>

                <p>At TheBookVault, we are committed to enhancing the library experience for both administrators and patrons. 
                   Our cutting-edge Library Management System is designed to simplify and streamline the operations of modern libraries, 
                   making it easier than ever to browse books, bookmark interesting books, and also discover different genres. </p>
              
              </div>
              <div class="b2">

                <h3>Experience the Future of Library Management</h3>

                <p>Whether you run a public library, an academic institution, or a private collection, 
                   TheBookVault is designed to meet your unique needs. 
                   Explore our comprehensive features, request a demo, 
                   and discover how TheBookVault can transform your library management.</p>
              
              </div>
              <div class="b3">

                <h3>Discover TheBookVault</h3>

                <p>Enjoy a user-friendly and visually appealing interface that makes navigation a breeze. Easily organize and manage books with vast and diverse range of genres, 
                   Quickly locate materials with advanced search options. Track member information, borrowing history, and communication with our robust member management features. 
                   Automate check-ins and check-outs, due date reminders, and overdue fee calculations to enhance efficiency. Access real-time data and analytics to make informed decisions and improve library services.</p>
              </div>
            </div>


          </div>  
        </div>

            
      </div>
      
    </div>





</body>
</html>
