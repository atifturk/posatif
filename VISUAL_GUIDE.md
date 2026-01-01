# Reports System - Visual Guide

## 🎯 User Journey

```
┌─────────────────────────────────────────────────────────────┐
│                    POS DASHBOARD                            │
│                                                             │
│  Sidebar                           Main Content            │
│  ┌──────────────────┐              ┌──────────────────┐   │
│  │ POS              │              │ Dashboard        │   │
│  │ Dashboard        │              │                  │   │
│  │ Products         │              │ Quick Stats      │   │
│  │ Categories       │              │ • Sales Today    │   │
│  │ Sales            │              │ • Low Stock: 5   │   │
│  │ Suppliers        │              │ • Revenue: ₨50K  │   │
│  │ Payment Accounts │              │                  │   │
│  │ ★ REPORTS ★      │─────────────>│ [Explore Reports]│   │
│  │ Expenses         │              │                  │   │
│  │ Customers        │              └──────────────────┘   │
│  └──────────────────┘                                       │
└─────────────────────────────────────────────────────────────┘
                           ↓
        Click "Reports" in Sidebar (fa-chart-pie icon)
```

---

## 📊 Reports Index Page

```
┌────────────────────────────────────────────────────────────────┐
│ REPORTS                                                        │
│ Comprehensive analytics and business intelligence             │
│                                                                │
├────────────────────────────────────────────────────────────────┤
│                                                                │
│  📊 SALES REPORTS                                              │
│  Sales analytics and performance metrics                      │
│                                                                │
│  ┌──────────────┬──────────────┬──────────────┐               │
│  │ Daily Sales  │ Weekly Sales │ Monthly Sales│               │
│  │ [Icon]       │ [Icon]       │ [Icon]       │               │
│  │ Daily trans- │ Weekly perf- │ Monthly      │               │
│  │ action...    │ ormance...   │ trends...    │               │
│  │ [Active]     │ [Active]     │ [Active]     │               │
│  └──────────────┴──────────────┴──────────────┘               │
│                                                                │
│  ┌──────────────┬──────────────┬──────────────┐               │
│  │ Product Sales│Category Sales│ Payment Meth │               │
│  │ [Icon]       │ [Icon]       │ [Icon]       │               │
│  │ Sales perf   │ Revenue...   │ Sales...     │               │
│  │ [Active]     │ [Active]     │ [Active]     │               │
│  └──────────────┴──────────────┴──────────────┘               │
│                                                                │
├────────────────────────────────────────────────────────────────┤
│                                                                │
│  📦 INVENTORY REPORTS                                          │
│  Stock levels and inventory management                        │
│                                                                │
│  ┌──────────────┬──────────────┬──────────────┐               │
│  │ Stock Level  │ Low Stock    │ Inventory    │               │
│  │ [Icon]       │ Alert        │ Valuation    │               │
│  │ Current inv  │ [Icon]       │ [Icon]       │               │
│  │ [Active]     │ Products...  │ Cost vs...   │               │
│  │              │ [Active]     │ [Active]     │               │
│  └──────────────┴──────────────┴──────────────┘               │
│                                                                │
├────────────────────────────────────────────────────────────────┤
│                                                                │
│  💰 FINANCIAL REPORTS                                          │
│  Financial statements and analysis                            │
│                                                                │
│  ┌──────────────┬──────────────┐                              │
│  │ Profit & Loss│ Expenses     │                              │
│  │ [Icon]       │ [Icon]       │                              │
│  │ Income...    │ Detailed...  │                              │
│  │ [Active]     │ [Active]     │                              │
│  └──────────────┴──────────────┘                              │
│                                                                │
├────────────────────────────────────────────────────────────────┤
│                                                                │
│  👥 CUSTOMER REPORTS                                           │
│  Customer insights and purchase history                       │
│                                                                │
│  ┌──────────────┬──────────────┐                              │
│  │ Customer     │ Top Customers│                              │
│  │ Purchases    │ [Icon]       │                              │
│  │ [Icon]       │ Customer...  │                              │
│  │ Transaction..│ [Active]     │                              │
│  │ [Active]     │              │                              │
│  └──────────────┴──────────────┘                              │
│                                                                │
├────────────────────────────────────────────────────────────────┤
│  [Additional Report Categories...]                             │
│                                                                │
├────────────────────────────────────────────────────────────────┤
│                                                                │
│  QUICK STATS                                                   │
│  ┌──────────────┬──────────────┬──────────────┬──────────────┐ │
│  │ Total Reports│ Categories   │ Last Gen.    │ Export Types │ │
│  │ 17           │ 6            │ Today        │ CSV, PDF     │ │
│  └──────────────┴──────────────┴──────────────┴──────────────┘ │
│                                                                │
└────────────────────────────────────────────────────────────────┘
```

