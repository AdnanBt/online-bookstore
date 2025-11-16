<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Edit Book') }}
        </h2>
        <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Update book information</p>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <!-- Form Card -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <!-- Book Info Header -->
                    <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-4 mb-6">
                        <div class="flex items-center space-x-3">
                            <div class="flex-shrink-0">
                                <i class="fas fa-book text-blue-500 dark:text-blue-400 text-lg"></i>
                            </div>
                            <div>
                                <h4 class="text-sm font-semibold text-blue-800 dark:text-blue-200">Editing: {{ $book->title }}</h4>
                                <p class="text-sm text-blue-700 dark:text-blue-300">by {{ $book->author }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Validation Errors -->
                    @if($errors->any())
                        <div class="bg-red-100 dark:bg-red-900 border border-red-400 dark:border-red-700 text-red-700 dark:text-red-300 px-4 py-3 rounded-lg mb-6">
                            <h4 class="font-semibold mb-2">Please fix the following errors:</h4>
                            <ul class="list-disc list-inside space-y-1">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('books.update', $book->id) }}" method="POST" class="space-y-6">
                        @csrf
                        @method('PUT')
                        
                        <!-- Book Title -->
                        <div>
                            <x-input-label for="title" value="Book Title *" />
                            <x-text-input 
                                id="title" 
                                name="title" 
                                type="text" 
                                class="mt-1 block w-full" 
                                value="{{ old('title', $book->title) }}" 
                                placeholder="Enter book title"
                                required 
                            />
                            <x-input-error :messages="$errors->get('title')" class="mt-2" />
                        </div>

                        <!-- Author -->
                        <div>
                            <x-input-label for="author" value="Author *" />
                            <x-text-input 
                                id="author" 
                                name="author" 
                                type="text" 
                                class="mt-1 block w-full" 
                                value="{{ old('author', $book->author) }}" 
                                placeholder="Enter author name"
                                required 
                            />
                            <x-input-error :messages="$errors->get('author')" class="mt-2" />
                        </div>

                        <!-- Price and Stock Row -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Price -->
                            <div>
                                <x-input-label for="price" value="Price *" />
                                <div class="relative mt-1">
                                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                        <span class="text-gray-500 dark:text-gray-400">$</span>
                                    </div>
                                    <x-text-input 
                                        id="price" 
                                        name="price" 
                                        type="number" 
                                        step="0.01" 
                                        min="0"
                                        class="pl-8 block w-full" 
                                        value="{{ old('price', $book->price) }}" 
                                        placeholder="0.00"
                                        required 
                                    />
                                </div>
                                <x-input-error :messages="$errors->get('price')" class="mt-2" />
                            </div>

                            <!-- Stock Quantity -->
                            <div>
                                <x-input-label for="stock" value="Stock Quantity *" />
                                <x-text-input 
                                    id="stock" 
                                    name="stock" 
                                    type="number" 
                                    min="0"
                                    class="mt-1 block w-full" 
                                    value="{{ old('stock', $book->stock) }}" 
                                    placeholder="Enter quantity"
                                    required 
                                />
                                <x-input-error :messages="$errors->get('stock')" class="mt-2" />
                            </div>
                        </div>

                        <!-- Category -->
                        <div>
                            <x-input-label for="category_name" value="Category *" />
                            <x-text-input 
                                id="category_name" 
                                name="category_name" 
                                type="text" 
                                class="mt-1 block w-full" 
                                value="{{ old('category_name', $book->category->name) }}" 
                                placeholder="Enter category (e.g., Fiction, Science, Technology)"
                                required 
                            />
                            <x-input-error :messages="$errors->get('category_name')" class="mt-2" />
                            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                                Current category: <span class="font-semibold">{{ $book->category->name }}</span>
                            </p>
                        </div>

                        <!-- Description -->
                        <div>
                            <x-input-label for="description" value="Description" />
                            <textarea 
                                id="description" 
                                name="description" 
                                rows="4"
                                class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm"
                                placeholder="Enter book description (optional)"
                            >{{ old('description', $book->description) }}</textarea>
                            <x-input-error :messages="$errors->get('description')" class="mt-2" />
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex flex-col-reverse sm:flex-row sm:justify-between sm:items-center space-y-4 sm:space-y-0 space-y-reverse">
                            <div class="flex space-x-3">
                                <x-secondary-button onclick="location.href='{{ route('books.index') }}'">
                                    <i class="fas fa-arrow-left mr-2"></i>Cancel
                                </x-secondary-button>
                                <x-danger-button 
                                    type="button"
                                    onclick="if(confirm('Are you sure you want to delete this book?')) { document.getElementById('delete-form').submit(); }"
                                >
                                    <i class="fas fa-trash mr-2"></i>Delete Book
                                </x-danger-button>
                            </div>
                            
                            <x-primary-button type="submit" class="w-full sm:w-auto justify-center">
                                <i class="fas fa-save mr-2"></i>Update Book
                            </x-primary-button>
                        </div>
                    </form>

                    <!-- Delete Form (Hidden) -->
                    <form id="delete-form" action="{{ route('books.destroy', $book->id) }}" method="POST" class="hidden">
                        @csrf
                        @method('DELETE')
                    </form>
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="bg-gray-50 dark:bg-gray-900 rounded-lg p-4 text-center">
                    <div class="text-2xl font-bold text-gray-900 dark:text-white">{{ $book->stock }}</div>
                    <div class="text-sm text-gray-500 dark:text-gray-400">Current Stock</div>
                </div>
                <div class="bg-gray-50 dark:bg-gray-900 rounded-lg p-4 text-center">
                    <div class="text-2xl font-bold text-green-600 dark:text-green-400">${{ number_format($book->price, 2) }}</div>
                    <div class="text-sm text-gray-500 dark:text-gray-400">Current Price</div>
                </div>
                <div class="bg-gray-50 dark:bg-gray-900 rounded-lg p-4 text-center">
                    <div class="text-lg font-semibold {{ $book->stock > 0 ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400' }}">
                        {{ $book->stock > 0 ? 'In Stock' : 'Out of Stock' }}
                    </div>
                    <div class="text-sm text-gray-500 dark:text-gray-400">Status</div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>