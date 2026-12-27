<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function dashboard()
    {
        $cid = auth()->user()->company_id;
        $day = DB::table('v_salesman_daily')->where('company_id', $cid)
            ->where('txn_date', now('Asia/Kolkata')->toDateString());

        return view('dashboard', [
            'cards' => [
                'Today sales' => (clone $day)->sum('total_sales'),
                'Today commission' => (clone $day)->sum('commission'),
                'Today advance' => (clone $day)->sum('advance'),
                'Stock (pieces)' => DB::table('v_stock')->where('company_id', $cid)->sum('balance_stock'),
            ],
        ]);
    }

    public function show(Request $request, string $type)
    {
        $today = now('Asia/Kolkata')->toDateString();
        $from = $request->date('from')?->toDateString() ?? $today;
        $to = $request->date('to')?->toDateString() ?? $today;

        [$title, $view, $cols] = match ($type) {
            'stock' => ['Stock', 'v_stock', ['product_name' => 'Product', 'purchased' => 'Purchased', 'sold' => 'Sold', 'balance_stock' => 'Balance']],
            'daily' => ['Daily salesman report', 'v_salesman_daily', ['txn_date' => 'Date', 'name' => 'Salesman', 'total_qty' => 'Qty', 'total_sales' => 'Sales', 'commission' => 'Commission', 'advance' => 'Advance', 'settlement' => 'Settlement']],
            'balance' => ['Salesman balance (all time)', 'v_salesman_balance', ['name' => 'Salesman', 'total_commission' => 'Commission', 'total_advance' => 'Advance', 'total_settled' => 'Settled', 'balance' => 'Balance']],
        };

        $q = DB::table($view)->where('company_id', auth()->user()->company_id);

        if ($type === 'daily') {
            $q->whereBetween('txn_date', [$from, $to])->orderBy('txn_date');
        }

        $rows = $q->orderBy($type === 'stock' ? 'product_name' : 'name')->get();

        if ($request->boolean('csv')) {
            return response()->streamDownload(function () use ($rows, $cols) {
                $out = fopen('php://output', 'w');
                fputcsv($out, array_values($cols), ',', '"', '');

                foreach ($rows as $row) {
                    fputcsv($out, array_map(function ($key) use ($row) {
                        $v = (string) $row->$key;
                        // stop Excel running text as a formula
                        return ! is_numeric($v) && preg_match('/^[=+\-@]/', $v) ? "'".$v : $v;
                    }, array_keys($cols)), ',', '"', '');
                }
            }, "$type-report.csv");
        }

        return view('reports.show', compact('type', 'title', 'cols', 'rows', 'from', 'to'));
    }
}
