<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Book Details') }}
        </h2>
        <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Complete information about the book</p>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <!-- Book Details Card -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="flex flex-col lg:flex-row lg:space-x-8">
                        <!-- Book Cover Image -->
                        <div class="lg:w-1/3 mb-6 lg:mb-0">
                            <div class="bg-gray-100 dark:bg-gray-700 rounded-lg h-64 flex items-center justify-center">
                                @if($book->cover_image)
                                    <img 
                                        src="{{ asset('storage/' . $book->cover_image) }}" 
                                        alt="{{ $book->title }}"
                                        class="w-full h-full object-cover rounded-lg"
                                    >
                                @else
                                    <div class="text-gray-400 dark:text-gray-500 text-center">
                                        <i class="fas fa-book fa-4x mb-3"></i>
                                        <p class="text-sm">No Cover Image</p>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Book Information -->
                        <div class="lg:w-2/3">
                            <h1 class="text-3xl font-bold text-gray-900 dark:text-white mb-2">
                                {{ $book->title }}
                            </h1>
                            <h2 class="text-xl text-gray-600 dark:text-gray-400 italic mb-6">
                                by {{ $book->author }}
                            </h2>

                            <!-- Book Details Grid -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                                <!-- Category -->
                                <div class="flex items-center space-x-3">
                                    <div class="w-8 h-8 bg-blue-100 dark:bg-blue-900 rounded-lg flex items-center justify-center">
                                        <i class="fas fa-tag text-blue-600 dark:text-blue-400 text-sm"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-500 dark:text-gray-400">Category</p>
                                        <p class="font-semibold text-gray-900 dark:text-white">
                                            {{ $book->category->name ?? 'No Category' }}
                                        </p>
                                    </div>
                                </div>

                                <!-- Price -->
                                <div class="flex items-center space-x-3">
                                    <div class="w-8 h-8 bg-green-100 dark:bg-green-900 rounded-lg flex items-center justify-center">
                                        <i class="fas fa-dollar-sign text-green-600 dark:text-green-400 text-sm"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-500 dark:text-gray-400">Price</p>
                                        <p class="font-semibold text-green-600 dark:text-green-400 text-lg">
                                            ${{ number_format($book->price, 2) }}
                                        </p>
                                    </div>
                                </div>

                                <!-- Stock -->
                                <div class="flex items-center space-x-3">
                                    <div class="w-8 h-8 bg-purple-100 dark:bg-purple-900 rounded-lg flex items-center justify-center">
                                        <i class="fas fa-boxes text-purple-600 dark:text-purple-400 text-sm"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-500 dark:text-gray-400">Stock Available</p>
                                        <p class="font-semibold {{ $book->stock > 0 ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400' }}">
                                            {{ $book->stock }} {{ Str::plural('copy', $book->stock) }}
                                        </p>
                                    </div>
                                </div>

                                <!-- Status -->
                                <div class="flex items-center space-x-3">
                                    <div class="w-8 h-8 {{ $book->stock > 0 ? 'bg-green-100 dark:bg-green-900' : 'bg-red-100 dark:bg-red-900' }} rounded-lg flex items-center justify-center">
                                        <i class="fas {{ $book->stock > 0 ? 'fa-check text-green-600 dark:text-green-400' : 'fa-times text-red-600 dark:text-red-400' }} text-sm"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-500 dark:text-gray-400">Status</p>
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $book->stock > 0 ? 'bg-green-100 dark:bg-green-800 text-green-800 dark:text-green-200' : 'bg-red-100 dark:bg-red-800 text-red-800 dark:text-red-200' }}">
                                            {{ $book->stock > 0 ? 'In Stock' : 'Out of Stock' }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <!-- Description -->
                            @if($book->description)
                                <div class="mt-6 pt-6 border-t border-gray-200 dark:border-gray-700">
                                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-3">Description</h3>
                                    <p class="text-gray-600 dark:text-gray-400 leading-relaxed">
                                        {{ $book->description }}
                                    </p>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="mt-8 pt-6 border-t border-gray-200 dark:border-gray-700">
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between space-y-4 sm:space-y-0">
                            <div class="flex space-x-3">
                                <x-secondary-button onclick="location.href='{{ route('books.index') }}'">
                                    <i class="fas fa-arrow-left mr-2"></i>Back to Books
                                </x-secondary-button>
                            </div>

                            <div class="flex flex-wrap gap-3">
                                @auth
                                    @if(auth()->user()->isAdmin())
                                        <x-primary-button onclick="location.href='{{ route('books.edit', $book->id) }}'">
                                            <i class="fas fa-edit mr-2"></i>Edit Book
                                        </x-primary-button>
                                    @endif

                                    @if($book->stock > 0)
                                        <form action="{{ route('cart.store', $book->id) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="quantity" value="1">
                                            <x-primary-button type="submit">
                                                <i class="fas fa-cart-plus mr-2"></i>Add to Cart
                                            </x-primary-button>
                                        </form>
                                    @else
                                        <x-secondary-button disabled class="opacity-50 cursor-not-allowed">
                                            <i class="fas fa-cart-plus mr-2"></i>Out of Stock
                                        </x-secondary-button>
                                    @endif
                                @else
                                    <x-primary-button onclick="location.href='{{ route('login') }}'">
                                        <i class="fas fa-sign-in-alt mr-2"></i>Login to Purchase
                                    </x-primary-button>
                                @endauth
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>