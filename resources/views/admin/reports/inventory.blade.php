@extends('layouts.admin')

@section('title', 'Inventory Valuation Report')
@section('page_title', 'Inventory Valuation & Profit Projection')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <p class="text-muted small mb-0">Total stock units on hand, asset cost value, projected retail turnover, and margin potential</p>
    </div>
    <button type="button" class="btn btn-dark btn-sm" onclick="window.print()">
        <i class="fa-solid fa-print me-1"></i> Print Valuation Sheet
    </button>
</div>

<!-- Summary Valuation Cards -->
<div class="row g-3 mb-4">
    <div class="col-md-3 col-sm-6">
        <div class="card p-3 border-start border-4 border-primary">
            <span class="small text-muted text-uppercase fw-bold">Stock In Warehouse</span>
            <h3 class="fw-bold my-1 text-dark">{{ number_format($totalStockUnits) }} Units</h3>
            <span class="small text-muted">Across all sizes and colors</span>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="card p-3 border-start border-4 border-info">
            <span class="small text-muted text-uppercase fw-bold">Total Cost Valuation</span>
            <h3 class="fw-bold my-1 text-dark">₹{{ number_format($totalCostValuation, 2) }}</h3>
            <span class="small text-muted">Wholesale asset purchase basis</span>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="card p-3 border-start border-4 border-success">
            <span class="small text-muted text-uppercase fw-bold">Total Retail Valuation</span>
            <h3 class="fw-bold my-1 text-success">₹{{ number_format($totalRetailValuation, 2) }}</h3>
            <span class="small text-muted">Selling price realization</span>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="card p-3 border-start border-4 border-warning">
            <span class="small text-muted text-uppercase fw-bold">Projected Gross Margin</span>
            <h3 class="fw-bold my-1 text-primary">₹{{ number_format($potentialProfit, 2) }}</h3>
            <span class="small text-muted">
                @if($totalRetailValuation > 0)
                    {{ round(($potentialProfit / $totalRetailValuation) * 100) }}% markup margin
                @else
                    0%
                @endif
            </span>
        </div>
    </div>
</div>

<!-- Products Inventory Valuation Breakdown -->
<div class="card shadow-sm">
    <div class="card-header bg-white">
        <span class="fw-bold">Item-Wise Inventory Valuation Breakdown</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light small text-uppercase">
                    <tr>
                        <th>Item Code</th>
                        <th>Product & Department</th>
                        <th class="text-center">Stock On Hand</th>
                        <th class="text-end">Cost / Unit</th>
                        <th class="text-end">Retail / Unit</th>
                        <th class="text-end">Total Cost Value</th>
                        <th class="text-end">Total Retail Value</th>
                        <th class="text-end">Profit Potential</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $p)
                        @php
                            $stock = $p->total_stock;
                            $costVal = $stock * $p->cost_price;
                            $retailVal = $stock * $p->selling_price;
                            $profit = $retailVal - $costVal;
                        @endphp
                        <tr>
                            <td><span class="badge bg-light text-dark border font-monospace">{{ $p->product_code }}</span></td>
                            <td>
                                <strong class="text-dark">{{ $p->product_name }}</strong>
                                <div class="small text-muted">{{ $p->category->category_name ?? '' }} | {{ $p->brand_name ?? '' }}</div>
                            </td>
                            <td class="text-center fw-bold">{{ $stock }} units</td>
                            <td class="text-end text-muted small">₹{{ number_format($p->cost_price, 2) }}</td>
                            <td class="text-end fw-semibold">₹{{ number_format($p->selling_price, 2) }}</td>
                            <td class="text-end text-muted">₹{{ number_format($costVal, 2) }}</td>
                            <td class="text-end fw-bold text-dark">₹{{ number_format($retailVal, 2) }}</td>
                            <td class="text-end fw-bold text-success">+₹{{ number_format($profit, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot class="table-light fw-bold">
                    <tr>
                        <td colspan="2" class="text-uppercase">Total Inventory Summary:</td>
                        <td class="text-center">{{ number_format($totalStockUnits) }} Units</td>
                        <td colspan="2"></td>
                        <td class="text-end text-dark">₹{{ number_format($totalCostValuation, 2) }}</td>
                        <td class="text-end text-dark">₹{{ number_format($totalRetailValuation, 2) }}</td>
                        <td class="text-end text-success">₹{{ number_format($potentialProfit, 2) }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
@endsection
