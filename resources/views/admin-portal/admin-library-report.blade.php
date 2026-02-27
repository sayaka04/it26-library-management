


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
  <link rel="stylesheet" href="{{asset('assets/css/portal-texts.css')}}">
  <script src="{{asset('assets/js/sidebar.js')}}"></script>
  <script src="{{asset('assets/js/radioButton.js')}}"></script>

  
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


        <div class="container-fluid container_inner-inner p-5 text-center ">
        <br>
        <h1>Annual Library Report</h1>
        <br>
        <h3>This page generates a PDF for the library's overall stats and reports</h3>
        <br>


        <form action="/ActionGenerate">
          @csrf

          <div class="row">

            <div class="col-sm-2"></div>

            <div class="col-sm-8">

              <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="inlineRadioOptions" 
                    id="inlineRadio1" value="option1" onclick="hideShowDiv(1)" checked>
                <label class="form-check-label" for="inlineRadio1">Annual</label>
              </div>
              <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="inlineRadioOptions"
                    id="inlineRadio2" value="option2" onclick="hideShowDiv(2)">
                <label class="form-check-label" for="inlineRadio2">Custom</label>
              </div>

            </div>
          </div>

          <div id="HideShowDiv" style="display:none">
            <div class="row">
              <div class="col-sm-4"></div>
              <div class="col-sm-4">
                <br>
                <label for="fromDate" class="form-label"><i class="bi bi-calendar-event"></i> From:</label>
                <input type="date" class="form-control" id="fromDate" name="fromDate" value="{{ date('Y') }}-01-01"> 
              </div>
            </div>

            <div class="row">
              <div class="col-sm-4"></div>
              <div class="col-sm-4">
                <br>
                <label for="toDate" class="form-label"><i class="bi bi-calendar-event"></i> To:</label>
                <input type="date" class="form-control" id="toDate" name="toDate" value="{{ date('Y-m-d') }}"> 
              </div>
            </div>
          </div>


          <div class="row">
            <div class="col-sm-4"></div>

            

            <div class="col-sm-4">
              <br>
              <input type="submit" value="Generate Report! ">
            </div>
          </div>
          
        </form> 

      </div>   
              





    </div>  
  </div>

      
</div>

</div>




</body>
