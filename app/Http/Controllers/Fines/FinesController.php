<?php

namespace App\Http\Controllers\Fines;




use App\Models\Fines;
use App\Models\Transaction;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class FinesController
{
    public function showAlert($alertTitle, $alertText, $alertIcon){
        Session::flash('alertShow', true);
        Session::flash('alertTitle', $alertTitle);
        Session::flash('alertText', $alertText);
        Session::flash('alertIcon', $alertIcon);
    }

    public function getSearchValues(Request $request){

        try{

            return $request->validate([
                'search_fines' => '',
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




    public function getFines(Request $request) {

        //getSearchValues(Request $request) FUNCTION
        $data = $this->getSearchValues($request);
        
        if(!empty($data)){

            
            $query = Fines::query()
            ->leftJoin('transaction', 'fines.Transaction_ID', '=', 'transaction.Transaction_ID')
            ->leftJoin('books', 'transaction.Book_ID', '=', 'books.Book_ID')
            ->select('fines.*', 'transaction.User_ID', 'transaction.Book_ID', 'books.Book_Title')
            ->where($data['search_filter'], 'like', '%' . $data['search_fines'] . '%')
            ->where("Paid" , "false")
            ->orderBy($data['order_by_column'], $data['order'])
            ->limit($data['result_limit'])
            ->offset($data['result_set']);
        

            $fines = $query->get();
            return view('admin-portal.admin-fines', ['fines' => $fines]);

        }
        else{

                    /*
                    SELECT fines.Fine_ID, fines.Transaction_ID, fines.Reason, fines.Amount, fines.Paid,
                        transaction.User_ID, transaction.Book_ID, books.Book_Title
                    FROM fines
                    JOIN transaction ON fines.Transaction_ID = transaction.Transaction_ID
                    JOIN books ON transaction.Book_ID = books.Book_ID;
                    */

            $fines = Fines::take(25)
                ->leftJoin('transaction', 'fines.Transaction_ID', '=', 'transaction.Transaction_ID')
                ->leftJoin('books', 'transaction.Book_ID', '=', 'books.Book_ID')
                ->select('fines.*', 'transaction.User_ID', 'transaction.Book_ID', 'books.Book_Title')
                ->where("Paid" , "false")
                ->get();
            
            if(empty($fines)){abort(500, 'Database fetch failed');}

            if(Auth::user()->Is_Admin == 1){return view('admin-portal.admin-fines', ['fines' => $fines]);}
            else{{return view('user-portal.user-fines', ['fines' => $fines]);}}
        }
    }


    public function paid($fineID) {

        $fine = Fines::find($fineID); // Assuming you have a Fine model

        if ($fine) {
            $transactionID = $fine->Transaction_ID;

            // Step 2: Use transaction_id to update Transaction
            $transaction = Transaction::find($transactionID); // Assuming you have a Transaction model

            if ($transaction) {
                // Update the transaction here
                // For example:
                $transaction->Returned = 'true';
                $transaction->save();
            } else {
                // Transaction not found
            }
        }

        $fines = Fines::find($fineID);
        if ($fines) {
            $fines->Paid = 'true';
            $fines->save();
            $this->showAlert("Successful!", "", "success");
            return redirect()->back();
        }
    }

    public function getUserFines(){
        $fines = Fines::take(25)
        ->leftJoin('transaction', 'fines.Transaction_ID', '=', 'transaction.Transaction_ID')
        ->leftJoin('books', 'transaction.Book_ID', '=', 'books.Book_ID')
        ->select('fines.*', 'transaction.User_ID', 'transaction.Book_ID', 'books.Book_Title')
        ->where('Paid', 'false')
        ->get();
        
        return view('user-portal.user-fines', ['fines' => $fines]);
    }


    public function finesUpdate(Request $request){
        $data = $this->getValues($request);
        if(!empty($data)){

            $fine = Fines::find($data['fine_id']);
            
            if ($fine) {
                $fine->Reason = $data['reason'];
                $fine->Amount = $data['amount'];
                $fine->Paid = $data['paid'];
                $fine->updated_at = now();
                $fine->save();

                $this->showAlert("Update Successful", "Fines updated!", "success");
                return redirect()->back();
            }

        }else{
            $this->showAlert("Insufficient", "Fill up required values, and correct values", "warning");
            return redirect()->back();
        }


    }


    public function getValues(Request $request)
    {
        try{

            return $request->validate([
                'fine_id' => 'required',
                'reason' => 'required',
                'amount' => 'required',
                'paid' => 'required|in:true,false'
            ]);

        }catch (\Illuminate\Validation\ValidationException $e) {
            return false;
        }
    }



}
