<?php

namespace App\Http\Controllers\Archive;

use App\Http\Controllers\Books\BooksController;
use Illuminate\Http\Request;
use App\Models\Books;
use App\Models\Archive;
use Illuminate\Support\Facades\Auth;
class ArchiveController extends BooksController
{

    public function method1(Request $request){
        return BooksController::getBooks($request);
    }
    

    public function getArchive(Request $request){
        $data = BooksController::getSearchValues($request);

        if(!empty($data)){

            $books = Archive::join('books', 'archive.Book_id', '=', 'books.book_id')
            ->where('books.' . $data['search_filter'], 'like', '%' . $data['search_book'] . '%')
            ->orwhere('archive.Archive_ID', 'like', '%' . $data['search_book'] . '%')
            ->orderBy('books.' . $data['order_by_column'], $data['order'])
            ->limit($data['result_limit'])
            ->offset($data['result_set'])
            ->get();
        
            if(Auth::user()->Is_Admin == 1){return view('admin-portal.admin-archive', ['books' => $books]);}
            else{{return view('user-portal.user-archive', ['books' => $books]);}}

        }
        else{

            $books = Archive::join('books', 'archive.Book_id', '=', 'books.book_id')
            ->take(10)
            ->get();
            if(empty($books)){abort(500, 'Database fetch failed');}

            if(Auth::user()->Is_Admin == 1){return view('admin-portal.admin-archive', ['books' => $books]);}
            else{{return view('user-portal.user-archive', ['books' => $books]);}}
        }
    }

    public function restore($ArchiveID){

        
        $archive = Archive::find($ArchiveID); //get the book_id from archive 

        if ($archive) {
            $book = Books::find($archive->Book_ID); //update book Is_Archive to 
        
            if ($book) {
                $book->Is_Archived = false;
                $book->save();
            }
        }

        Archive::destroy($ArchiveID);
        BooksController::showAlert("Removed from archived", "Book restored successfully!", "succes");
        return redirect()->back();

    }


}
