<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Transaction;
use Illuminate\Support\Facades\Response;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaction::with(['product', 'user'])->latest();

        if ($request->has('start_date') && $request->has('end_date')) {
            $query->whereBetween('transaction_date', [$request->start_date, $request->end_date]);
        }

        $transactions = $query->paginate(20);

        return view('reports.index', compact('transactions'));
    }

    public function export(Request $request)
    {
        $query = Transaction::with(['product', 'user'])->latest();

        if ($request->has('start_date') && $request->has('end_date')) {
            $query->whereBetween('transaction_date', [$request->start_date, $request->end_date]);
        }

        $transactions = $query->get();

        $filename = "laporan_inventory_" . date('Ymd_His') . ".csv";

        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $callback = function() use($transactions) {
            $file = fopen('php://output', 'w');
            
            // Add UTF-8 BOM for proper Excel encoding reading
            fputs($file, "\xEF\xBB\xBF");
            
            // Headers
            fputcsv($file, ['ID Transaksi', 'Tanggal', 'Jenis Transaksi', 'Kode Barang', 'Nama Barang', 'Jumlah', 'Admin/Staff', 'Keterangan'], ';');

            foreach ($transactions as $transaction) {
                fputcsv($file, [
                    $transaction->id,
                    $transaction->transaction_date,
                    $transaction->type === 'in' ? 'Barang Masuk' : 'Barang Keluar',
                    $transaction->product->sku ?? '-',
                    $transaction->product->name ?? '-',
                    $transaction->quantity,
                    $transaction->user->name ?? '-',
                    $transaction->notes ?? '-'
                ], ';');
            }

            fclose($file);
        };

        return Response::stream($callback, 200, $headers);
    }
}
