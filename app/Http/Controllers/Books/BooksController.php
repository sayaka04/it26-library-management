<?php

namespace App\Http\Controllers\Books;
use Illuminate\Support\Facades\Session;

use Illuminate\Support\Facades\Auth;

use App\Models\Books;
use App\Models\Archive;
use App\Models\Transaction;
use App\Models\Bookmark;
use Illuminate\Http\Request;

class BooksController {
    
    public function showAlert($alertTitle, $alertText, $alertIcon){
        Session::flash('alertShow', true);
        Session::flash('alertTitle', $alertTitle);
        Session::flash('alertText', $alertText);
        Session::flash('alertIcon', $alertIcon);
    }

    public function getSearchValues(Request $request){

        try {
            return $request->validate([
                'search_book' => '',
                'search_filter' => 'required',
                'result_set' => 'required',
                'result_limit' => 'required',
                'order_by_column' => 'required',
                'order' => 'required',
            ]);


        }catch (\Illuminate\Validation\ValidationException $e) {
            return false;
        }
    }

    public function getBooks(Request $request) {

        //getSearchValues(Request $request) FUNCTION
        $data = $this->getSearchValues($request);

        if(!empty($data)){

            $query = Books::query()
            ->where($data['search_filter'], 'like', '%' . $data['search_book'] . '%')
            ->where('Is_Archived', false)
            ->orderBy($data['order_by_column'], $data['order'])
            ->limit($data['result_limit'])
            ->offset($data['result_set']);

            $books = $query->get();
            if(Auth::user()->Is_Admin == 1){return view('admin-portal.admin-books', ['books' => $books]);}
            else{{return view('user-portal.user-books', ['books' => $books]);}}

        }
        else{

            $books = Books::where('Is_Archived', false)->take(10)->get();
            if(empty($books)){abort(500, 'Database fetch failed');}

            if(Auth::user()->Is_Admin == 1){return view('admin-portal.admin-books', ['books' => $books]);}
            else{{return view('user-portal.user-books', ['books' => $books]);}}
        }
        

    }



    public function getValues(Request $request)
    {
        try{
            return $request->validate([
                'book_id' => '',
                'book_title' => 'required',
                'author' => 'required',
                'isbn' => 'required',
                'published_date' => 'required',
                'ddc_class' => 'required',
                'class_number' => 'required',
                'available' => 'required',
                'copies' => 'required',
                'value' => 'required'
            ]);
        }catch (\Illuminate\Validation\ValidationException $e) {
            return false;
        }
    }

    public function userTransactBooks(Request $request){
        try{
            $request->validate([
                'book_id' => 'required'
            ]);
        }catch (\Illuminate\Validation\ValidationException $e) {
            $this->showAlert("Message:", "Fill out the required things!", "warning");
            return redirect()->back();
        }


        if ($request->has('borrow')) {

            $userID = Auth::id();
            $bookID = request('book_id');
            $currentDate = now()->toDateString();

            $returnDate = date("Y-m-d", strtotime(request('return_date')));

            if(empty($returnDate) || $returnDate === '1970-01-01') {
                // Handle the case where no date is selected
                $this->showAlert("No date!", "Return date must be picked", "warning");
                return redirect()->back();
            }

            $transaction = new Transaction();
            $transaction->User_ID = $userID;
            $transaction->Book_ID = $bookID;
            $transaction->Borrow_Date = $currentDate;
            $transaction->Return_Date = $returnDate;

            $transaction->save();

            $this->showAlert("Query successful!", "Get your book approved in the counter", "success");
            return redirect()->back();

        } elseif ($request->has('add_to_bookmark')) {

            $bookmark = new Bookmark();
            $bookmark->User_ID = Auth::user()->User_ID;
            $bookmark->Book_ID = $request->input('book_id');

            $bookmark->save();

            $this->showAlert("Query successful!", "Book added to bookmark successfully", "success");
            return redirect()->back();

        }


        
        
    }

    public function booksAddUpdate(Request $request){
        $data = $this->getValues($request);

        if(!empty($data)){

            if ($request->has('update')) {
                
                $book = Books::find($data['book_id']);
                
                if ($book) {
                    $book->Book_Title = $data['book_title'];
                    $book->Author = $data['author'];
                    $book->ISBN = $data['isbn'];
                    $book->Published_Date = $data['published_date'];
                    $book->DDC_Class = $data['ddc_class'];
                    $book->Class_Number = $data['class_number'];
                    $book->Available = $data['available'];
                    $book->Copies = $data['copies'];
                    $book->Value = $data['value'];
                    $book->updated_at = now();
                    $book->save();

                    $this->showAlert("Message:", "update successful!", "success");
                    return redirect()->back();
                }

            }elseif ($request->has('add')){
                $book = new Books();
                $book->Book_Title = $data['book_title'];
                $book->Author = $data['author'];
                $book->ISBN = $data['isbn'];
                $book->Published_Date = $data['published_date'];
                $book->DDC_Class = $data['ddc_class'];
                $book->Class_Number = $data['class_number'];
                $book->Available = $data['available'];
                $book->Copies = $data['copies'];
                $book->Value = $data['value'];
                $book->created_at = now();
                $book->updated_at = now();
                $book->save();

                $this->showAlert("Message:", "add successful!", "success");
                return redirect()->back();
            }elseif($request->has('archive')){
                $book = Books::find($data['book_id']);
                
                if ($book) {
                    $book->Is_Archived = true;
                    $book->save();


                    $archive = new Archive();
                    $archive->Book_ID = $data['book_id'];
                    $archive->created_at = now();
                    $archive->updated_at = now();
                    $archive->save();

                    $this->showAlert("Book Archived:", "successfully!", "success");
                    return redirect()->back();
                }
            }


        }
        elseif($request->has('quickArchive')){
            if ($this->quickArchiveBooks() !== false) {
                $this->showAlert("Books Archived", "The automated archiving of books was successful!", "success");
                return redirect()->back();
            } else {
                $this->showAlert("Archive Error", "There was an error in the automated archiving process. Please try again later.", "error");
                return redirect()->back();
            }
            

            
        }else{
            
            $this->showAlert("Message:", "Please ensure all fields are filled out.", "warning");
            return redirect()->back();
        }

    }

    public function quickArchiveBooks()
    {
        // Retrieve books that meet the criteria
        $booksToArchive = Books::where('Published_Date', '<', date('Y-m-d', strtotime('-30 years')))
            ->where(function ($query) {
                $query->whereBetween('Class_Number', [300, 399]) //Technology and applied sciences
                    ->orWhereBetween('Class_Number', [500, 699]) //Natural sciences and mathematics
                    ->orWhereBetween('Class_Number', [900, 999]); //History and geography-related subjects
            })
            ->get();
    
        // Update Is_Archived to true for the retrieved books and transfer them to the archive
        foreach ($booksToArchive as $book) {
            // Check if the book is already in the archive
            $existingArchive = Archive::where('Book_ID', $book->Book_ID)->exists();
    
            if (!$existingArchive) {
                $book->Is_Archived = true;
                $book->save();
    
                // Transfer book to the archive
                Archive::create([
                    'Book_ID' => $book->Book_ID,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
    
    

}
