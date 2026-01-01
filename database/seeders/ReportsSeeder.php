<?php

namespace Database\Seeders;

use App\Models\Report;
use Illuminate\Database\Seeder;

class ReportsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $reports = [
            // Sales Reports
            [
                'name' => 'Daily Sales',
                'slug' => 'daily-sales',
                'description' => 'Daily sales summary with revenue and profit tracking',
                'type' => 'sales',
                'category' => 'daily_sales',
                'icon' => 'fa-calendar-day',
                'status' => 'active',
            ],
            [
                'name' => 'Weekly Sales',
                'slug' => 'weekly-sales',
                'description' => 'Weekly sales performance and trends',
                'type' => 'sales',
                'category' => 'weekly_sales',
                'icon' => 'fa-calendar-week',
                'status' => 'active',
            ],
            [
                'name' => 'Monthly Sales',
                'slug' => 'monthly-sales',
                'description' => 'Monthly sales overview and comparison',
                'type' => 'sales',
                'category' => 'monthly_sales',
                'icon' => 'fa-calendar',
                'status' => 'active',
            ],
            [
                'name' => 'Product Sales',
                'slug' => 'product-sales',
                'description' => 'Sales performance by product with revenue breakdown',
                'type' => 'sales',
                'category' => 'product_sales',
                'icon' => 'fa-box',
                'status' => 'active',
            ],
            [
                'name' => 'Category Sales',
                'slug' => 'category-sales',
                'description' => 'Sales analysis by product category',
                'type' => 'sales',
                'category' => 'category_sales',
                'icon' => 'fa-layer-group',
                'status' => 'active',
            ],
            [
                'name' => 'Payment Methods',
                'slug' => 'payment-method',
                'description' => 'Sales distribution across payment methods',
                'type' => 'sales',
                'category' => 'payment_method',
                'icon' => 'fa-credit-card',
                'status' => 'active',
            ],

            // Inventory Reports
            [
                'name' => 'Stock Levels',
                'slug' => 'stock-level',
                'description' => 'Current stock levels and inventory status',
                'type' => 'inventory',
                'category' => 'stock_levels',
                'icon' => 'fa-boxes',
                'status' => 'active',
            ],
            [
                'name' => 'Low Stock Alert',
                'slug' => 'low-stock-alert',
                'description' => 'Products below reorder level requiring attention',
                'type' => 'inventory',
                'category' => 'low_stock',
                'icon' => 'fa-exclamation-triangle',
                'status' => 'active',
            ],
            [
                'name' => 'Inventory Valuation',
                'slug' => 'inventory-valuation',
                'description' => 'Inventory cost and market value analysis',
                'type' => 'inventory',
                'category' => 'valuation',
                'icon' => 'fa-balance-scale',
                'status' => 'active',
            ],

            // Financial Reports
            [
                'name' => 'Profit & Loss',
                'slug' => 'profit-loss',
                'description' => 'Income statement showing profit and loss breakdown',
                'type' => 'financial',
                'category' => 'profit_loss',
                'icon' => 'fa-chart-line',
                'status' => 'active',
            ],
            [
                'name' => 'Expenses',
                'slug' => 'expense',
                'description' => 'Detailed expense tracking by category and account',
                'type' => 'financial',
                'category' => 'expenses',
                'icon' => 'fa-receipt',
                'status' => 'active',
            ],

            // Customer Reports
            [
                'name' => 'Customer Purchases',
                'slug' => 'customer-purchases',
                'description' => 'Customer purchase history and transaction details',
                'type' => 'customer',
                'category' => 'purchase_history',
                'icon' => 'fa-history',
                'status' => 'active',
            ],
            [
                'name' => 'Top Customers',
                'slug' => 'top-customers',
                'description' => 'Ranking of customers by purchase value',
                'type' => 'customer',
                'category' => 'top_customers',
                'icon' => 'fa-crown',
                'status' => 'active',
            ],

            // Supplier Reports
            [
                'name' => 'Supplier Performance',
                'slug' => 'supplier-performance',
                'description' => 'Supplier metrics and inventory contribution analysis',
                'type' => 'supplier',
                'category' => 'performance',
                'icon' => 'fa-handshake',
                'status' => 'active',
            ],

            // Operational Reports
            [
                'name' => 'Employee Sales',
                'slug' => 'employee-sales',
                'description' => 'Sales performance and metrics by employee/cashier',
                'type' => 'operational',
                'category' => 'employee_sales',
                'icon' => 'fa-user-tie',
                'status' => 'active',
            ],
            [
                'name' => 'Audit Log',
                'slug' => 'audit-log',
                'description' => 'System activity and transaction audit trail',
                'type' => 'operational',
                'category' => 'audit_log',
                'icon' => 'fa-clipboard-list',
                'status' => 'active',
            ],
        ];

        foreach ($reports as $report) {
            Report::create($report);
        }
    }
}
