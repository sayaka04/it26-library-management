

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
  <script src="{{asset('assets/js/book.js')}}"></script>
  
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







          <!-- UPDATE, ADD to TABLE SECTION -->
          <div class="container-fluid container_inner-inner p-5 text-center ">
            <h3>MANAGE</h3>
          <form action="/ActionBooks" method="post">
            @csrf
    
    <br>
    <div class="row">
    <div class="col-sm-4"></div>
        <div class="col-sm-4">
            <div class="mb-1">
                <label for="book-id" id="book-label" class="form-label">Book ID: </label>
                <input type="hidden" class="form-control" id="book-id" name="book_id" placeholder="ID#" readonly>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-sm-3">
            <div class="mb-1">
                <label for="book-title" class="form-label">Book Title</label>
                <input type="text" class="form-control" id="book-title" name="book_title" placeholder="Book Title">
            </div>
        </div>

        <div class="col-sm-3">
            <div class="mb-1">
                <label for="book-author" class="form-label">Author</label>
                <input type="text" class="form-control" id="book-author" name="author" placeholder="Author">
            </div>
        </div>

        <div class="col-sm-3">
            <div class="mb-1">
                <label for="book-isbn" class="form-label">ISBN</label>
                <input type="text" class="form-control" id="book-isbn" name="isbn" placeholder="####">
            </div>
        </div>

        <div class="col-sm-3">
            <div class="mb-1">
                <label for="book-published-date" class="form-label">Published Date</label>
                <input type="text" class="form-control" id="book-published-date" name="published_date" placeholder="YYYY-MM-DD">
            </div>
        </div>


    </div>

    <div class="row">

    <div class="col-sm-3">
            <div class="mb-1">
                <label for="book-ddc-class" class="form-label">DDC Class</label>
                <input type="text" class="form-control" id="book-ddc-class" name="ddc_class" placeholder="DDC Class">
            </div>
        </div>

        <div class="col-sm-2">
            <div class="mb-1">
                <label for="book-class-number" class="form-label">Class Number</label>
                <input type="text" class="form-control" id="book-class-number" name="class_number" placeholder="###">
            </div>
        </div>

        <div class="col-sm-2">
            <div class="mb-1">
                <label for="book-available" class="form-label">Available</label>
                <input type="text" class="form-control" id="book-available" name="available" placeholder="Yes/No">
            </div>
        </div>

        <div class="col-sm-2">
            <div class="mb-1">
                <label for="book-copies" class="form-label">Copies</label>
                <input type="text" class="form-control" id="book-copies" name="copies" placeholder="#">
            </div>
        </div>

        <div class="col-sm-3">
            <div class="mb-1">
                <label for="book-value" class="form-label">Book Value</label>
                <input type="text" class="form-control" id="book-value" name="value" placeholder="#">
            </div>
        </div>
    </div>

    <div class="row">

        <div class="col-sm-3">
        </div>

        <div class="col-sm-2">
            <div class="mb-1">
                <label for="reserve-book-button" class="form-label">Quick Archive</label>
                <button type="submit" class="form-control btn btn-dark" id="reserve-book-button"onclick="//reserve()" name="quickArchive">Quick Archive</button>
            </div>
        </div>

        <div class="col-sm-2">
            <div class="mb-1">
                <label for="reserve-book-button" class="form-label">Archive One</label>
                <button type="submit" class="form-control btn btn-dark" id="reserve-book-button"onclick="//reserve()" name="archive">Archive</button>
            </div>
        </div>

        <div class="col-sm-2">
            <div class="mb-1">
                <label for="reserve-book-button" class="form-label">ADD ↓</label>
                <button type="submit" class="form-control btn btn-dark" id="reserve-book-button" value="add" name="add">ADD</button>
            </div>
        </div>

        <div class="col-sm-2">
            <div class="mb-1">
                <label for="reserve-book-button" class="form-label">UPDATE ↓</label>
                <button type="submit" class="form-control btn btn-dark" id="reserve-book-button" name="update">UPDATE</button>
            </div>
        </div>
    </div>

</form>


            </div>






          <!-- SEARCH SECTION -->
          <div class="container-fluid container_inner-inner p-5 text-center ">
              <h3>SEARCH</h3>
              
              <form method="get" action="{{ route('admin-books') }}">
                @csrf
              <div class="row">
                <div class="col-sm-8">
                  <div class="">
                    <label for="search-book" class="form-label"><i class="bi bi-search"> </i>Search Book</label>
                    <input type="text" class="form-control" id="search-book" name="search_book" placeholder="Search">
                  </div>
                </div>
                <div class="col-sm-4">
                  <div class="mb-1">
                    <label for="search-filter" class="form-label"><i class="bi bi-filter"></i>Search Filter</label>
                    <select class="form-control" id="search-filter" name="search_filter">
                      <option value="Book_Title" selected>Title</option>
                      <option value="Book_ID">ID</option>
                      <option value="Author">Author</option>
                      <option value="DDC_Class">DDC Class</option>
                      <option value="Class_Number">Class Number</option>
                      <option value="Published_Date">Publish Date</option>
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
                    <option value="Book_Title" selected>Title</option>
                      <option value="Book_ID" selected>ID</option>
                      <option value="Author">Author</option>
                      <option value="DDC_Class">DDC Class</option>
                      <option value="Class_Number">Class Number</option>
                      <option value="Published_Date">Publish Date</option>
                    </select>
                  </div>
                </div>
                <div class="col-sm-2">
                  <div class="mb-3">
                    <label for="order" class="form-label"><i class="bi bi-filter"></i>Order</label>
                    <select class="form-control" id="order" name="order">
                      <option value="ASC"selected>ASC</option>
                      <option value="DESC">DESC</option>
                    </select>
                  </div>
                </div>
                <div class="col-sm-2">
                  <div class="mb-1">
                    <label for="confirm" class="form-label"><i class="bi bi-arrow-repeat"></i>Confirm Changes</label>
                    <button type="submit" class="form-control btn btn-dark" id="confirm"><i class="bi bi-arrow-repeat"></i>Confirm</button>
                  </div>
                </div>
              </div>
              </form>
            </div>
            







            























            <!-- BOOKS TABLE -->
            <div class="table-responsive-md">

                <h3>BOOK TABLE</h3>

                <table class="table">
                    <caption>The Book Vault books table</caption>
                    <thead>
                        <tr>
                        <th scope="col">Book ID</th>
                        <th scope="col">Book Title</th>
                        <th scope="col">Author</th>
                        <th scope="col">ISBN</th>
                        <th scope="col">Published Date</th>
                        <th scope="col">DDC Class</th>
                        <th scope="col">Class Number</th>
                        <th scope="col">Available</th>
                        <th scope="col">Copies</th>
                        <th scope="col">Value</th>
                        </tr>
                    </thead>
                    
                    <tbody>
                      @foreach($books as $book)
                      <tr onclick="a_getBookValues(this)">
                          <th scope="row">{{ $book->Book_ID }}</th>
                          <td>{{ $book->Book_Title }}</td>
                          <td>{{ $book->Author }}</td>
                          <td>{{ $book->ISBN }}</td>
                          <td>{{ $book->Published_Date }}</td>
                          <td>{{ $book->DDC_Class }}</td>
                          <td>{{ $book->Class_Number }}</td>
                          <td>{{ $book->Available }}</td>
                          <td>{{ $book->Copies }}</td>
                          <td>{{ $book->Value }}</td>
                      </tr>
                      @endforeach
                  </tbody>
                    
                </table>
            </div>



          </div>  

          
        </div>

            
      </div>
      
    </div>



</body>
</html>