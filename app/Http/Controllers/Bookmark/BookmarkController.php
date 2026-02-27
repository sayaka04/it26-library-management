<?php

namespace App\Http\Controllers\Bookmark;
use App\Models\Bookmark;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;


class BookmarkController
{

    public function getUserBookmarks()
    {
        
        $bookmarks = Bookmark::select('Bookmark_ID', 'bookmark.User_ID', 'bookmark.Book_ID', 'Book_Title', 'Author', 'Published_Date', 'DDC_Class', 'Class_Number', 'Available', 'Copies', 'Value')
        ->join('books', 'bookmark.Book_ID', '=', 'books.Book_ID')
        ->distinct()
        ->get();
        if(empty($bookmarks)){
            return "fuck";
        }
        return view('user-portal.user-bookmarks', ['bookmarks' => $bookmarks]);

    }

    public function remove($bookmarkID){
    
    $bookmark = Bookmark::find($bookmarkID);
    $bookmark->delete();
    return redirect()->back();
    
    }

}
