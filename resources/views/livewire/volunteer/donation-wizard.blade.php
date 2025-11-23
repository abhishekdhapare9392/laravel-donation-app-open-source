<div class="py-12">
    <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
        <div class="glass-card p-6" wire:loading.class="opacity-50">

            <!-- Progress Bar -->
            @if($step < 5)
                <div class="mb-8">
                    <div class="flex justify-between mb-2">
                        <span
                            class="text-xs font-semibold inline-block py-1 px-2 uppercase rounded text-blue-600 bg-blue-200">
                            Step {{ $step }} of 4
                        </span>
                    </div>
                    <div class="overflow-hidden h-2 mb-4 text-xs flex rounded bg-blue-200">
                        <div style="width:{{ ($step / 4) * 100 }}%"
                            class="shadow-none flex flex-col text-center whitespace-nowrap text-white justify-center bg-blue-500 transition-all duration-500">
                        </div>
                    </div>
                </div>
            @endif

            <!-- Step 1: Select Org -->
            @if($step === 1)
                <div>
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Select Organization</h3>
                    <div class="space-y-4">
                        <select wire:model="org_id"
                            class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                            <option value="">Select Organization</option>
                            @foreach($organizations as $org)
                                <option value="{{ $org->id }}">{{ $org->name }}</option>
                            @endforeach
                        </select>
                        @error('org_id') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>
                    <div class="mt-6 text-right">
                        <button wire:click="nextStep" wire:loading.attr="disabled"
                            class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-all duration-200 shadow-lg hover:shadow-xl disabled:opacity-50 disabled:cursor-not-allowed">
                            <span wire:loading.remove>Next</span>
                            <span wire:loading class="flex items-center">
                                <span class="loading-spinner w-4 h-4 mr-2"></span>
                                Loading...
                            </span>
                        </button>
                    </div>
                </div>
            @endif

            <!-- Step 2: Donor Details -->
            @if($step === 2)
                <div>
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Donor Details</h3>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Full Name</label>
                            <input type="text" wire:model="donor_name"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                            @error('donor_name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Mobile Number</label>
                            <input type="tel" wire:model="donor_mobile"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                            @error('donor_mobile') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Address
                                (Optional)</label>
                            <textarea wire:model="donor_address"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 dark:bg-gray-700 dark:border-gray-600 dark:text-white"></textarea>
                        </div>
                    </div>
                    <div class="mt-6 flex justify-between">
                        @if($organizations->count() > 1)
                            <button wire:click="prevStep" wire:loading.attr="disabled"
                                class="bg-gray-300 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-400 transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed">Back</button>
                        @else
                            <div></div>
                        @endif
                        <button wire:click="nextStep" wire:loading.attr="disabled"
                            class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-all duration-200 shadow-lg hover:shadow-xl disabled:opacity-50 disabled:cursor-not-allowed">
                            <span wire:loading.remove>Next</span>
                            <span wire:loading class="flex items-center">
                                <span class="loading-spinner w-4 h-4 mr-2"></span>
                                Loading...
                            </span>
                        </button>
                    </div>
                </div>
            @endif

            <!-- Step 3: Payment -->
            @if($step === 3)
                <div>
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Payment Details</h3>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Amount (₹)</label>
                            <input type="number" wire:model="amount"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 dark:bg-gray-700 dark:border-gray-600 dark:text-white text-2xl font-bold">
                            @error('amount') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Payment Mode</label>
                            <select wire:model="payment_mode"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                <option value="Cash">Cash</option>
                                <option value="UPI">UPI / QR</option>
                                <option value="Cheque">Cheque</option>
                                <option value="BankTransfer">Bank Transfer</option>
                            </select>
                        </div>
                    </div>
                    <div class="mt-6 flex justify-between">
                        <button wire:click="prevStep" wire:loading.attr="disabled"
                            class="bg-gray-300 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-400 transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed">Back</button>
                        <button wire:click="nextStep" wire:loading.attr="disabled"
                            class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-all duration-200 shadow-lg hover:shadow-xl disabled:opacity-50 disabled:cursor-not-allowed">
                            <span wire:loading.remove>Review</span>
                            <span wire:loading class="flex items-center">
                                <span class="loading-spinner w-4 h-4 mr-2"></span>
                                Loading...
                            </span>
                        </button>
                    </div>
                </div>
            @endif

            <!-- Step 4: Review -->
            @if($step === 4)
                <div>
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Confirm Donation</h3>
                    <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded text-sm space-y-2">
                        <div class="flex justify-between"><span>Donor:</span> <span
                                class="font-bold">{{ $donor_name }}</span></div>
                        <div class="flex justify-between"><span>Mobile:</span> <span
                                class="font-bold">{{ $donor_mobile }}</span></div>
                        <div class="flex justify-between"><span>Amount:</span> <span
                                class="font-bold text-green-600">₹{{ $amount }}</span></div>
                        <div class="flex justify-between"><span>Mode:</span> <span
                                class="font-bold">{{ $payment_mode }}</span></div>
                    </div>
                    <div class="mt-6 flex justify-between">
                        <button wire:click="prevStep" wire:loading.attr="disabled"
                            class="bg-gray-300 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-400 transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed">Back</button>
                        <button wire:click="submit" wire:loading.attr="disabled"
                            class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 w-full ml-4 transition-all duration-200 shadow-lg hover:shadow-xl disabled:opacity-50 disabled:cursor-not-allowed">
                            <span wire:loading.remove>Confirm & Generate Receipt</span>
                            <span wire:loading class="flex items-center justify-center">
                                <span class="loading-spinner w-4 h-4 mr-2"></span>
                                Processing...
                            </span>
                        </button>
                    </div>
                </div>
            @endif

            <!-- Step 5: Success -->
            @if($step === 5)
                <div class="text-center py-10">
                    <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-green-100">
                        <svg class="h-6 w-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                    </div>
                    <h3 class="mt-2 text-lg font-medium text-gray-900 dark:text-gray-100">Donation Successful!</h3>
                    <p class="mt-1 text-sm text-gray-500">Receipt has been generated.</p>
                    <div class="mt-6 space-y-3">
                        <a href="{{ route('receipt.show', $donationId) }}" target="_blank"
                            class="block w-full bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 text-center">
                            Download Receipt
                        </a>
                        <a href="https://wa.me/?text={{ urlencode('Donation Receipt: ' . route('receipt.show', $donationId)) }}"
                            target="_blank"
                            class="block w-full bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600 text-center">
                            Share on WhatsApp
                        </a>
                        <a href="{{ route('volunteer.dashboard') }}"
                            class="block text-sm text-blue-600 hover:underline mt-4 text-center">Back to Dashboard</a>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>