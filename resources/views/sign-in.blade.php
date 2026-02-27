

<!DOCTYPE html>
<html lang="en">
<head>
  <title>The Book Vault</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta http-equiv="pragma" content="no-cache">
<meta http-equiv="expires" content="0">
<meta http-equiv="Cache-Control" content="nocache, no-store, max-age=0, must-revalidate">



  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
  
  <link rel="icon" type="image/x-icon" href="/assets/images/favicon.ico">
  <link rel="stylesheet" href=" {{asset('assets/css/navigation-bar.css')}} ">
  <link rel="stylesheet" href="{{asset('assets/css/main-content.css')}}">
  <link rel="stylesheet" href="{{asset('assets/css/texts.css')}}">
</head>
<body>
  
  
    <!-- comment -->
    <!-- for convenience in development -->
    <!-- Reusable Code for navigation bar BOOTSTRAP -->
    <!-- Reusable Code for navigation bar BOOTSTRAP -->
    @include('partials.navigation-bar')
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



    <!-- comment -->
    <!-- main DIV for body -->
      <!-- Page content -->
      <div id="page-content-wrapper">
      <div class="container-fluid main-content-img ">
      </div>
      
      <div class="container-fluid main-content-logo "></div>
        <div class="container-fluid main-content-outer ">




          
          <div class="container-fluid main-content-inner p-5 text-center">

            <h1>Sign In</h1>
            <br>

            <div class="container div-sign-in">
              <form action="/ActionSignIn" method="post">
                @csrf
                <div class="mb-3">
                  <label for="exampleInputEmail1" class="form-label"><i class="bi bi-person-fill"></i>Username</label>
                  <input type="text" class="form-control" id="exampleInputEmail1" name="username" aria-describedby="emailHelp">
                  <div id="emailHelp" class="form-text">We'll never share your email with anyone else.</div>
                </div>
                <div class="mb-3">
                  <label for="exampleInputPassword1" class="form-label"><i class="bi bi-asterisk"></i>Password</label>
                  <input type="password" class="form-control" id="exampleInputPassword1" name="password">
                </div>
                <button type="submit" class="btn btn-dark" name="submit">Submit</button>
              </form>
            </div>

          </div>
        </div>

            
      </div>
      
    </div>



</body>
</html>
