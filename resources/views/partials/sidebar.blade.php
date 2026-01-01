<aside class="w-64 bg-[#f3f4f6] border-r border-gray-200 min-h-screen flex flex-col justify-between">
    <div>
        <div class="p-4 flex items-center space-x-2">
            <div class="w-5 h-5 border-2 border-black rounded-full"></div>
            <span class="font-bold text-gray-800">POS BY ATIF</span>
        </div>
        
        <nav class="mt-4 px-2 space-y-1">
            <a href="{{ route('dashboard') }}" class="flex items-center space-x-3 p-3 rounded-lg {{ request()->routeIs('dashboard') ? 'bg-[#3b4b61] text-white' : 'text-gray-600 hover:bg-gray-200' }}">
                <i class="fas fa-th-large w-5"></i> <span class="text-sm">Dashboard</span>
            </a>

            <a href="/products" class="flex items-center space-x-3 p-3 rounded-lg text-gray-600 hover:bg-gray-200">
                <i class="fas fa-box w-5"></i> <span class="text-sm">Products</span>
            </a>

            <a href="/sales" class="flex items-center space-x-3 p-3 rounded-lg text-gray-600 hover:bg-gray-200">
                <i class="fas fa-shopping-cart w-5"></i> <span class="text-sm">Sales</span>
            </a>

            <a href="/expenses" class="flex items-center space-x-3 p-3 rounded-lg text-gray-600 hover:bg-gray-200">
                <i class="fas fa-arrow-down-wide-short w-5"></i> <span class="text-sm">Expenses</span>
            </a>
        </nav>
    </div>

    <div class="p-4 border-t border-gray-200 flex items-center space-x-3">
        <div class="w-10 h-10 bg-gray-600 rounded-full flex items-center justify-center text-white font-bold text-xs">AT</div>
        <div class="flex-1">
            <p class="text-xs font-bold text-gray-800">Atif Turk</p>
            <p class="text-[10px] text-gray-500">atif@atifautos.com</p>
        </div>
        <i class="fas fa-ellipsis-vertical text-gray-400 text-xs"></i>
    </div>
</aside>