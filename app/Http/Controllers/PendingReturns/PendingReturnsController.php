<?php

namespace App\Http\Controllers\PendingReturns;
use App\Models\Transaction;
use App\Models\Fines;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
class PendingReturnsController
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

    public function getReturns(Request $request) {

        //getSearchValues(Request $request) FUNCTION
        $data = $this->getSearchValues($request);

        if(!empty($data)){

            $query = Transaction::query()
            ->leftJoin('Books', 'Transaction.Book_ID', '=', 'Books.Book_ID')
            ->select('Transaction.*', 'Books.Book_Title')
            ->where($data['search_filter'], 'like', '%' . $data['search_transaction'] . '%')
            ->where('Approved', 'true')
            ->whereNull('Returned')
            ->orderBy($data['order_by_column'], $data['order'])
            ->limit($data['result_limit'])
            ->offset($data['result_set']);

            $returns = $query->get();
            return view('admin-portal.admin-pending-returns', ['returns' => $returns]);

        }
        else{

            $returns = Transaction::take(25)
            ->leftJoin('Books', 'Transaction.Book_ID', '=', 'Books.Book_ID')
            ->select('Transaction.*', 'Books.Book_Title')
            ->where('Approved', 'true')
            ->whereNull('Returned')
            ->get();
            if(empty($returns)){abort(500, 'Database fetch failed');}

            if(Auth::user()->Is_Admin == 1){return view('admin-portal.admin-pending-returns', ['returns' => $returns]);}
            else{{return view('user-portal.user-pending-returns', ['returns' => $returns]);}}
        }
        

    }
    public function return($transactionID)
    {
        // Logic to approve the transaction with ID $transactionID
        echo "Basta ka!" . $transactionID;
        $transaction = Transaction::where('Transaction_ID', $transactionID)->first();
        if ($transaction) {
            $transaction->update(['Returned' => "true"]);
            $this->showAlert("Query Successful", "Transaction approved!", "success");
            return redirect()->back();
        }else{
            echo "no!";
        }
    }

    public function fined($transactionID)
    {


        $transaction = Transaction::find($transactionID); // Find the transaction by its ID
        if ($transaction) {
            $transaction->Returned = 'false';
            $transaction->save();
        }

        $transaction = Transaction::query()
        ->leftJoin('Books', 'Transaction.Book_ID', '=', 'Books.Book_ID')
        ->select('Transaction.*', 'Books.Book_Title', 'Books.Value')
        ->where('Transaction.Transaction_ID', $transactionID) // Filter by Transaction_ID
        ->first();



        $fine = new Fines();
        $fine->Transaction_ID = $transaction->Transaction_ID;
        $fine->Reason = "Overdue";
        $fine->Amount = $transaction->Value*0.05; // 5% of total value for overdue
        $fine->Paid = "false";
        $fine->created_at = now();
        $fine->updated_at = now();
        if ($fine->save()) {
            $this->showAlert("Query Successful", "Transaction approved!", "success");
            return redirect()->back();
        }else{
            $this->showAlert("Query Failed", "Error!", "success");
            return redirect()->back();
        }


    }

    public function lost($transactionID)
    {

        $transaction = Transaction::find($transactionID); // Find the transaction by its ID
        if ($transaction) {
            $transaction->Returned = 'false';
            $transaction->save();
        }

        $transaction = Transaction::query()
        ->leftJoin('Books', 'Transaction.Book_ID', '=', 'Books.Book_ID')
        ->select('Transaction.*', 'Books.Book_Title', 'Books.Value')
        ->where('Transaction.Transaction_ID', $transactionID) // Filter by Transaction_ID
        ->first();

        $fine = new Fines();
        $fine->Transaction_ID = $transaction->Transaction_ID;
        $fine->Reason = "Lost";
        $fine->Amount = $transaction->Value;
        $fine->Paid = "false";
        $fine->created_at = now();
        $fine->updated_at = now();
        if ($fine->save()) {
            $this->showAlert("Query Successful", "Transaction approved!", "success");
            return redirect()->back();
        }else{
            $this->showAlert("Query Failed", "Error!", "success");
            return redirect()->back();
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
                'returned' => 'nullable|in:true,false'
            ]);
        }catch (\Illuminate\Validation\ValidationException $e) {
            return false;
        }
    }


    public function returnUpdate(Request $request){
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

    public function getUserPendingReturn() {

        $returns = Transaction::leftJoin('Books', 'Transaction.Book_ID', '=', 'Books.Book_ID')
        ->select('Transaction.*', 'Books.Book_Title')
        ->whereNull('Returned')
        ->where('Approved', 1)
        ->get();

        if ($returns->isEmpty()) {
            //abort(500, 'Database fetch failed');
            return view('user-portal.user-pending-returns', ['returns' => $returns]);
        }else{
            return view('user-portal.user-pending-returns', ['returns' => $returns]);
        }
    }

    
}
