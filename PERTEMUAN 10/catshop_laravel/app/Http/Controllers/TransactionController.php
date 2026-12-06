<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Barryvdh\DomPDF\Facade\Pdf;

class TransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::all();
        return view('transaction.transaction', compact('transactions'));
    }

public function cetak()
{
    $transactions = Transaction::all();
    $pdf = Pdf::loadView('transaction.transaction-cetak', compact('transactions'));
    return $pdf->download('laporan-transaksi.pdf');
}
}