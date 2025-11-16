<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Shopping Cart') }}
        </h2>
        <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Review your selected books</p>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Success/Error Messages -->
            @if(session('success'))
                <div class="bg-green-100 dark:bg-green-900 border border-green-400 dark:border-green-700 text-green-700 dark:text-green-300 px-4 py-3 rounded-lg mb-6 flex justify-between items-center">
                    <span>{{ session('success') }}</span>
                    <button type="button" class="text-green-800 dark:text-green-200 hover:text-green-600 dark:hover:text-green-400">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            @endif
            
            @if(session('error'))
                <div class="bg-red-100 dark:bg-red-900 border border-red-400 dark:border-red-700 text-red-700 dark:text-red-300 px-4 py-3 rounded-lg mb-6 flex justify-between items-center">
                    <span>{{ session('error') }}</span>
                    <button type="button" class="text-red-800 dark:text-red-200 hover:text-red-600 dark:hover:text-red-400">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            @endif

            @if($cartItems->count() > 0)
                <!-- Cart Items Card -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        @foreach($cartItems as $item)
                        <div class="flex flex-col lg:flex-row lg:items-center justify-between border-b border-gray-200 dark:border-gray-700 pb-6 mb-6 last:border-b-0 last:mb-0 last:pb-0">
                            <!-- Book Information -->
                            <div class="flex-1 mb-4 lg:mb-0 lg:mr-6">
                                <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">
                                    {{ $item->book->title }}
                                </h3>
                                <p class="text-gray-600 dark:text-gray-400 mb-2 italic">
                                    by {{ $item->book->author }}
                                </p>
                                <div class="flex items-center space-x-4 text-sm">
                                    <span class="text-green-600 dark:text-green-400 font-bold text-lg">
                                        ${{ number_format($item->book->price, 2) }}
                                    </span>
                                    @if($item->book->stock > 0)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 dark:bg-green-800 text-green-800 dark:text-green-200">
                                            <i class="fas fa-check mr-1"></i> In Stock
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 dark:bg-red-800 text-red-800 dark:text-red-200">
                                            <i class="fas fa-times mr-1"></i> Out of Stock
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <!-- Quantity Controls -->
                            <div class="flex-1 mb-4 lg:mb-0 lg:mx-6">
                                <form method="POST" action="{{ route('cart.update', $item) }}" class="flex items-center space-x-3">
                                    @csrf
                                    @method('PUT')
                                    <x-input-label for="quantity-{{ $item->id }}" value="Quantity:" class="whitespace-nowrap" />
                                    <div class="flex items-center space-x-2">
                                        <x-text-input 
                                            id="quantity-{{ $item->id }}"
                                            name="quantity" 
                                            type="number" 
                                            value="{{ $item->quantity }}" 
                                            min="1" 
                                            max="{{ $item->book->stock }}"
                                            class="w-20 text-center"
                                        />
                                        <x-primary-button type="submit" class="whitespace-nowrap">
                                            <i class="fas fa-sync-alt mr-2"></i>Update
                                        </x-primary-button>
                                    </div>
                                </form>
                            </div>

                            <!-- Item Total and Remove -->
                            <div class="flex-1 lg:text-right">
                                <div class="flex flex-col items-end space-y-3">
                                    <p class="text-xl font-bold text-gray-900 dark:text-white">
                                        ${{ number_format($item->book->price * $item->quantity, 2) }}
                                    </p>
                                    <form method="POST" action="{{ route('cart.destroy', $item) }}">
                                        @csrf
                                        @method('DELETE')
                                        <x-danger-button 
                                            type="submit" 
                                            onclick="return confirm('Are you sure you want to remove this book from your cart?')"
                                        >
                                            <i class="fas fa-trash mr-2"></i>Remove
                                        </x-danger-button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        @endforeach

                        <!-- Cart Summary -->
                        <div class="mt-8 pt-6 border-t border-gray-200 dark:border-gray-700">
                            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between space-y-4 lg:space-y-0">
                                <div>
                                    <x-secondary-button onclick="location.href='{{ route('books.index') }}'">
                                        <i class="fas fa-arrow-left mr-2"></i>Continue Shopping
                                    </x-secondary-button>
                                </div>
                                
                                <div class="text-center lg:text-right">
                                    <div class="mb-4">
                                        <span class="text-2xl font-bold text-gray-900 dark:text-white">
                                            Total: ${{ number_format($total, 2) }}
                                        </span>
                                    </div>
                                    <x-primary-button class="px-8 py-3 text-lg">
                                        <i class="fas fa-credit-card mr-2"></i>Proceed to Checkout
                                    </x-primary-button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            @else
                <!-- Empty Cart State -->
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm text-center py-16 px-6">
                    <div class="text-gray-400 dark:text-gray-500 mb-6">
                        <i class="fas fa-shopping-cart fa-4x"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 dark:text-white mb-3">
                        Your Cart is Empty
                    </h3>
                    <p class="text-gray-500 dark:text-gray-400 mb-8 max-w-md mx-auto">
                        Looks like you haven't added any books to your cart yet. Start exploring our collection to find your next favorite read!
                    </p>
                    <x-primary-button onclick="location.href='{{ route('books.index') }}'">
                        <i class="fas fa-book mr-2"></i>Browse Books
                    </x-primary-button>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>