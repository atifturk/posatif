<?php

namespace App\Services;

use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Product;
use App\Models\Expense;
use App\Models\Customer;
use App\Models\Supplier;
use App\Models\Category;
use App\Models\User;
use App\Models\PaymentAccount;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReportService
{
    protected $dateFrom;
    protected $dateTo;
    protected $filters = [];

    public function setDateRange($from, $to)
    {
        $this->dateFrom = $from ? Carbon::parse($from)->startOfDay() : Carbon::now()->startOfMonth();
        $this->dateTo = $to ? Carbon::parse($to)->endOfDay() : Carbon::now();
        return $this;
    }

    public function setFilters(array $filters)
    {
        $this->filters = $filters;
        return $this;
    }

    // ========== SALES REPORTS ==========

    public function dailySalesReport()
    {
        $sales = Sale::whereBetween('created_at', [$this->dateFrom, $this->dateTo])
            ->with(['user', 'items.product'])
            ->get()
            ->groupBy(fn($sale) => $sale->created_at->format('Y-m-d'));

        $data = [];
        foreach ($sales as $date => $daySales) {
            $data[] = [
                'date' => $date,
                'total_sales' => count($daySales),
                'revenue' => $daySales->sum('total_amount'),
                'profit' => $daySales->sum('profit'),
                'items_sold' => $daySales->sum(fn($s) => $s->items->sum('quantity')),
            ];
        }

        return [
            'title' => 'Daily Sales Report',
            'period' => $this->dateFrom->format('M d, Y') . ' - ' . $this->dateTo->format('M d, Y'),
            'data' => $data,
            'summary' => [
                'total_transactions' => collect($data)->sum('total_sales'),
                'total_revenue' => collect($data)->sum('revenue'),
                'total_profit' => collect($data)->sum('profit'),
                'total_items' => collect($data)->sum('items_sold'),
                'avg_transaction' => collect($data)->avg('revenue'),
            ],
            'chart' => [
                'type' => 'line',
                'labels' => collect($data)->pluck('date'),
                'datasets' => [
                    [
                        'label' => 'Revenue',
                        'data' => collect($data)->pluck('revenue'),
                        'borderColor' => '#3b82f6',
                        'tension' => 0.4,
                    ],
                    [
                        'label' => 'Profit',
                        'data' => collect($data)->pluck('profit'),
                        'borderColor' => '#10b981',
                        'tension' => 0.4,
                    ],
                ],
            ],
        ];
    }

    public function weeklySalesReport()
    {
        $sales = Sale::whereBetween('created_at', [$this->dateFrom, $this->dateTo])
            ->get()
            ->groupBy(fn($sale) => $sale->created_at->startOfWeek()->format('Y-m-d'));

        $data = [];
        foreach ($sales as $week => $weekSales) {
            $data[] = [
                'week' => $week,
                'transactions' => count($weekSales),
                'revenue' => $weekSales->sum('total_amount'),
                'profit' => $weekSales->sum('profit'),
                'items_sold' => $weekSales->sum(fn($s) => $s->items->sum('quantity')),
            ];
        }

        return [
            'title' => 'Weekly Sales Report',
            'period' => $this->dateFrom->format('M d, Y') . ' - ' . $this->dateTo->format('M d, Y'),
            'data' => $data,
            'summary' => [
                'total_transactions' => collect($data)->sum('transactions'),
                'total_revenue' => collect($data)->sum('revenue'),
                'total_profit' => collect($data)->sum('profit'),
                'total_items' => collect($data)->sum('items_sold'),
                'avg_weekly_revenue' => collect($data)->avg('revenue'),
            ],
            'chart' => [
                'type' => 'bar',
                'labels' => collect($data)->pluck('week'),
                'datasets' => [
                    [
                        'label' => 'Revenue (₨)',
                        'data' => collect($data)->pluck('revenue'),
                        'backgroundColor' => '#3b82f6',
                    ],
                ],
            ],
        ];
    }

    public function monthlySalesReport()
    {
        $sales = Sale::whereBetween('created_at', [$this->dateFrom, $this->dateTo])
            ->get()
            ->groupBy(fn($sale) => $sale->created_at->format('Y-m'));

        $data = [];
        foreach ($sales as $month => $monthSales) {
            $data[] = [
                'month' => Carbon::parse($month)->format('M Y'),
                'transactions' => count($monthSales),
                'revenue' => $monthSales->sum('total_amount'),
                'profit' => $monthSales->sum('profit'),
                'items_sold' => $monthSales->sum(fn($s) => $s->items->sum('quantity')),
            ];
        }

        return [
            'title' => 'Monthly Sales Report',
            'period' => $this->dateFrom->format('M d, Y') . ' - ' . $this->dateTo->format('M d, Y'),
            'data' => $data,
            'summary' => [
                'total_transactions' => collect($data)->sum('transactions'),
                'total_revenue' => collect($data)->sum('revenue'),
                'total_profit' => collect($data)->sum('profit'),
                'total_items' => collect($data)->sum('items_sold'),
            ],
            'chart' => [
                'type' => 'bar',
                'labels' => collect($data)->pluck('month'),
                'datasets' => [
                    [
                        'label' => 'Revenue (₨)',
                        'data' => collect($data)->pluck('revenue'),
                        'backgroundColor' => '#3b82f6',
                    ],
                    [
                        'label' => 'Profit (₨)',
                        'data' => collect($data)->pluck('profit'),
                        'backgroundColor' => '#10b981',
                    ],
                ],
            ],
        ];
    }

    public function productSalesReport()
    {
        $items = SaleItem::whereBetween('created_at', [$this->dateFrom, $this->dateTo])
            ->with('product')
            ->get()
            ->groupBy('product_id');

        $data = [];
        foreach ($items as $productId => $productItems) {
            $product = $productItems->first()->product;
            $quantity = $productItems->sum('quantity');
            $revenue = $productItems->sum('total');

            $data[] = [
                'product_id' => $productId,
                'product_name' => $product->name,
                'category' => $product->category->name ?? 'Uncategorized',
                'quantity_sold' => $quantity,
                'revenue' => $revenue,
                'avg_price' => $productItems->avg('price'),
                'profit' => $revenue - ($quantity * $product->price),
            ];
        }

        usort($data, fn($a, $b) => $b['revenue'] <=> $a['revenue']);

        return [
            'title' => 'Product Sales Report',
            'period' => $this->dateFrom->format('M d, Y') . ' - ' . $this->dateTo->format('M d, Y'),
            'data' => array_slice($data, 0, 50),
            'summary' => [
                'total_products_sold' => collect($data)->count(),
                'total_quantity' => collect($data)->sum('quantity_sold'),
                'total_revenue' => collect($data)->sum('revenue'),
                'total_profit' => collect($data)->sum('profit'),
            ],
            'chart' => [
                'type' => 'bar',
                'labels' => collect($data)->slice(0, 10)->pluck('product_name'),
                'datasets' => [
                    [
                        'label' => 'Revenue (₨)',
                        'data' => collect($data)->slice(0, 10)->pluck('revenue'),
                        'backgroundColor' => '#3b82f6',
                    ],
                ],
            ],
        ];
    }

    public function categorySalesReport()
    {
        $items = SaleItem::whereBetween('created_at', [$this->dateFrom, $this->dateTo])
            ->with('product.category')
            ->get()
            ->groupBy(fn($item) => $item->product->category_id ?? 0);

        $data = [];
        foreach ($items as $categoryId => $categoryItems) {
            $category = $categoryItems->first()->product->category;
            
            $data[] = [
                'category_id' => $categoryId,
                'category_name' => $category->name ?? 'Uncategorized',
                'quantity_sold' => $categoryItems->sum('quantity'),
                'revenue' => $categoryItems->sum('total'),
                'transaction_count' => $categoryItems->groupBy('sale_id')->count(),
                'profit' => $categoryItems->sum(fn($item) => ($item->total - ($item->quantity * $item->product->price))),
            ];
        }

        usort($data, fn($a, $b) => $b['revenue'] <=> $a['revenue']);

        return [
            'title' => 'Category Sales Report',
            'period' => $this->dateFrom->format('M d, Y') . ' - ' . $this->dateTo->format('M d, Y'),
            'data' => $data,
            'summary' => [
                'total_categories' => count($data),
                'total_revenue' => collect($data)->sum('revenue'),
                'total_profit' => collect($data)->sum('profit'),
            ],
            'chart' => [
                'type' => 'doughnut',
                'labels' => collect($data)->pluck('category_name'),
                'datasets' => [
                    [
                        'label' => 'Revenue by Category',
                        'data' => collect($data)->pluck('revenue'),
                        'backgroundColor' => ['#3b82f6', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6', '#ec4899'],
                    ],
                ],
            ],
        ];
    }

    public function paymentMethodReport()
    {
        $sales = Sale::whereBetween('created_at', [$this->dateFrom, $this->dateTo])->get();

        $data = [];
        $paymentMethods = PaymentAccount::all();

        foreach ($paymentMethods as $method) {
            $methodSales = $sales->where('payment_account_id', $method->id)->count();
            if ($methodSales > 0) {
                $data[] = [
                    'method_name' => $method->name,
                    'type' => $method->type,
                    'transaction_count' => $methodSales,
                    'total_amount' => $sales->where('payment_account_id', $method->id)->sum('total_amount'),
                ];
            }
        }

        // Handle sales without specific payment account
        $unmappedCount = $sales->whereNull('payment_account_id')->count();
        if ($unmappedCount > 0) {
            $data[] = [
                'method_name' => 'Other',
                'type' => 'Other',
                'transaction_count' => $unmappedCount,
                'total_amount' => $sales->whereNull('payment_account_id')->sum('total_amount'),
            ];
        }

        return [
            'title' => 'Payment Method Report',
            'period' => $this->dateFrom->format('M d, Y') . ' - ' . $this->dateTo->format('M d, Y'),
            'data' => $data,
            'summary' => [
                'total_transactions' => $sales->count(),
                'total_revenue' => $sales->sum('total_amount'),
                'methods_used' => count($data),
            ],
            'chart' => [
                'type' => 'pie',
                'labels' => collect($data)->pluck('method_name'),
                'datasets' => [
                    [
                        'label' => 'Transactions',
                        'data' => collect($data)->pluck('transaction_count'),
                        'backgroundColor' => ['#3b82f6', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6'],
                    ],
                ],
            ],
        ];
    }

    // ========== INVENTORY REPORTS ==========

    public function stockLevelReport()
    {
        $products = Product::with('category', 'supplier')
            ->where('status', 'Active')
            ->get();

        $data = [];
        foreach ($products as $product) {
            $data[] = [
                'product_id' => $product->id,
                'product_name' => $product->name,
                'category' => $product->category->name ?? 'Uncategorized',
                'supplier' => $product->supplier->name ?? 'N/A',
                'current_stock' => $product->stock ?? 0,
                'cost_per_unit' => $product->price,
                'stock_value' => ($product->stock ?? 0) * $product->price,
                'reorder_level' => 5,
                'status' => ($product->stock ?? 0) <= 0 ? 'Out of Stock' : (($product->stock ?? 0) < 5 ? 'Low Stock' : 'In Stock'),
            ];
        }

        usort($data, fn($a, $b) => $a['current_stock'] <=> $b['current_stock']);

        return [
            'title' => 'Stock Level Report',
            'period' => 'Current',
            'data' => $data,
            'summary' => [
                'total_products' => count($data),
                'in_stock' => collect($data)->where('status', 'In Stock')->count(),
                'low_stock' => collect($data)->where('status', 'Low Stock')->count(),
                'out_of_stock' => collect($data)->where('status', 'Out of Stock')->count(),
                'total_inventory_value' => collect($data)->sum('stock_value'),
            ],
            'chart' => [
                'type' => 'doughnut',
                'labels' => ['In Stock', 'Low Stock', 'Out of Stock'],
                'datasets' => [
                    [
                        'label' => 'Products',
                        'data' => [
                            collect($data)->where('status', 'In Stock')->count(),
                            collect($data)->where('status', 'Low Stock')->count(),
                            collect($data)->where('status', 'Out of Stock')->count(),
                        ],
                        'backgroundColor' => ['#10b981', '#f59e0b', '#ef4444'],
                    ],
                ],
            ],
        ];
    }

    public function lowStockAlertReport()
    {
        $products = Product::with('category', 'supplier')
            ->where('status', 'Active')
            ->where('stock', '<', 5)
            ->get();

        $data = [];
        foreach ($products as $product) {
            $data[] = [
                'product_id' => $product->id,
                'product_name' => $product->name,
                'category' => $product->category->name ?? 'Uncategorized',
                'supplier' => $product->supplier->name ?? 'N/A',
                'current_stock' => $product->stock ?? 0,
                'reorder_level' => 5,
                'cost_per_unit' => $product->price,
                'suggested_order_qty' => max(10 - ($product->stock ?? 0), 10),
                'estimated_cost' => max(10 - ($product->stock ?? 0), 10) * $product->price,
            ];
        }

        usort($data, fn($a, $b) => $a['current_stock'] <=> $b['current_stock']);

        return [
            'title' => 'Low Stock Alert Report',
            'period' => 'Current',
            'data' => $data,
            'summary' => [
                'critical_items' => collect($data)->where('current_stock', '<=', 0)->count(),
                'low_items' => collect($data)->count(),
                'estimated_reorder_cost' => collect($data)->sum('estimated_cost'),
            ],
        ];
    }

    public function inventoryValuationReport()
    {
        $products = Product::with('category')
            ->where('status', 'Active')
            ->get();

        $data = [];
        $totalValue = 0;

        foreach ($products as $product) {
            $costValue = ($product->stock ?? 0) * $product->price;
            $marketValue = ($product->stock ?? 0) * $product->selling_price;
            $profit = $marketValue - $costValue;

            $data[] = [
                'product_id' => $product->id,
                'product_name' => $product->name,
                'category' => $product->category->name ?? 'Uncategorized',
                'quantity' => $product->stock ?? 0,
                'cost_per_unit' => $product->price,
                'cost_value' => $costValue,
                'market_value' => $marketValue,
                'potential_profit' => $profit,
            ];
            $totalValue += $costValue;
        }

        usort($data, fn($a, $b) => $b['cost_value'] <=> $a['cost_value']);

        return [
            'title' => 'Inventory Valuation Report',
            'period' => 'Current',
            'data' => array_slice($data, 0, 50),
            'summary' => [
                'total_items' => collect($data)->sum('quantity'),
                'total_cost_value' => collect($data)->sum('cost_value'),
                'total_market_value' => collect($data)->sum('market_value'),
                'potential_profit' => collect($data)->sum('potential_profit'),
            ],
            'chart' => [
                'type' => 'bar',
                'labels' => collect($data)->slice(0, 10)->pluck('product_name'),
                'datasets' => [
                    [
                        'label' => 'Cost Value (₨)',
                        'data' => collect($data)->slice(0, 10)->pluck('cost_value'),
                        'backgroundColor' => '#3b82f6',
                    ],
                    [
                        'label' => 'Market Value (₨)',
                        'data' => collect($data)->slice(0, 10)->pluck('market_value'),
                        'backgroundColor' => '#10b981',
                    ],
                ],
            ],
        ];
    }

    // ========== FINANCIAL REPORTS ==========

    public function profitLossReport()
    {
        $sales = Sale::whereBetween('created_at', [$this->dateFrom, $this->dateTo])->get();
        $expenses = Expense::whereBetween('expense_date', [$this->dateFrom, $this->dateTo])->get();

        $revenue = $sales->sum('total_amount');
        $totalProfit = $sales->sum('profit');
        $totalExpenses = $expenses->sum('amount');
        $netProfit = $totalProfit - $totalExpenses;

        $expensesByCategory = $expenses->groupBy('category_id')->map(function ($items) {
            $category = $items->first()->category;
            return [
                'category' => $category->name ?? 'Uncategorized',
                'amount' => $items->sum('amount'),
            ];
        })->values()->toArray();

        return [
            'title' => 'Profit & Loss Report',
            'period' => $this->dateFrom->format('M d, Y') . ' - ' . $this->dateTo->format('M d, Y'),
            'data' => [
                'revenue' => $revenue,
                'cost_of_goods' => $revenue - $totalProfit,
                'gross_profit' => $totalProfit,
                'expenses' => $totalExpenses,
                'expenses_by_category' => $expensesByCategory,
                'net_profit' => $netProfit,
                'profit_margin' => $revenue > 0 ? (($netProfit / $revenue) * 100) : 0,
            ],
            'summary' => [
                'total_transactions' => $sales->count(),
                'total_revenue' => $revenue,
                'total_expenses' => $totalExpenses,
                'net_profit' => $netProfit,
                'profit_margin_percent' => round(($netProfit / $revenue * 100), 2),
            ],
            'chart' => [
                'type' => 'bar',
                'labels' => ['Revenue', 'COGS', 'Gross Profit', 'Expenses', 'Net Profit'],
                'datasets' => [
                    [
                        'label' => 'Amount (₨)',
                        'data' => [$revenue, $revenue - $totalProfit, $totalProfit, $totalExpenses, $netProfit],
                        'backgroundColor' => ['#3b82f6', '#ef4444', '#10b981', '#f59e0b', '#8b5cf6'],
                    ],
                ],
            ],
        ];
    }

    public function expenseReport()
    {
        $expenses = Expense::whereBetween('expense_date', [$this->dateFrom, $this->dateTo])
            ->with(['category', 'account', 'recorder'])
            ->get();

        $expensesByCategory = $expenses->groupBy('category_id')->map(function ($items) {
            $category = $items->first()->category;
            return [
                'category' => $category->name ?? 'Uncategorized',
                'amount' => $items->sum('amount'),
                'count' => $items->count(),
            ];
        })->values()->sortByDesc('amount')->values()->toArray();

        $expensesByAccount = $expenses->groupBy('account_id')->map(function ($items) {
            $account = $items->first()->account;
            return [
                'account' => $account->name ?? 'Uncategorized',
                'amount' => $items->sum('amount'),
                'count' => $items->count(),
            ];
        })->values()->sortByDesc('amount')->values()->toArray();

        return [
            'title' => 'Expense Report',
            'period' => $this->dateFrom->format('M d, Y') . ' - ' . $this->dateTo->format('M d, Y'),
            'data' => $expenses->map(fn($e) => [
                'date' => $e->expense_date->format('M d, Y'),
                'reference' => $e->reference_no,
                'category' => $e->category->name ?? 'Uncategorized',
                'account' => $e->account->name ?? 'N/A',
                'amount' => $e->amount,
                'description' => $e->description,
                'recorded_by' => $e->recorder->name ?? 'Unknown',
            ])->toArray(),
            'summary' => [
                'total_expenses' => $expenses->sum('amount'),
                'transaction_count' => $expenses->count(),
                'by_category' => $expensesByCategory,
                'by_account' => $expensesByAccount,
            ],
            'chart' => [
                'type' => 'pie',
                'labels' => collect($expensesByCategory)->pluck('category'),
                'datasets' => [
                    [
                        'label' => 'Expenses (₨)',
                        'data' => collect($expensesByCategory)->pluck('amount'),
                        'backgroundColor' => ['#3b82f6', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6', '#ec4899'],
                    ],
                ],
            ],
        ];
    }

    // ========== CUSTOMER REPORTS ==========

    public function customerPurchaseHistoryReport()
    {
        $customers = Customer::with('sales')->get();

        $data = [];
        foreach ($customers as $customer) {
            $sales = $customer->sales()->whereBetween('created_at', [$this->dateFrom, $this->dateTo])->get();
            
            if ($sales->count() > 0) {
                $data[] = [
                    'customer_id' => $customer->id,
                    'name' => $customer->name,
                    'phone' => $customer->phone,
                    'email' => $customer->email,
                    'purchases' => $sales->count(),
                    'total_spent' => $sales->sum('total_amount'),
                    'last_purchase' => $sales->sortByDesc('created_at')->first()->created_at->format('M d, Y'),
                    'balance' => $customer->balance,
                ];
            }
        }

        usort($data, fn($a, $b) => $b['total_spent'] <=> $a['total_spent']);

        return [
            'title' => 'Customer Purchase History',
            'period' => $this->dateFrom->format('M d, Y') . ' - ' . $this->dateTo->format('M d, Y'),
            'data' => $data,
            'summary' => [
                'total_customers' => count($data),
                'total_revenue' => collect($data)->sum('total_spent'),
                'total_balance' => collect($data)->sum('balance'),
                'avg_purchase' => count($data) > 0 ? collect($data)->sum('total_spent') / count($data) : 0,
            ],
        ];
    }

    public function topCustomersReport()
    {
        $customers = Customer::with('sales')->get();

        $data = [];
        foreach ($customers as $customer) {
            $sales = $customer->sales()->whereBetween('created_at', [$this->dateFrom, $this->dateTo])->get();
            
            if ($sales->count() > 0) {
                $data[] = [
                    'customer_id' => $customer->id,
                    'name' => $customer->name,
                    'purchase_count' => $sales->count(),
                    'total_spent' => $sales->sum('total_amount'),
                    'avg_transaction' => $sales->sum('total_amount') / $sales->count(),
                ];
            }
        }

        usort($data, fn($a, $b) => $b['total_spent'] <=> $a['total_spent']);

        return [
            'title' => 'Top Customers Report',
            'period' => $this->dateFrom->format('M d, Y') . ' - ' . $this->dateTo->format('M d, Y'),
            'data' => array_slice($data, 0, 20),
            'summary' => [
                'top_customer_total' => $data[0]['total_spent'] ?? 0,
                'top_customer' => $data[0]['name'] ?? 'N/A',
                'avg_top_customer_spend' => collect(array_slice($data, 0, 10))->avg('total_spent'),
            ],
            'chart' => [
                'type' => 'bar',
                'labels' => collect($data)->slice(0, 10)->pluck('name'),
                'datasets' => [
                    [
                        'label' => 'Total Spent (₨)',
                        'data' => collect($data)->slice(0, 10)->pluck('total_spent'),
                        'backgroundColor' => '#3b82f6',
                    ],
                ],
            ],
        ];
    }

    // ========== SUPPLIER REPORTS ==========

    public function supplierPerformanceReport()
    {
        $suppliers = Supplier::with('products')->get();

        $data = [];
        foreach ($suppliers as $supplier) {
            $products = $supplier->products;
            $totalStock = $products->sum('stock');
            $totalValue = $products->sum(fn($p) => $p->stock * $p->price);
            $activeProducts = $products->where('status', 'Active')->count();

            $data[] = [
                'supplier_id' => $supplier->id,
                'supplier_name' => $supplier->name,
                'contact' => $supplier->contact_person,
                'phone' => $supplier->phone,
                'email' => $supplier->email,
                'products_count' => $products->count(),
                'active_products' => $activeProducts,
                'total_stock' => $totalStock,
                'inventory_value' => $totalValue,
            ];
        }

        usort($data, fn($a, $b) => $b['inventory_value'] <=> $a['inventory_value']);

        return [
            'title' => 'Supplier Performance Report',
            'period' => 'Current',
            'data' => $data,
            'summary' => [
                'total_suppliers' => count($data),
                'total_products' => collect($data)->sum('products_count'),
                'total_inventory_value' => collect($data)->sum('inventory_value'),
            ],
        ];
    }

    // ========== OPERATIONAL REPORTS ==========

    public function employeeSalesReport()
    {
        $users = User::all();

        $data = [];
        foreach ($users as $user) {
            $sales = $user->sales()->whereBetween('created_at', [$this->dateFrom, $this->dateTo])->get();
            
            if ($sales->count() > 0) {
                $data[] = [
                    'user_id' => $user->id,
                    'employee_name' => $user->name,
                    'email' => $user->email,
                    'transactions' => $sales->count(),
                    'total_sales' => $sales->sum('total_amount'),
                    'total_profit' => $sales->sum('profit'),
                    'avg_transaction' => $sales->sum('total_amount') / $sales->count(),
                ];
            }
        }

        usort($data, fn($a, $b) => $b['total_sales'] <=> $a['total_sales']);

        return [
            'title' => 'Employee Sales Report',
            'period' => $this->dateFrom->format('M d, Y') . ' - ' . $this->dateTo->format('M d, Y'),
            'data' => $data,
            'summary' => [
                'total_employees' => collect($data)->count(),
                'total_sales' => collect($data)->sum('total_sales'),
                'total_profit' => collect($data)->sum('total_profit'),
                'best_performer' => $data[0]['employee_name'] ?? 'N/A',
                'best_performer_sales' => $data[0]['total_sales'] ?? 0,
            ],
            'chart' => [
                'type' => 'bar',
                'labels' => collect($data)->pluck('employee_name'),
                'datasets' => [
                    [
                        'label' => 'Sales (₨)',
                        'data' => collect($data)->pluck('total_sales'),
                        'backgroundColor' => '#3b82f6',
                    ],
                ],
            ],
        ];
    }

    public function auditLogReport()
    {
        $sales = Sale::whereBetween('created_at', [$this->dateFrom, $this->dateTo])
            ->with('user')
            ->get();

        $expenses = Expense::whereBetween('created_at', [$this->dateFrom, $this->dateTo])
            ->with('recorder')
            ->get();

        $data = [];

        foreach ($sales as $sale) {
            $data[] = [
                'timestamp' => $sale->created_at->format('M d, Y H:i:s'),
                'action' => 'Sale Created',
                'user' => $sale->user->name,
                'details' => "Sale #{$sale->id} - Total: ₨{$sale->total_amount}",
                'amount' => $sale->total_amount,
            ];
        }

        foreach ($expenses as $expense) {
            $data[] = [
                'timestamp' => $expense->created_at->format('M d, Y H:i:s'),
                'action' => 'Expense Recorded',
                'user' => $expense->recorder->name ?? 'Unknown',
                'details' => $expense->reference_no . ' - ' . $expense->description,
                'amount' => -$expense->amount,
            ];
        }

        usort($data, fn($a, $b) => strtotime($b['timestamp']) <=> strtotime($a['timestamp']));

        return [
            'title' => 'Audit Log Report',
            'period' => $this->dateFrom->format('M d, Y') . ' - ' . $this->dateTo->format('M d, Y'),
            'data' => $data,
            'summary' => [
                'total_transactions' => count($data),
                'sales_count' => $sales->count(),
                'expense_count' => $expenses->count(),
            ],
        ];
    }

    // Generic report getter
    public function generateReport($reportSlug)
    {
        $method = match($reportSlug) {
            'daily-sales' => 'dailySalesReport',
            'weekly-sales' => 'weeklySalesReport',
            'monthly-sales' => 'monthlySalesReport',
            'product-sales' => 'productSalesReport',
            'category-sales' => 'categorySalesReport',
            'payment-method' => 'paymentMethodReport',
            'stock-level' => 'stockLevelReport',
            'low-stock-alert' => 'lowStockAlertReport',
            'inventory-valuation' => 'inventoryValuationReport',
            'profit-loss' => 'profitLossReport',
            'expense' => 'expenseReport',
            'customer-purchases' => 'customerPurchaseHistoryReport',
            'top-customers' => 'topCustomersReport',
            'supplier-performance' => 'supplierPerformanceReport',
            'employee-sales' => 'employeeSalesReport',
            'audit-log' => 'auditLogReport',
            default => null,
        };

        if ($method && method_exists($this, $method)) {
            return $this->{$method}();
        }

        return null;
    }
}
