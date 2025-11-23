<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight mb-6">
            Admin Dashboard
        </h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-6" wire:loading.class="opacity-50">
            <!-- Total Collection -->
            <div class="glass-card-hover p-6 border-l-4 border-green-500">
                <div class="text-gray-500 dark:text-gray-400 text-sm font-medium uppercase">Total Collection</div>
                <div class="text-3xl font-bold text-gray-900 dark:text-gray-100 mt-2">
                    ₹{{ number_format($total_collection, 2) }}</div>
            </div>

            <!-- Active Volunteers -->
            <div class="glass-card-hover p-6 border-l-4 border-blue-500">
                <div class="text-gray-500 dark:text-gray-400 text-sm font-medium uppercase">Active Volunteers</div>
                <div class="text-3xl font-bold text-gray-900 dark:text-gray-100 mt-2">{{ $active_volunteers }}</div>
            </div>

            <!-- Organizations -->
            <div class="glass-card-hover p-6 border-l-4 border-purple-500">
                <div class="text-gray-500 dark:text-gray-400 text-sm font-medium uppercase">Organizations</div>
                <div class="text-3xl font-bold text-gray-900 dark:text-gray-100 mt-2">{{ $organizations }}</div>
            </div>

            <!-- Pending Approvals -->
            <div class="glass-card-hover p-6 border-l-4 border-yellow-500">
                <div class="text-gray-500 dark:text-gray-400 text-sm font-medium uppercase">Pending Approvals</div>
                <div class="text-3xl font-bold text-gray-900 dark:text-gray-100 mt-2">{{ $pending_approvals }}</div>
            </div>
        </div>
    </div>
</div>