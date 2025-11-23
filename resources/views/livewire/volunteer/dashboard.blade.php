<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="glass-card-hover p-6 mb-6">
            <div class="text-center">
                <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">Total Collected</h3>
                <div class="text-4xl font-bold text-green-600 mt-2">₹{{ number_format($total_collected, 2) }}</div>
                <a href="{{ route('volunteer.donate') }}"
                    class="mt-4 inline-block bg-blue-600 text-white font-bold py-3 px-6 rounded-full shadow-lg hover:bg-blue-700 transition-all duration-200 transform hover:scale-105">
                    Collect New Donation
                </a>
            </div>
        </div>

        <h4 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4 px-2">Recent Donations</h4>
        <div class="glass-card overflow-hidden">
            <ul class="divide-y divide-gray-200 dark:divide-gray-700">
                @forelse($recent_donations as $donation)
                    <li class="p-4 hover:bg-gray-50 dark:hover:bg-gray-700">
                        <div class="flex justify-between items-center">
                            <div>
                                <div class="text-sm font-medium text-gray-900 dark:text-gray-100">
                                    {{ $donation->donor_name }}</div>
                                <div class="text-xs text-gray-500 dark:text-gray-400">
                                    {{ $donation->organization->name }} • {{ $donation->created_at->diffForHumans() }}
                                </div>
                            </div>
                            <div class="text-sm font-bold text-green-600">₹{{ number_format($donation->amount, 2) }}</div>
                        </div>
                    </li>
                @empty
                    <li class="p-4 text-center text-gray-500">No donations yet.</li>
                @endforelse
            </ul>
            <div class="p-4 text-center">
                <a href="{{ route('volunteer.history') }}" class="text-blue-600 hover:underline text-sm">View All
                    History</a>
            </div>
        </div>
    </div>
</div>