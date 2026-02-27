<?php

namespace App\Http\Controllers\Dashboard;

use Illuminate\Http\Request;
use App\Models\Fines;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;

class DashboardController
{
    public function getUserDashboard(){

        $borrows = Transaction::where('User_ID', Auth::id())
        ->where('Approved', true)
        ->where(function ($query) {
            $query->whereNull('Returned')
                  ->orWhere('Returned', false);
        })
        ->count();

        $pendings = Transaction::where('User_ID', Auth::id())
        ->where('Approved', null)
        ->count();

        $fines = Fines::leftJoin('transaction', 'fines.Transaction_ID', '=', 'transaction.Transaction_ID')
        ->leftJoin('books', 'transaction.Book_ID', '=', 'books.Book_ID')
        ->where('Transaction.User_ID', Auth::id())
        ->where('Paid', 'false')
            ->count();

        return view('user-portal.user-dashboard', [
            'borrows' => $borrows,
            'pendings' => $pendings,
            'fines' => $fines

        ]);
    }




    public function getAdminDashboard(){
        $pendings = Transaction::where('Approved', null)
        ->whereRaw('DATE(Borrow_Date) = CURDATE()')
        ->count();

        $returns = Transaction::where('Returned', null)
        ->where('Approved', true)
        ->whereRaw('DATE(Return_Date) = CURDATE()')
        ->count();

        $fines = Fines::where('Paid', 'false')
        //->whereRaw('DATE(Return_Date) = CURDATE()')
        ->count();


        $total = Transaction::whereRaw('DATE(Borrow_Date) = CURDATE()')
        ->count();

        return view('admin-portal.admin-dashboard', [
            'pendings' => $pendings,
            'returns' => $returns,
            'fines' => $fines,
            'total' => $total

        ]);
    }


}
