<x-app-layout>
    <!-- Add Font Awesome CDN in the head section -->
    <x-slot name="head">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    </x-slot>

    <x-slot name="header">
        <div class="flex flex-col md:flex-row justify-between items-center py-2 md:py-3 space-y-2 md:space-y-0">
            <div class="text-center md:text-left order-2 md:order-1">
                <h2 class="font-bold text-lg md:text-xl lg:text-2xl text-gray-800 dark:text-gray-200 flex items-center justify-center md:justify-start">
                    <i class="fas fa-book-open mr-2 text-blue-600"></i>
                    {{ __('Our Books Collection') }}
                </h2>
                <p class="text-gray-600 dark:text-gray-400 mt-1 text-xs md:text-sm flex items-center justify-center md:justify-start">
                    <i class="fas fa-search mr-1 text-gray-400"></i>
                    Discover amazing books for every reader
                </p>
            </div>
            
            @auth
                @if(auth()->user()->isAdmin())
                    <div class="order-1 md:order-2">
                        <x-primary-button onclick="location.href='{{ route('books.create') }}'" class="bg-green-600 hover:bg-green-700 text-xs md:text-sm py-2 px-3 md:py-2 md:px-4">
                            <i class="fas fa-plus-circle mr-2"></i>Add New Book
                        </x-primary-button>
                    </div>
                @endif
            @endauth
        </div>
    </x-slot>

    <div class="py-4 md:py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Filter Section with Icons -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-4 md:p-6 mb-6">
                <form action="{{ route('books.search') }}" method="GET">
                    <div class="flex flex-col lg:flex-row gap-3 md:gap-4 items-end">
                        <!-- Search Input with Icon -->
                        <div class="w-full lg:flex-1">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1 md:mb-2 flex items-center">
                                <i class="fas fa-search mr-2 text-gray-500"></i>
                                Search Books
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-book text-gray-400 text-sm"></i>
                                </div>
                                <input 
                                    type="text" 
                                    name="query" 
                                    value="{{ request('query') }}"
                                    placeholder="Search by title, author..."
                                    class="w-full pl-10 pr-4 py-2 md:py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white text-sm md:text-base"
                                >
                            </div>
                        </div>
                        
                        <!-- Category Filter with Icon -->
                        <div class="w-full lg:flex-1">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1 md:mb-2 flex items-center">
                                <i class="fas fa-tags mr-2 text-gray-500"></i>
                                Category
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-filter text-gray-400 text-sm"></i>
                                </div>
                                <select name="category" class="w-full pl-10 pr-10 py-2 md:py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white text-sm md:text-base appearance-none">
                                    <option value="">All Categories</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                    <i class="fas fa-chevron-down text-gray-400 text-sm"></i>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Price Filter with Icon -->
                        <div class="w-full lg:flex-1">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1 md:mb-2 flex items-center">
                                <i class="fas fa-dollar-sign mr-2 text-gray-500"></i>
                                Max Price
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <i class="fas fa-money-bill-wave text-gray-400 text-sm"></i>
                                </div>
                                <select name="max_price" class="w-full pl-10 pr-10 py-2 md:py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:text-white text-sm md:text-base appearance-none">
                                    <option value="">Any Price</option>
                                    <option value="10" {{ request('max_price') == '10' ? 'selected' : '' }}>Under $10</option>
                                    <option value="20" {{ request('max_price') == '20' ? 'selected' : '' }}>Under $20</option>
                                    <option value="50" {{ request('max_price') == '50' ? 'selected' : '' }}>Under $50</option>
                                </select>
                                <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                    <i class="fas fa-chevron-down text-gray-400 text-sm"></i>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Buttons with Icons -->
                        <div class="w-full lg:flex-1 flex flex-col sm:flex-row gap-2 md:gap-3">
                            <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white py-2 md:py-3 px-3 md:px-4 rounded-lg font-semibold transition-colors text-sm md:text-base flex items-center justify-center">
                                <i class="fas fa-filter mr-2"></i>Filter
                            </button>
                            <a href="{{ route('books.index') }}" class="flex-1 bg-gray-500 hover:bg-gray-600 text-white py-2 md:py-3 px-3 md:px-4 rounded-lg font-semibold transition-colors flex items-center justify-center text-sm md:text-base">
                                <i class="fas fa-undo mr-2"></i>Clear
                            </a>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Books Grid with Icons -->
            @if($books->count() > 0)
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4 md:gap-6">
                    @foreach($books as $book)
                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg hover:shadow-xl transition-all border border-gray-200 dark:border-gray-700 overflow-hidden">
                        
                        <!-- Book Cover -->
                        <div class="h-48 md:h-64 bg-gray-100 dark:bg-gray-700 relative overflow-hidden">
                            @if($book->cover_image)
                                <img 
                                    src="{{ asset('storage/' . $book->cover_image) }}" 
                                    alt="{{ $book->title }}"
                                    class="w-full h-full object-cover hover:scale-105 transition-transform duration-300"
                                >
                            @else
                                <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-blue-500 to-purple-600">
                                    <div class="text-center text-white">
                                        <i class="fas fa-book text-3xl md:text-4xl mb-2"></i>
                                        <p class="text-xs md:text-sm font-semibold">No Cover</p>
                                    </div>
                                </div>
                            @endif
                            
                            <!-- Stock Badge with Icon -->
                            <div class="absolute top-2 md:top-3 right-2 md:right-3">
                                @if($book->stock > 0)
                                    <span class="bg-green-500 text-white px-2 md:px-3 py-1 rounded-full text-xs md:text-sm font-bold shadow-lg flex items-center">
                                        <i class="fas fa-check mr-1"></i>In Stock
                                    </span>
                                @else
                                    <span class="bg-red-500 text-white px-2 md:px-3 py-1 rounded-full text-xs md:text-sm font-bold shadow-lg flex items-center">
                                        <i class="fas fa-times mr-1"></i>Out of Stock
                                    </span>
                                @endif
                            </div>
                        </div>

                        <!-- Book Info -->
                        <div class="p-4 md:p-5">
                            <!-- Title -->
                            <h3 class="font-bold text-gray-900 dark:text-white text-base md:text-lg mb-2 line-clamp-2 flex items-start">
                                <i class="fas fa-book mr-2 text-blue-500 mt-1 flex-shrink-0"></i>
                                <span>{{ $book->title }}</span>
                            </h3>
                            
                            <!-- Author -->
                            <p class="text-gray-600 dark:text-gray-400 text-xs md:text-sm mb-2 md:mb-3 flex items-center">
                                <i class="fas fa-user-edit mr-2 text-gray-400 flex-shrink-0"></i>
                                <span>{{ $book->author }}</span>
                            </p>

                            <!-- Category -->
                            @if($book->category)
                            <div class="mb-3 md:mb-4">
                                <span class="inline-flex items-center bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200 px-2 md:px-3 py-1 rounded-full text-xs md:text-sm font-medium">
                                    <i class="fas fa-tag mr-1 md:mr-2 flex-shrink-0"></i>
                                    {{ $book->category->name }}
                                </span>
                            </div>
                            @endif

                            <!-- Price -->
                            <div class="flex justify-between items-center mb-3 md:mb-4">
                                <span class="text-xl md:text-2xl font-bold text-green-600 dark:text-green-400 flex items-center">
                                    <i class="fas fa-tag mr-2 text-green-500 flex-shrink-0"></i>
                                    ${{ number_format($book->price, 2) }}
                                </span>
                            </div>

                            <!-- Single Button with Icon -->
                            <div class="flex">
                                <a href="{{ route('books.show', $book) }}" class="w-full bg-blue-600 hover:bg-blue-700 text-white text-center py-2 md:py-2.5 px-3 rounded-lg font-semibold transition-colors flex items-center justify-center text-sm">
                                    <i class="fas fa-eye mr-2"></i>View Details
                                </a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                @if($books->hasPages())
                <div class="mt-6 md:mt-8">
                    {{ $books->links() }}
                </div>
                @endif

            @else
                <!-- No Books Found with Icons -->
                <div class="text-center py-12 md:py-16">
                    <div class="text-gray-400 dark:text-gray-500 mb-4 md:mb-6">
                        <i class="fas fa-book-open text-4xl md:text-6xl"></i>
                    </div>
                    <h3 class="text-xl md:text-2xl font-bold text-gray-900 dark:text-white mb-2 md:mb-3 flex items-center justify-center">
                        <i class="fas fa-exclamation-triangle mr-2 text-yellow-500"></i>
                        No Books Found
                    </h3>
                    <p class="text-gray-500 dark:text-gray-400 mb-4 md:mb-6 text-sm md:text-base flex items-center justify-center">
                        <i class="fas fa-info-circle mr-2"></i>
                        @if(request()->anyFilled(['query', 'category', 'max_price']))
                            Try adjusting your search filters.
                        @else
                            No books available at the moment.
                        @endif
                    </p>
                    @if(request()->anyFilled(['query', 'category', 'max_price']))
                        <a href="{{ route('books.index') }}" class="bg-blue-600 hover:bg-blue-700 text-white py-2 px-4 md:px-6 rounded-lg font-semibold transition-colors inline-flex items-center text-sm md:text-base">
                            <i class="fas fa-times mr-2"></i>Clear Filters
                        </a>
                    @endif
                </div>
            @endif
        </div>
    </div>

    <!-- Enhanced Footer Section -->
    <footer class="bg-gray-900 dark:bg-black text-white border-t-4 border-blue-600 mt-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <!-- Company Info -->
                <div class="md:col-span-2">
                    <div class="flex items-center mb-6">
                        <i class="fas fa-book-reader text-3xl text-blue-400 mr-3"></i>
                        <span class="text-2xl font-bold bg-gradient-to-r from-blue-400 to-purple-500 bg-clip-text text-transparent">BookHub</span>
                    </div>
                    <p class="text-gray-300 mb-6 text-sm md:text-base leading-relaxed">
                        <i class="fas fa-quote-left mr-2 text-blue-400"></i>
                        Your premier destination for literary adventures. Discover thousands of books across all genres and embark on new reading journeys every day.
                    </p>
                    <div class="flex space-x-4">
                        <a href="#" class="bg-gray-800 hover:bg-blue-600 text-white p-3 rounded-full transition-all duration-300 transform hover:scale-110">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="bg-gray-800 hover:bg-blue-400 text-white p-3 rounded-full transition-all duration-300 transform hover:scale-110">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="bg-gray-800 hover:bg-pink-600 text-white p-3 rounded-full transition-all duration-300 transform hover:scale-110">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="bg-gray-800 hover:bg-blue-700 text-white p-3 rounded-full transition-all duration-300 transform hover:scale-110">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div>
                    <h3 class="font-bold text-lg mb-6 flex items-center border-b border-gray-700 pb-2">
                        <i class="fas fa-link mr-3 text-blue-400"></i>
                        Quick Links
                    </h3>
                    <ul class="space-y-3">
                        <li>
                            <a href="{{ route('books.index') }}" class="text-gray-300 hover:text-white transition-colors flex items-center group text-sm md:text-base">
                                <i class="fas fa-chevron-right mr-2 text-blue-400 text-xs group-hover:translate-x-1 transition-transform"></i>
                                Home
                            </a>
                        </li>
                        <li>
                            <a href="#" class="text-gray-300 hover:text-white transition-colors flex items-center group text-sm md:text-base">
                                <i class="fas fa-chevron-right mr-2 text-blue-400 text-xs group-hover:translate-x-1 transition-transform"></i>
                                All Books
                            </a>
                        </li>
                        <li>
                            <a href="#" class="text-gray-300 hover:text-white transition-colors flex items-center group text-sm md:text-base">
                                <i class="fas fa-chevron-right mr-2 text-blue-400 text-xs group-hover:translate-x-1 transition-transform"></i>
                                New Arrivals
                            </a>
                        </li>
                        <li>
                            <a href="#" class="text-gray-300 hover:text-white transition-colors flex items-center group text-sm md:text-base">
                                <i class="fas fa-chevron-right mr-2 text-blue-400 text-xs group-hover:translate-x-1 transition-transform"></i>
                                Bestsellers
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- Contact Info -->
                <div>
                    <h3 class="font-bold text-lg mb-6 flex items-center border-b border-gray-700 pb-2">
                        <i class="fas fa-headset mr-3 text-blue-400"></i>
                        Support
                    </h3>
                    <ul class="space-y-4">
                        <li class="flex items-start">
                            <i class="fas fa-map-marker-alt mr-3 text-blue-400 mt-1 flex-shrink-0"></i>
                            <span class="text-gray-300 text-sm md:text-base">123 Book Street, Reading City, RC 12345</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-phone mr-3 text-blue-400 flex-shrink-0"></i>
                            <span class="text-gray-300 text-sm md:text-base">+1 (555) 123-4567</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-envelope mr-3 text-blue-400 flex-shrink-0"></i>
                            <span class="text-gray-300 text-sm md:text-base">support@bookhub.com</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-clock mr-3 text-blue-400 flex-shrink-0"></i>
                            <span class="text-gray-300 text-sm md:text-base">24/7 Customer Support</span>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Bottom Bar -->
            <div class="border-t border-gray-800 mt-12 pt-8 flex flex-col md:flex-row justify-between items-center">
                <p class="text-gray-400 text-sm mb-4 md:mb-0 flex items-center">
                    <i class="fas fa-copyright mr-2"></i>
                    2024 BookHub. All rights reserved.
                </p>
                <div class="flex space-x-6">
                    <a href="#" class="text-gray-400 hover:text-white text-sm transition-colors hover:underline">Privacy</a>
                    <a href="#" class="text-gray-400 hover:text-white text-sm transition-colors hover:underline">Terms</a>
                    <a href="#" class="text-gray-400 hover:text-white text-sm transition-colors hover:underline">Cookies</a>
                    <a href="#" class="text-gray-400 hover:text-white text-sm transition-colors hover:underline">Help</a>
                </div>
            </div>
        </div>
    </footer>
</x-app-layout>