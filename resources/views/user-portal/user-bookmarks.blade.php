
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
  <script src="{{asset('assets/js/book.js')}}"></script>

  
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


            <!-- //--------------------MAIN CONTENT--------------------// here -->



            <!-- BOOKS TABLE -->
              <div class="table-responsive-md">

                <h3>Bookmarks</h3>

                <table class="table">
                  <caption>The Book Vault books table</caption>
                  <thead>
                    <tr>
                      <th scope="col">Bookmark ID</th>
                      <th scope="col">Book ID</th>
                      <th scope="col">Book Title</th>
                      <th scope="col">Author</th>
                      <th scope="col">Published Date</th>
                      <th scope="col">DDC Class</th>
                      <th scope="col">Class Number</th>
                      <th scope="col">Available</th>
                      <th scope="col">Copies</th>
                      <th scope="col">Remove from bookmark</th>
                    </tr>
                  </thead>
                  <tbody>
                      @foreach ($bookmarks as $bookmark)
                      <tr onclick="a_getTableValues(this)">
                          <th scope="row">{{ $bookmark['Bookmark_ID'] }}</th>
                          <td>{{ $bookmark['Book_ID'] }}</td>
                          <td>{{ $bookmark['Book_Title'] }}</td>
                          <td>{{ $bookmark['Author'] }}</td>
                          <td>{{ $bookmark['Published_Date'] }}</td>
                          <td>{{ $bookmark['DDC_Class'] }}</td>
                          <td>{{ $bookmark['Class_Number'] }}</td>
                          <td>{{ $bookmark['Available'] }}</td>
                          <td>{{ $bookmark['Copies'] }}</td>
                          <td scope="col"><a href="{{ route('bookmark.remove', ['bookmarkID' => $bookmark['Bookmark_ID']]) }}">Remove</a></td>
                      </tr>
                      @endforeach
                  </tbody>
              </div>


          </div>  
        </div>

            
      </div>
      
    </div>




</body>
</html>