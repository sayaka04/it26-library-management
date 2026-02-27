

<!DOCTYPE html>
<html lang="en">
<head>
  <title>The Book Vault</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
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


            <h1>Sign Up Form</h1>

            <div class="container div-sign-up mt-5">
            <form action="/ActionSignUp" method="post">
            @csrf

                <div class="mb-3">
                  <label for="username" class="form-label"><i class="bi bi-person-fill"></i>Username</label>
                  <input type="text" class="form-control" id="username" name="username">
                </div>
                <div class="mb-3">
                  <label for="password" class="form-label"><i class="bi bi-asterisk"></i>Password</label>
                  <input type="password" class="form-control" id="password" name="password">
                </div>


                <div class="row">
          
                  <div class="col-sm">
                    <div class="mb-3">
                      <label for="name" class="form-label">Name</label>
                      <input type="text" class="form-control" id="name" name="name">
                    </div>
                  </div>

                </div>

                <div class="row">
                  
                  <div class="col-sm">
                    <div class="mb-3">
                      <label for="email" class="form-label"><i class="bi bi-envelope-at-fill"></i>Email</label>
                      <input type="email" class="form-control" id="email" name="email">
                    </div>
                  </div>

                  <div class="col-sm">
                    <div class="mb-3">
                      <label for="address" class="form-label"><i class="bi bi-geo-alt-fill"></i>Address</label>
                      <input type="text" class="form-control" id="address" name="address">
                    </div>
                  </div>

                </div>


                <div class="row">
                  
                  <div class="col-sm">
                    <div class="mb-3">
                      <label for="birthdate" class="form-label"><i class="bi bi-calendar-event"></i>Birthdate</label>
                      <input type="date" class="form-control" id="birthdate" name="birthdate"> 
                    </div>
                  </div>

                  <div class="col-sm">
                    <div class="mb-3">
                      <label for="gender" class="form-label"><i class="bi bi-gender-ambiguous"></i>Gender</label>
                      <select class="form-control" id="gender" name="gender">
                        <option value="Unselected" disabled selected>Choose option</option>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                        <option value="Other">Other</option>
                      </select>
                    </div>
                  </div>

                </div>

                <button type="submit" class="btn btn-dark" id="submit" name="submit">Submit</button>

              </form>
            </div>



          </div>  
        </div>

            
      </div>
      
    </div>


</body>
</html>
