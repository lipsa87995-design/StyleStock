<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\Sale;
use App\Models\Supplier;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function sales(Request $request)
    {
        $fromDate = $request->input('from_date', now()->startOfMonth()->toDateString());
        $toDate = $request->input('to_date', now()->toDateString());

        $query = Sale::with(['customer', 'items.variant.product'])
            ->whereDate('sale_date', '>=', $fromDate)
            ->whereDate('sale_date', '<=', $toDate);

        if ($request->filled('sale_type')) {
            $query->where('sale_type', $request->sale_type);
        }

        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }

        $sales = $query->latest()->get();

        $totalSalesCount = $sales->count();
        $totalGross = $sales->sum('total_amount');
        $totalDiscount = $sales->sum('discount');
        $totalNet = $sales->sum('final_amount');

        return view('admin.reports.sales', compact(
            'sales',
            'fromDate',
            'toDate',
            'totalSalesCount',
            'totalGross',
            'totalDiscount',
            'totalNet'
        ));
    }

    public function inventory()
    {
        $products = Product::with(['category', 'variants'])->where('status', 1)->get();

        $totalStockUnits = 0;
        $totalCostValuation = 0;
        $totalRetailValuation = 0;

        foreach ($products as $p) {
            $stock = $p->total_stock;
            $totalStockUnits += $stock;
            $totalCostValuation += ($stock * $p->cost_price);
            $totalRetailValuation += ($stock * $p->selling_price);
        }

        $potentialProfit = $totalRetailValuation - $totalCostValuation;

        return view('admin.reports.inventory', compact(
            'products',
            'totalStockUnits',
            'totalCostValuation',
            'totalRetailValuation',
            'potentialProfit'
        ));
    }

    public function purchases(Request $request)
    {
        $fromDate = $request->input('from_date', now()->subMonths(3)->startOfMonth()->toDateString());
        $toDate = $request->input('to_date', now()->toDateString());

        $query = Purchase::with(['supplier', 'items.variant.product'])
            ->whereDate('purchase_date', '>=', $fromDate)
            ->whereDate('purchase_date', '<=', $toDate);

        if ($request->filled('supplier_id')) {
            $query->where('supplier_id', $request->supplier_id);
        }

        $purchases = $query->latest()->get();
        $totalPurchasesAmount = $purchases->sum('total_amount');
        $suppliers = Supplier::where('status', 1)->get();

        return view('admin.reports.purchases', compact(
            'purchases',
            'suppliers',
            'fromDate',
            'toDate',
            'totalPurchasesAmount'
        ));
    }
}
