<?php

use App\Http\Controllers\Account\AccountController;
use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\signinOut\SignInOutController;
use App\Http\Controllers\signUp\SignUpController;
use App\Http\Controllers\Books\BooksController;
use App\Http\Controllers\Archive\ArchiveController;
use App\Http\Controllers\Transactions\TransactionsController;
use App\Http\Controllers\PendingReturns\PendingReturnsController;
use App\Http\Controllers\Fines\FinesController;
use App\Http\Controllers\Bookmark\BookmarkController;
use App\Http\Controllers\PdfController;

use Illuminate\Support\Facades\Route;
use App\Http\Middleware\Admin;
use App\Http\Middleware\User;
use App\Http\Middleware\Guest;



Route::middleware([Admin::class])->group(function () {
    //navigations

    Route::view('/admin/admin-library-report', 'admin-portal.admin-library-report')->name('admin-library-report');

    Route::view('/admin/admin-home', 'admin-portal.admin-home')->name('admin-home');
    //Route::view('/admin/admin-dashboard', 'admin-portal.admin-dashboard')->name('admin-dashboard');
    //Route::view('/admin/admin-books', 'admin-portal.admin-books')->name('admin-books');

    //Route::view('/admin/admin-fines', 'admin-portal.admin-fines')->name('admin-fines');
    //Route::view('/admin/admin-returns', 'admin-portal.admin-pending-returns')->name('admin-returns');
    //Route::view('/admin/admin-transaction', 'admin-portal.admin-transaction')->name('admin-transaction');



    //Account
    Route::view('/admin/admin-account', 'admin-portal.admin-account')->name('admin-account');
    Route::get('/ActionAccount1', [AccountController::class, 'updateAccountDetails']);
    Route::get('/ActionAccount2', [AccountController::class, 'updateAccountUsername']);
    Route::get('/ActionAccount3', [AccountController::class, 'updateAccountPassword']);
    //Dashboard
    Route::get('/admin/admin-dashboard', [DashboardController::class, 'getAdminDashboard'])->name('admin-dashboard');

    //Books
    Route::get('/admin/admin-signout', [SignInOutController::class, 'signOut']);
    Route::get('/admin/admin-books', [BooksController::class, 'getBooks'])->name('admin-books');
    Route::post('/ActionBooks', [BooksController::class, 'booksAddUpdate']);

    //Archive
    Route::get('/admin/admin-archive', [ArchiveController::class, 'getArchive'])->name('admin-archive');
    Route::get('/archive/restore/{ArchiveID}', [ArchiveController::class, 'restore'])->name('archive.restore');
    
    //Transactions
    Route::get('/admin/admin-transaction', [TransactionsController::class, 'getTransactions'])->name('admin-transaction');
    Route::get('/transactions/approve/{transactionID}', [TransactionsController::class, 'approve'])->name('transactions.approve');
    Route::get('/transactions/reject/{transactionID}', [TransactionsController::class, 'reject'])->name('transactions.reject');
    Route::post('/ActionTransaction', [TransactionsController::class, 'transactionUpdate']);

    //Pending Returns
    Route::get('/admin/admin-returns', [PendingReturnsController::class, 'getReturns'])->name('admin-pending-returns');
    Route::get('/returns/returned/{transactionID}', [PendingReturnsController::class, 'return'])->name('returns.return');
    Route::get('/returns/fined/{transactionID}', [PendingReturnsController::class, 'fined'])->name('returns.fined');
    Route::get('/returns/lost/{transactionID}', [PendingReturnsController::class, 'lost'])->name('returns.lost');
    Route::post('/ActionReturns', [PendingReturnsController::class, 'returnUpdate']);

    //Fines
    //Route::view('/admin/admin-fines', 'admin-portal.admin-fines')->name('admin-fines');
    Route::get('/admin/admin-fines', [FinesController::class, 'getFines'])->name('admin-fines');
    Route::get('/fines/paid/{fineID}', [FinesController::class, 'paid'])->name('fines.paid');
    Route::post('/ActionFines', [FinesController::class, 'finesUpdate']);

    //Reports
    Route::get('/ActionGenerate', [PdfController::class, 'generatePDF']);

});


Route::middleware([User::class])->group(function () {






    
    //navigations
    Route::view('/user/user-home', 'user-portal.user-home')->name('user-home');
    //Route::view('/user/user-dashboard', 'user-portal.user-dashboard')->name('user-dashboard');

    //Route::view('/user/user-fines', 'user-portal.user-fines')->name('user-fines');
   // Route::view('/user/user-returns', 'user-portal.user-pending-returns')->name('user-returns');
    //Route::view('/user/user-transaction', 'user-portal.user-transaction')->name('user-transaction');
    //Route::view('/user/user-bookmarks', 'user-portal.user-bookmarks')->name('user-bookmarks');



    //Account
    Route::view('/user/user-account', 'user-portal.user-account')->name('user-account');
    Route::get('/ActionAccount1', [AccountController::class, 'updateAccountDetails']);
    Route::get('/ActionAccount2', [AccountController::class, 'updateAccountUsername']);
    Route::get('/ActionAccount3', [AccountController::class, 'updateAccountPassword']);


    //Dashboard
    Route::get('/user/user-dashboard', [DashboardController::class, 'getUserDashboard'])->name('user-dashboard');


    //books
    Route::get('/user/user-books', [BooksController::class, 'getBooks'])->name('user-books');
    Route::get('/user/user-signout', [SignInOutController::class, 'signOut']);
    Route::post('/ActionBooksUser', [BooksController::class, 'userTransactBooks']);

    //transaction
    Route::get('/user/user-transaction', [TransactionsController::class, 'getTransactionsUser'])->name('user-transaction');
    
    //Pending Returns
    Route::get('/user/user-returns', [PendingReturnsController::class, 'getUserPendingReturn'])->name('user-pending-returns');

    //Fines
    Route::get('/user/user-fines', [FinesController::class, 'getUserFines'])->name('user-fines');
    //Route::get('/fines/paid/{fineID}', [FinesController::class, 'paid'])->name('fines.paid');

    //Bookmark
    Route::get('/user/user-bookmarks', [BookmarkController::class, 'getUserBookmarks'])->name('user-bookmark'); 
    Route::get('/bookmark/remove/{bookmarkID}', [BookmarkController::class, 'remove'])->name('bookmark.remove');
    


});


Route::middleware([Guest::class])->group(function () {

    //navigations
    Route::get('/', function () { return view('index'); });
    Route::view('/home', 'index')->name('index');
    Route::view('/sign-in', 'sign-in')->name('sign-in');
    Route::view('/sign-up', 'sign-up')->name('sign-up');
    Route::view('/about', 'about')->name('about');
    Route::view('/contact', 'contact')->name('contact');
    Route::view('/features', 'features')->name('features');
    
    //actions
    Route::post('/ActionSignIn', [SignInOutController::class, 'signInAuthenticate']);
    Route::post('/ActionSignUp', [SignUpController::class, 'signUp']);
});


//require __DIR__.'/auth.php';