---

## 📈 Report Detail View

```
┌────────────────────────────────────────────────────────────────┐
│ ← Back to Reports                                              │
│                                                                │
│ Daily Sales Report                          [CSV] [PDF] [Filter│
│ Period: Jan 01, 2026 - Jan 31, 2026                           │
│                                                                │
├────────────────────────────────────────────────────────────────┤
│                          SUMMARY CARDS                         │
│  ┌──────────────┬──────────────┬──────────────┬──────────────┐ │
│  │ Total Trans  │ Total Revenue│ Total Profit │ Avg Sale     │ │
│  │ 155          │ ₨465,000     │ ₨93,000      │ ₨3,000       │ │
│  └──────────────┴──────────────┴──────────────┴──────────────┘ │
│                                                                │
├────────────────────────────────────────────────────────────────┤
│                       VISUAL ANALYSIS                          │
│                    (Interactive Chart)                         │
│                                                                │
│    ₨                                                            │
│    50K │     ╱╲                                                 │
│    40K │    ╱  ╲      ╱╲                                        │
│    30K │   ╱    ╲    ╱  ╲     ╱╲                               │
│    20K │  ╱      ╲  ╱    ╲   ╱  ╲    ╱╲                        │
│    10K │ ╱        ╲╱      ╲ ╱    ╲  ╱  ╲                       │
│      0 │─────────────────────────────────────→ Days            │
│         Jan  Feb  Mar  Apr  May  Jun                            │
│                                                                │
│    ● Revenue (blue line)                                       │
│    ● Profit (green line)                                       │
│                                                                │
├────────────────────────────────────────────────────────────────┤
│                       REPORT DETAILS                           │
│                                                                │
│  Date        │ Trans │ Revenue  │ Profit   │ Items Sold       │
│  ─────────────────────────────────────────────────────────────  │
│  Jan 01, 26  │  5    │ ₨15,000  │ ₨3,000   │ 45               │
│  Jan 02, 26  │  6    │ ₨18,000  │ ₨3,600   │ 52               │
│  Jan 03, 26  │  4    │ ₨12,000  │ ₨2,400   │ 38               │
│  Jan 04, 26  │  7    │ ₨21,000  │ ₨4,200   │ 65               │
│  [Scroll for more data...]                                      │
│                                                                │
│  Page 1 of 5                                                    │
│                                                                │
└────────────────────────────────────────────────────────────────┘
```

---

## 🔘 Filter Panel

```
┌────────────────────────────────────────────────────────────────┐
│ ← Back to Reports                                              │
│                                                                │
│ Daily Sales Report                          [CSV] [PDF] [Filter]
│ Period: Jan 01, 2026 - Jan 31, 2026                           │
│                                                                │
├────────────────────────────────────────────────────────────────┤
│                        REPORT FILTERS                          │
│                                                                │
│  From Date                    To Date          Action          │
│  ┌─────────────────┐  ┌─────────────────┐  ┌──────────────┐   │
│  │ 2026-01-01      │  │ 2026-01-31      │  │ Apply Filter │   │
│  └─────────────────┘  └─────────────────┘  └──────────────┘   │
│                                                                │
├────────────────────────────────────────────────────────────────┤
│                                                                │
│ [Report data updates automatically with new date range]       │
│                                                                │
└────────────────────────────────────────────────────────────────┘
```

---

## 💾 Export Dialog

