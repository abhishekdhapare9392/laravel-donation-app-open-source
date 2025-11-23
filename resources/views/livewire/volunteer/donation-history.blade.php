<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="mb-4">
            <input type="text" wire:model.live="search" placeholder="Search Receipt, Name, Mobile..."
                class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
        </div>

        <div class="glass-card overflow-hidden" wire:loading.class="opacity-50">
            <ul class="divide-y divide-gray-200 dark:divide-gray-700">
                @forelse($donations as $donation)
                    <li class="p-4 hover:bg-gray-50 dark:hover:bg-gray-700">
                        <div class="flex justify-between items-center">
                            <div>
                                <div class="text-sm font-bold text-gray-900 dark:text-gray-100">{{ $donation->donor_name }}
                                </div>
                                <div class="text-xs text-gray-500 dark:text-gray-400">
                                    {{ $donation->receipt_no }} • {{ $donation->created_at->format('d M Y, h:i A') }}
                                </div>
                                <div class="text-xs text-gray-400">{{ $donation->organization->name }}</div>
                            </div>
                            <div class="text-right">
                                <div class="text-sm font-bold text-green-600">₹{{ number_format($donation->amount, 2) }}
                                </div>
                                <a href="{{ route('receipt.show', $donation->id) }}" target="_blank"
                                    class="text-xs text-blue-600 hover:underline mt-1 inline-block">View Receipt</a>
                            </div>
                        </div>
                    </li>
                @empty
                    <li class="p-4 text-center text-gray-500">No donations found.</li>
                @endforelse
            </ul>
            <div class="p-4">
                {{ $donations->links() }}
            </div>
        </div>
    </div>
</div>