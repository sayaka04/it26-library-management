<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Books;
use App\Models\Fines;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;

use Dompdf\Dompdf;
use Dompdf\Options;

class PdfController
{

    private $css = '
        <style>

        /* Default Bootstrap-like table styles */
        .table {
            width: 100%;
            max-width: 100%;
            margin-bottom: 1rem;
            background-color: transparent;
            border-collapse: collapse;
        }
        
        .table th,
        .table td {
            padding: 0.75rem;
            vertical-align: top;
            border: 1px solid #dee2e6; /* Thin gray border */
        }
        
        .table th {
            font-weight: bold;
            background-color: #f2f2f2; /* Light gray background */
            color: #333; /* Dark gray text */
        }
        
        /* Blue link color */
        .table a {
            color: #007bff;
            text-decoration: none; /* Remove underline */
        }
        
        /* Underline on hover */
        .table a:hover {
            text-decoration: underline;
        }
        
        </style>
    ';

    public function mostBorrowedBooks(Request $request){

        $currentYear = date('Y');
        $topBooks = "";

        if ($request->input('inlineRadioOptions') === 'option1') {
        $topBooks = Books::select('books.Book_ID', 'books.Book_Title', 'books.Author', DB::raw('COUNT(transaction.Book_ID) AS BorrowCount'))
            ->join('transaction', 'books.Book_ID', '=', 'transaction.Book_ID')
            ->whereNotNull('transaction.Returned')
            ->whereRaw('YEAR(transaction.Borrow_Date) = ?', [$currentYear])
            ->groupBy('books.Book_ID', 'books.Book_Title', 'books.Author')
            ->orderByDesc('BorrowCount')
            ->limit(5)
            ->get();
        }
        elseif ($request->input('inlineRadioOptions') === 'option2'){
            $fromDate = date('Y-m-d', strtotime($request->input('fromDate')));
            $toDate = date('Y-m-d', strtotime($request->input('toDate')));

            $topBooks = Books::select('books.Book_ID', 'books.Book_Title', 'books.Author', DB::raw('COUNT(transaction.Book_ID) AS BorrowCount'))
                ->join('transaction', 'books.Book_ID', '=', 'transaction.Book_ID')
                ->where('transaction.Returned', 'true') // Assuming true value in enum is mapped to 1
                ->whereBetween('transaction.Borrow_Date', [$fromDate, $toDate])
                ->groupBy('books.Book_ID', 'books.Book_Title', 'books.Author')
                ->orderByDesc('BorrowCount')
                ->limit(5)
                ->get();
        }


        $html = '<div style="page-break-inside: avoid;">';
        $html .= '<center><h3>Most Borrowed Books (top 5)</h3></center>';
        $html .= '<table class="table">';
        $html .= '<thead><tr><th>Book ID</th><th>Title</th><th>Author</th><th>Borrow Count</th></tr></thead>';
        $html .= '<tbody>';
    
        // Iterate over the top books and add a row for each book to the HTML string
        foreach ($topBooks as $book) {
            $html .= '<tr>';
            $html .= '<td>' . $book->Book_ID . '</td>';
            $html .= '<td>' . $book->Book_Title . '</td>';
            $html .= '<td>' . $book->Author . '</td>';
            $html .= '<td>' . $book->BorrowCount . '</td>'; // Access the count via BorrowCount
            $html .= '</tr>';
        }
    
        $html .= '</tbody>';
        $html .= '</table>';
        $html .= '</div>';
    
        return $html;
    }





    
    public function popularGenres(Request $request)
    {
        // Retrieve the top genres
        if ($request->input('inlineRadioOptions') === 'option1') {

            $currentYear = date('Y');

            $topGenres = Books::join('transaction', 'books.Book_ID', '=', 'transaction.Book_ID')
            ->select('books.DDC_Class', DB::raw('COUNT(*) AS BorrowCount'))
            ->whereNotNull('transaction.Returned')
            ->whereRaw('YEAR(transaction.Borrow_Date) = ?', [$currentYear])
            ->groupBy('books.DDC_Class')
            ->orderByDesc('BorrowCount')
            ->limit(5)
            ->get();
        }
        elseif ($request->input('inlineRadioOptions') === 'option2'){
            $fromDate = date('Y-m-d', strtotime($request->input('fromDate')));
            $toDate = date('Y-m-d', strtotime($request->input('toDate')));
            
            $topGenres = Books::join('transaction', 'books.Book_ID', '=', 'transaction.Book_ID')
            ->select('books.DDC_Class', DB::raw('COUNT(*) AS BorrowCount'))
            ->whereNotNull('transaction.Returned')
            ->whereBetween('transaction.Borrow_Date', [$fromDate, $toDate])
            ->groupBy('books.DDC_Class')
            ->orderByDesc('BorrowCount')
            ->limit(5)
            ->get();

        }
    
        // Generate HTML for the table
        $html = '<div style="page-break-inside: avoid;">';
        $html .= '<center><h3>Popular Genres (Top 5)</h3></center>';
        $html .= '<table class="table">';
        $html .= '<thead><tr><th>Genre</th><th>Borrow Count</th></tr></thead>';
        $html .= '<tbody>';
    
        // Iterate over the top genres and add a row for each genre to the HTML string
        foreach ($topGenres as $genre) {
            $html .= '<tr>';
            $html .= '<td>' . $genre->DDC_Class . '</td>';
            $html .= '<td>' . $genre->BorrowCount . '</td>'; // Access the count via BorrowCount
            $html .= '</tr>';
        }
    
        $html .= '</tbody>';
        $html .= '</table>';
        $html .= '</div>';
    
        return $html;
    }
    
    
    public function userActivity(Request $request)
    {
        // Retrieve user activity information
        if ($request->input('inlineRadioOptions') === 'option1') {

            $currentYear = date('Y');

        $userActivities = Transaction::join('books', 'transaction.book_id', '=', 'books.book_id')
            ->select('transaction.user_id', DB::raw('COUNT(*) AS TotalTransactions'),
                     DB::raw("GROUP_CONCAT(DISTINCT books.DDC_Class ORDER BY books.DDC_Class SEPARATOR ', ') AS PreferredGenres"))
            ->whereRaw('YEAR(transaction.Borrow_Date) = ?', [$currentYear])
            ->groupBy('transaction.user_id')
            ->get();
        }   
        elseif ($request->input('inlineRadioOptions') === 'option2'){
            $fromDate = date('Y-m-d', strtotime($request->input('fromDate')));
            $toDate = date('Y-m-d', strtotime($request->input('toDate')));

            $userActivities = Transaction::join('books', 'transaction.book_id', '=', 'books.book_id')
            ->select('transaction.user_id', DB::raw('COUNT(*) AS TotalTransactions'),
                DB::raw("GROUP_CONCAT(DISTINCT books.DDC_Class ORDER BY books.DDC_Class SEPARATOR ', ') AS PreferredGenres"))
            ->whereBetween('transaction.Borrow_Date', [$fromDate, $toDate])
            ->groupBy('transaction.user_id')
            ->get();
        }

        // Generate HTML for the table
        $html = '<div style="page-break-inside: avoid;">';
        $html .= '<center><h3>User Activity</h3></center>';
        $html .= '<table class="table">';
        $html .= '<thead><tr><th>User ID</th><th>Total Transactions</th><th>Preferred Genres</th></tr></thead>';
        $html .= '<tbody>';

        // Iterate over user activities and add a row for each user to the HTML string
        foreach ($userActivities as $activity) {
            $html .= '<tr>';
            $html .= '<td>' . $activity->user_id . '</td>'; // Use lower case for user_id
            $html .= '<td>' . $activity->TotalTransactions . '</td>';
            $html .= '<td>' . $activity->PreferredGenres . '</td>';
            $html .= '</tr>';
        }

        $html .= '</tbody>';
        $html .= '</table>';
        $html .= '</div>';

        return $html;
    }


