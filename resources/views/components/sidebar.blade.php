<aside class="w-64 sidebar h-screen border-r border-gray-200 flex flex-col justify-between">
    <div>
        <div class="p-5 flex items-center space-x-2">
            <div class="w-5 h-5 border-2 border-black rounded-full"></div>
            <span class="font-bold text-white">POS BY ATIF</span>
        </div>

        <nav class="px-3 space-y-1">
            <a href="/pos/add-sale" class="flex items-center space-x-3 p-3 rounded-lg text-gray-300 hover:bg-gray-200">
                <i class="fas fa-cart-shopping w-5"></i> <span class="text-sm">POS</span>
            </a>
            <x-sidebar-link icon="fa-compass" label="Dashboard" route="dashboard" active="true" />
            <x-sidebar-link icon="fa-list-ul" label="Products" route="products.index" />
            <x-sidebar-link icon="fa-list" label="Categories" route="categories.index" />
            <x-sidebar-link icon="fa-truck-fast" label="Sales" route="sales.index" />
            <x-sidebar-link icon="fa-truck" label="Suppliers" route="suppliers.index" />
            <x-sidebar-link icon="fa-percent" label="Discounts" route="discounts.index" />
            <x-sidebar-link icon="fa-gear" label="Discount Package" route="packages.index" />
            <x-sidebar-link icon="fa-money-bill-wave" label="Payment Accounts" route="payment-accounts.index" />
            <x-sidebar-link icon="fa-chart-pie" label="Reports" route="reports.index" />
            <x-sidebar-link icon="fa-arrow-down-wide-short" label="Expenses" route="expenses.index" />
            <x-sidebar-link icon="fa-user" label="Customers" route="customers.index" />
        </nav>
    </div>

    <div class="p-4 border-t border-gray-200 flex items-center justify-between">
        <div class="flex items-center space-x-3">
            <div class="w-10 h-10 bg-gray-600 rounded-full flex items-center justify-center text-white font-bold">
                AT
            </div>
            <div>
                <p class="text-xs font-bold text-gray-800">Atif Turk</p>
                <p class="text-[10px] text-gray-500">atif@atifautos.com</p>
            </div>
        </div>
        <button class="text-gray-400 text-xs"><i class="fas fa-ellipsis-vertical"></i></button>
    </div>
</aside>