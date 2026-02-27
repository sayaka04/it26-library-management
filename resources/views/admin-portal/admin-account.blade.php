
<!DOCTYPE html>
<html lang="en">
<head>
  <title>The Book Vault</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta http-equiv="cache-control" content="private, max-age=0, no-cache">
<meta http-equiv="pragma" content="no-cache">
<meta http-equiv="expires" content="0">
<meta http-equiv="Cache-Control" content="nocache, no-store, max-age=0, must-revalidate">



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
  <link rel="stylesheet" href="{{asset('assets/css/portal-texts.css')}}">
  <script src="{{asset('assets/js/sidebar.js')}}"></script>
  <script src="{{asset('assets/js/radioButton.js')}}"></script>

</script>
  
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

             
              <h1>FrontPage</h1>            
        <br>

          <div class="row">

            <div class="col-sm-2"></div>

            <div class="col-sm-8">

              <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="inlineRadioOptions" 
                    id="inlineRadio1" value="option1" onclick="hideShowDiv_v2(1)" checked>
                <label class="form-check-label" for="inlineRadio1">Change Account Details</label>
              </div>
              <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="inlineRadioOptions"
                    id="inlineRadio2" value="option2" onclick="hideShowDiv_v2(2)">
                <label class="form-check-label" for="inlineRadio2">Change Username</label>
              </div>
              <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="inlineRadioOptions"
                    id="inlineRadio2" value="option2" onclick="hideShowDiv_v2(3)">
                <label class="form-check-label" for="inlineRadio2">Change Password</label>
              </div>

            </div>
          </div>


        <div id="HideShowDiv1">

            <form action="/ActionAccount1">
                @csrf
                <div class="row">
                <div class="col-sm-4"></div>
                <div class="col-sm-4">
                    <br>
                    <label for="name" class="form-label">Name</label>
                    <input type="text" class="form-control" id="name" name="name" placeholder="Name" value="{{ Auth::user()->User_Name }}">
                </div>
                </div>

                <div class="row">
                <div class="col-sm-4"></div>
                <div class="col-sm-4">
                    <br>
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email" placeholder="Email" value="{{ Auth::user()->Email }}">
                </div>
                </div>

                <div class="row">
                <div class="col-sm-4"></div>
                <div class="col-sm-4">
                    <br>
                    <label for="address" class="form-label">Address</label>
                    <input type="text" class="form-control" id="address" name="address" placeholder="Address" value="{{ Auth::user()->Address }}">
                </div>
                </div>

                <div class="row">
                <div class="col-sm-4"></div>
                <div class="col-sm-4">
                    <br>
                    <label for="birthdate" class="form-label">BirthDate</label>
                    <input type="date" class="form-control" id="birthdate" name="birthdate" value="{{ Auth::user()->Birthdate }}"> 
                </div>
                </div>

                <div class="row">
                <div class="col-sm-4"></div>
                <div class="col-sm-4">
                    <br>
                    <label for="gender" class="form-label">Gender</label>
                    <input type="text" class="form-control" id="gender" name="gender" placeholder="Gender" value="{{ Auth::user()->Gender }}">
                </div>
                </div>


                <div class="row">
                    <div class="col-sm-4"></div>
                    <div class="col-sm-4">
                        <br>
                        <input type="submit" value="Update Account details ">
                    </div>
                </div>
          
            </form> 
        </div>   



        <div id="HideShowDiv2" style="display:none">

            <form action="/ActionAccount2">
                @csrf
                <div class="row">
                <div class="col-sm-4"></div>
                <div class="col-sm-4">
                    <br>
                    <label for="old-username" class="form-label"><i class="bi bi-person-fill"></i> Old username:</label>
                    <input type="username" class="form-control" id="old-username" name="old_username" placeholder="Old username">
                </div>
                </div>

                <div class="row">
                <div class="col-sm-4"></div>
                <div class="col-sm-4">
                    <br>
                    <label for="new-username" class="form-label"><i class="bi bi-person-fill"></i> New username:</label>
                    <input type="username" class="form-control" id="new-username" name="new_username" placeholder="New username">
                </div>
                </div>


                <div class="row">
                <div class="col-sm-4"></div>
                <div class="col-sm-4">
                    <br>
                    <label for="confirm-username" class="form-label"><i class="bi bi-asterisk"></i> Confirm new username:</label>
                    <input type="username" class="form-control" id="confirm-username" name="confirm_username" placeholder="Confirm new username">
                </div>
                </div>

                <div class="row">
                    <div class="col-sm-4"></div>
                    <div class="col-sm-4">
                        <br>
                        <input type="submit" value="Change username ">
                    </div>
                </div>
          
            </form> 
        </div>   







        <div id="HideShowDiv3" style="display:none">

            <form action="/ActionAccount3">
                @csrf
                <div class="row">
                <div class="col-sm-4"></div>
                <div class="col-sm-4">
                    <br>
                    <label for="old-password" class="form-label"><i class="bi bi-asterisk"></i> Old password:</label>
                    <input type="password" class="form-control" id="old-password" name="old_password" placeholder="Old password">
                </div>
                </div>

                <div class="row">
                <div class="col-sm-4"></div>
                <div class="col-sm-4">
                    <br>
                    <label for="new-password" class="form-label"><i class="bi bi-asterisk"></i> New password:</label>
                    <input type="password" class="form-control" id="new-password" name="new_password" placeholder="New Password">
                </div>
                </div>


                <div class="row">
                <div class="col-sm-4"></div>
                <div class="col-sm-4">
                    <br>
                    <label for="confirm-password" class="form-label"><i class="bi bi-asterisk"></i> Confirm new Password:</label>
                    <input type="password" class="form-control" id="confirm-password" name="confirm_password" placeholder="Confirm new password">
                </div>
                </div>

                <div class="row">
                    <div class="col-sm-4"></div>
                    <div class="col-sm-4">
                        <br>
                        <input type="submit" value="Change password ">
                    </div>
                </div>
          
            </form> 
        </div>   





    </div>  
  </div>

      
</div>

</div>




</body>
</html>