    public function borrowingTrends(Request $request)
    {
        // Retrieve borrowing trends over time
        if ($request->input('inlineRadioOptions') === 'option1') {

            $currentYear = date('Y');

            $borrowingTrends = Transaction::select(DB::raw("DATE_FORMAT(Borrow_Date, '%Y-%m') AS BorrowMonth"),
                 DB::raw('COUNT(*) AS TotalTransactions'))
            ->whereNotNull('Returned')
            ->whereRaw('YEAR(transaction.Return_Date) = ?', [$currentYear])
            ->groupBy(DB::raw("DATE_FORMAT(Borrow_Date, '%Y-%m')"))
            ->orderBy('BorrowMonth')
            ->get();
        }elseif ($request->input('inlineRadioOptions') === 'option2'){
            $fromDate = date('Y-m-d', strtotime($request->input('fromDate')));
            $toDate = date('Y-m-d', strtotime($request->input('toDate')));
            $borrowingTrends = Transaction::select(DB::raw("DATE_FORMAT(Borrow_Date, '%Y-%m') AS BorrowMonth"),
                 DB::raw('COUNT(*) AS TotalTransactions'))
            ->whereNotNull('Returned')
            ->whereBetween('transaction.Borrow_Date', [$fromDate, $toDate])
            ->groupBy(DB::raw("DATE_FORMAT(Borrow_Date, '%Y-%m')"))
            ->orderBy('BorrowMonth')
            ->get();
        }
        // Generate HTML for the table
        $html = '<center><h3>Borrowing Trends Over Time</h3></center>';
        $html .= '<div style="page-break-inside: avoid;">';
        $html .= '<table class="table">';
        $html .= '<thead><tr><th>Borrow Month</th><th>Total Transactions</th></tr></thead>';
        $html .= '<tbody>';

        // Iterate over borrowing trends and add a row for each month to the HTML string
        foreach ($borrowingTrends as $trend) {
            $html .= '<tr>';
            $html .= '<td>' . $trend->BorrowMonth . '</td>';
            $html .= '<td>' . $trend->TotalTransactions . '</td>';
            $html .= '</tr>';
        }

        $html .= '</tbody>';
        $html .= '</table>';
        $html .= '</div>';

        return $html;
    }