```
          ┌─────────────────────────────┐
          │    EXPORT REPORT            │
          │                             │
          │ Format: CSV                 │
          │ Filename: daily-sales-...   │
          │                             │
          │ File will contain:          │
          │ ✓ Report title              │
          │ ✓ Date period               │
          │ ✓ All data rows             │
          │ ✓ Summary statistics        │
          │                             │
          │  [⬇ Download] [Cancel]     │
          │                             │
          └─────────────────────────────┘
                      ↓
          File saved to Downloads/
          daily-sales_2026-01-01_...csv
                      ↓
          Can open in Excel/Sheets
```

---

## 🗂️ Report Types Overview

### Sales Reports
```
Daily Sales          Weekly Sales         Monthly Sales
│                    │                    │
├─ Date grouping     ├─ Week grouping     ├─ Month grouping
├─ Revenue/Profit    ├─ Revenue/Profit    ├─ Revenue/Profit
├─ Items sold        ├─ Items sold        ├─ Items sold
└─ Line chart        └─ Bar chart         └─ Bar chart

Product Sales        Category Sales       Payment Methods
│                    │                    │
├─ Top 50 products   ├─ All categories    ├─ Payment types
├─ Revenue/Qty       ├─ Revenue/Qty       ├─ Transaction count
├─ Profit calc       ├─ Profit calc       ├─ Revenue split
└─ Bar chart (top10) └─ Pie/Doughnut      └─ Pie chart
```

### Inventory Reports
```
Stock Level          Low Stock Alert      Inventory Valuation
│                    │                    │
├─ Current qty       ├─ Below threshold    ├─ Cost value
├─ Status indicator  ├─ Suggested reorder ├─ Market value
├─ Stock value       ├─ Reorder cost      ├─ Potential profit
└─ Doughnut chart    └─ Table format      └─ Bar chart
```

### Financial Reports
```
Profit & Loss        Expense Report
│                    │
├─ Revenue           ├─ Expense breakdown
├─ COGS              ├─ By category
├─ Gross profit      ├─ By account
├─ Expenses          ├─ By user
├─ Net profit        └─ Pie chart
├─ Margin %
└─ Multi-dataset bar
```

### Customer Reports
```
Customer Purchases   Top Customers
│                    │
├─ All transactions  ├─ Top 20 ranking
├─ Total spent       ├─ By revenue
├─ Purchase count    ├─ Avg transaction
├─ Last purchase     ├─ Purchase count
├─ Balance due       └─ Bar chart
└─ Table format
```

### Operational Reports
```
Supplier Performance Employee Sales       Audit Log
│                    │                    │
├─ By supplier       ├─ By user/cashier   ├─ All transactions
├─ Inventory value   ├─ Sales amount      ├─ Sales & expenses
├─ Product count     ├─ Profit            ├─ By user
└─ Table format      ├─ Avg transaction   ├─ Timestamps
                     └─ Bar chart         └─ Table format
```

---

## 📱 Mobile View

```
┌──────────────────────┐
│ REPORTS              │
│                      │
│ ╱╲ SALES REPORTS     │
│ Daily Sales     [→]  │
│ Weekly Sales    [→]  │
│ Monthly Sales   [→]  │
│ Product Sales   [→]  │
│ Category Sales  [→]  │
│ Payment Methods [→]  │
│                      │
│ ╱╲ INVENTORY REPORTS │
│ Stock Level     [→]  │
│ Low Stock Alert [→]  │
│ Inventory Val.  [→]  │
│                      │
│ ╱╲ FINANCIAL REPORTS │
│ Profit & Loss   [→]  │
│ Expenses        [→]  │
│                      │
│ [Scroll for more...] │
│                      │
└──────────────────────┘
         ↓
┌──────────────────────┐
│ ← Daily Sales Report │
│                      │
│ [Filter]  [CSV] [PDF]│
│                      │
│ TOTAL TRANS: 155     │
│ REVENUE: ₨465,000    │
│ PROFIT: ₨93,000      │
│                      │
│   [CHART]            │
│   ╱╲   ╱╲   ╱╲       │
│  ╱  ╲ ╱  ╲ ╱  ╲      │
│ ╱────╲────╲────╲     │
│                      │
│ Jan 01 │ 5   │15K│3K│
│ Jan 02 │ 6   │18K│3.6K
│ Jan 03 │ 4   │12K│2.4K
│                      │
│ [Scroll for more...] │
│                      │
└──────────────────────┘
```

