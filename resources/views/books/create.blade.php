<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Add New Book') }}
        </h2>
        <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Add a new book to the collection</p>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <!-- Form Card -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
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

                    <form action="{{ route('books.store') }}" method="POST" class="space-y-6">
                        @csrf
                        
                        <!-- Book Title -->
                        <div>
                            <x-input-label for="title" value="Book Title *" />
                            <x-text-input 
                                id="title" 
                                name="title" 
                                type="text" 
                                class="mt-1 block w-full" 
                                value="{{ old('title') }}" 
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
                                value="{{ old('author') }}" 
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
                                        value="{{ old('price') }}" 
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
                                    value="{{ old('stock') }}" 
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
                                value="{{ old('category_name') }}" 
                                placeholder="Enter category (e.g., Fiction, Science, Technology)"
                                required 
                            />
                            <x-input-error :messages="$errors->get('category_name')" class="mt-2" />
                            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                                Enter a new category or select an existing one by typing its name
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
                            >{{ old('description') }}</textarea>
                            <x-input-error :messages="$errors->get('description')" class="mt-2" />
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex flex-col-reverse sm:flex-row sm:justify-between sm:items-center space-y-4 sm:space-y-0 space-y-reverse">
                            <x-secondary-button onclick="location.href='{{ route('books.index') }}'">
                                <i class="fas fa-arrow-left mr-2"></i>Back to Books
                            </x-secondary-button>
                            
                            <x-primary-button type="submit" class="w-full sm:w-auto justify-center">
                                <i class="fas fa-save mr-2"></i>Add Book
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Form Tips -->
            <div class="mt-6 bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-4">
                <div class="flex items-start space-x-3">
                    <div class="flex-shrink-0">
                        <i class="fas fa-info-circle text-blue-500 dark:text-blue-400 mt-1"></i>
                    </div>
                    <div class="flex-1">
                        <h4 class="text-sm font-semibold text-blue-800 dark:text-blue-200 mb-2">Quick Tips</h4>
                        <ul class="text-sm text-blue-700 dark:text-blue-300 space-y-1">
                            <li>• All fields marked with * are required</li>
                            <li>• Price should be in USD format (e.g., 19.99)</li>
                            <li>• Stock quantity must be 0 or greater</li>
                            <li>• Category will be created automatically if it doesn't exist</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>