<?php

namespace App\Http\Controllers\Transactions;
use App\Models\Books;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class TransactionsController
{

    public function showAlert($alertTitle, $alertText, $alertIcon){
        Session::flash('alertShow', true);
        Session::flash('alertTitle', $alertTitle);
        Session::flash('alertText', $alertText);
        Session::flash('alertIcon', $alertIcon);
    }

    public function getSearchValues(Request $request){

        try {
            return $request->validate([
                'search_transaction' => '',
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

    public function getTransactions(Request $request) {

        //getSearchValues(Request $request) FUNCTION
        $data = $this->getSearchValues($request);

        if(!empty($data)){

            $query = Transaction::query()
            ->leftJoin('Books', 'Transaction.Book_ID', '=', 'Books.Book_ID') // Perform a left join with the Books table
            ->select('Transaction.*', 'Books.Book_Title') // Select all columns from Transaction table and Book_Title from Books table
            ->where($data['search_filter'], 'like', '%' . $data['search_transaction'] . '%')
            ->whereNull('Approved') // Filter where 'approved' is null
            ->orderBy($data['order_by_column'], $data['order'])
            ->limit($data['result_limit'])
            ->offset($data['result_set']);
        

            $transaction = $query->get();
            return view('admin-portal.admin-transaction', ['transactions' => $transaction]);

        }
        else{

            $transaction = Transaction::take(25)
            ->leftJoin('Books', 'Transaction.Book_ID', '=', 'Books.Book_ID')
            ->select('Transaction.*', 'Books.Book_Title')
            ->whereNull('Approved')
            ->get();
            if(empty($transaction)){abort(500, 'Database fetch failed');}

            if(Auth::user()->Is_Admin == 1){return view('admin-portal.admin-transaction', ['transactions' => $transaction]);}
            else{{return view('user-portal.user-transaction', ['transactions' => $transaction]);}}
        }
        

    }

    public function approve($transactionID)
    {
        // Logic to approve the transaction with ID $transactionID
        echo "Basta ka!" . $transactionID;
        $transaction = Transaction::where('Transaction_ID', $transactionID)->first();
        if ($transaction) {
            $transaction->update(['Approved' => "true"]);
            $this->showAlert("Query Successful", "Transaction approved!", "success");
            return redirect()->back();
        }else{
            echo "no!";
        }
    }

    public function reject($transactionID)
    {
        // Logic to reject the transaction with ID $transactionID
                // Logic to approve the transaction with ID $transactionID
        echo "Basta ka!" . $transactionID;
        $transaction = Transaction::where('Transaction_ID', $transactionID)->first();
        if ($transaction) {
            $transaction->update(['Approved' => "false"]);
            $this->showAlert("Query Successful", "Transaction rejected!", "success");
            return redirect()->back();
        }else{
            echo "no!";
        }
    }


    public function getValues(Request $request)
    {
        try{
            return $request->validate([
                'transaction_id' => 'required',
                'user_id' => 'required',
                'book_id' => 'required',
                'borrow_date' => 'required',
                'return_date' => 'required',
                'approved' => 'nullable|in:true,false',
                'returned' => 'nullable|in:true,false',
            ]);
        }catch (\Illuminate\Validation\ValidationException $e) {
            return false;
        }
    }


    public function transactionUpdate(Request $request){
        $data = $this->getValues($request);
        
        if(!empty($data)){

            $transaction = Transaction::find($data['transaction_id']);
            
            if ($transaction) {
                $transaction->User_ID = $data['user_id'];
                $transaction->Book_ID = $data['book_id'];
                $transaction->Borrow_Date = $data['borrow_date'];
                $transaction->Return_Date = $data['return_date'];
                $transaction->Approved = $data['approved'];
                $transaction->Returned = $data['returned'];
                $transaction->updated_at = now();
                $transaction->save();

                $this->showAlert("Update Successful", "Transaction updated!", "success");
                return redirect()->back();
            }

        }else{
            $this->showAlert("Insufficient", "Fill up required values, and correct values", "warning");
            return redirect()->back();
        }

    }













    public function getTransactionsUser()
    {
        
        $transactions1 = Transaction::take(25)
        ->leftJoin('Books', 'Transaction.Book_ID', '=', 'Books.Book_ID')
        ->select('Transaction.*', 'Books.Book_Title')
        ->where('Approved', null)
        ->get();

    
        $transactions2 = Transaction::take(25)
        ->leftJoin('Books', 'Transaction.Book_ID', '=', 'Books.Book_ID')
        ->select('Transaction.*', 'Books.Book_Title')
        ->where('Approved', true)
        ->where(function ($query) {
            $query->whereNull('Returned')
                  ->orWhere('Returned', false);
        })
        ->get();

        $transactions3 = Transaction::take(25)
        ->leftJoin('Books', 'Transaction.Book_ID', '=', 'Books.Book_ID')
        ->select('Transaction.*', 'Books.Book_Title')
        ->get();

    
        return view('user-portal.user-transaction', [
            'transactions1' => $transactions1,
            'transactions2' => $transactions2,
            'transactions3' => $transactions3,
        ]);
    }





    
}