---

## 🔄 Data Flow

```
User clicks "Reports"
        ↓
GET /reports
        ↓
ReportController::index()
        ↓
Report::where('status', 'active')->get()
        ↓
Grouped by type (6 categories)
        ↓
View: reports/index.blade.php
        ↓
Display 17 report cards organized by category
        ↓
User clicks specific report (e.g., "Daily Sales")
        ↓
GET /reports/daily-sales?date_from=X&date_to=Y
        ↓
ReportController::show($slug)
        ↓
ReportService::setDateRange()->generateReport($slug)
        ↓
Queries run (Sales, SaleItems, Expenses, etc.)
        ↓
Data aggregated by date/category/product
        ↓
Summary statistics calculated
        ↓
Chart data formatted for Chart.js
        ↓
View: reports/show.blade.php
        ↓
Display summary cards, chart, data table
        ↓
User can filter, export, or view details
```

---

## 📊 Chart Type Examples

### Line Chart (Daily/Weekly Trends)
```
    ₨        Daily Sales Trend
    50K │     ╱╲       ╱╲
    40K │    ╱  ╲  ╱╲ ╱  ╲
    30K │   ╱    ╲╱  ╲    ╲
    20K │  ╱           ╲    ╲
    10K │ ╱             ╲    ╲
      0 │────────────────────────
        Jan   Feb   Mar   Apr   May
    
    Legend: ─ Revenue  ─ Profit
```

### Bar Chart (Monthly/Product Sales)
```
    ₨     Top Products by Revenue
    60K │
    50K │  ┌─┐
    40K │  │ │ ┌─┐
    30K │  │ │ │ │ ┌─┐
    20K │  │ │ │ │ │ │
    10K │  │ │ │ │ │ │
      0 │  └─┘ └─┘ └─┘
       Product A  B  C
```

### Pie Chart (Category Distribution)
```
         Category Distribution
        
              ╱────╲
            ╱        ╲
          ╱            ╲  ■ Electronics
        ╱ Electronics    ╲ ■ Clothing
       │                  ║ ■ Food
       │    Clothing      ║
        ╲                ╱  
          ╲            ╱    
            ╲        ╱      
              ╲────╱ Food   
```

---

## 🎯 Interactive Features

```
Summary Cards (KPIs)
├─ Hover: Shows tooltip with more info
├─ Click: Drills down to detail view
└─ Auto-formatting: Currency, percentages

Charts
├─ Hover: Shows data point value
├─ Zoom: Click and drag to zoom in
├─ Legend: Click legend to toggle dataset
└─ Download: Right-click → Save as image

Data Table
├─ Hover: Row highlights
├─ Click: (Ready for detail expansion)
├─ Scroll: Horizontal scroll on mobile
└─ Sort: (Ready for sorting feature)

Filters
├─ Date range: Custom start/end dates
├─ Category: (Ready for category filter)
├─ Product: (Ready for product filter)
└─ Supplier: (Ready for supplier filter)
```

---

## ✨ Design Elements

### Color Palette
```
Primary Blue:      #3b82f6    ■ Revenue, sales metrics
Success Green:     #10b981    ■ Profit, positive metrics
Warning Yellow:    #f59e0b    ■ Low stock alerts
Error Red:         #ef4444    ■ Out of stock, negatives
Purple:            #8b5cf6    ■ Expenses, costs
Pink:              #ec4899    ■ Trends, comparisons
```

### Typography
```
Page Title:        Text 3XL, Bold
Section Title:     Text LG, Bold
Card Title:        Text SM, Medium
Data Value:        Text 2XL, Bold
Label:             Text SM, Medium
```

### Spacing
```
Container:         8px padding
Cards:             6px gap
Buttons:           4px padding (horizontal/vertical)
Tables:            6px cell padding
```

---

This visual guide demonstrates the complete user experience of the Reports System!