    public function generatePDF(Request $request)
    {

        //iamgepath
        $imagePath = public_path('assets/images/Library_Logo.png');



        // Get HTML content
        $html = $this->css;
        $html .= '<h1>The Book Vault</h1>';

        // Center div with logo
        $html .= '<div style="text-align: center;">';
        $html .= '<img src="data:image/png;base64,'.base64_encode(file_get_contents($imagePath)).'" alt="Logo" style="width: 220px; height: 204px;">';
        $html .= '</div>';

        if ($request->input('inlineRadioOptions') === 'option1') {
            $html .= '<center><h2>Library Annual Report</h2></center>';
        } else {
            $fromDate = date('jS F Y', strtotime($request->input('fromDate')));
            $toDate = date('jS F Y', strtotime($request->input('toDate')));
            $html .= '<center><h2>Library Report</h2>'.
                    '<h3>From: '. $fromDate . '<br>'.
                    'To: ' . $toDate . '</h3><br></center>';
        }

        $html .= $this->mostBorrowedBooks($request);
        $html .= $this->popularGenres($request);
        $html .= $this->userActivity($request);
        $html .= $this->borrowingTrends($request);

        // Instantiate Dompdf with options
        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isPhpEnabled', true);
        $options->set('tempDir', '/tmp');
        $options->set('chroot', __DIR__);
        $dompdf = new Dompdf($options);

        // Load HTML content(
        $dompdf->loadHtml($html);

        // Set paper size and orientation
        $dompdf->setPaper('A4', 'portrait');

        // Render the HTML as PDF
        $dompdf->render();

        // Output the generated PDF (inline or download)
        return $dompdf->stream('GeneratedLibraryReport.pdf');
    }
}
