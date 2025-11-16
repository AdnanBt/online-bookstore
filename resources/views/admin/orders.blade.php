<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Manage Orders') }}
        </h2>
        <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Manage customer orders and status</p>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <!-- Success Message -->
                    @if(session('success'))
                        <div class="mb-6 bg-green-100 dark:bg-green-900 border border-green-400 dark:border-green-700 text-green-700 dark:text-green-300 px-4 py-3 rounded-lg">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if($orders->count() > 0)
                        <div class="space-y-6">
                            @foreach($orders as $order)
                            <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-6 hover:shadow-md transition-shadow">
                                <!-- Order Header -->
                                <div class="flex flex-col lg:flex-row lg:justify-between lg:items-start mb-4">
                                    <div class="mb-4 lg:mb-0">
                                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Order #{{ $order->id }}</h3>
                                        <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">
                                            Customer: <span class="font-medium">{{ $order->user->name ?? 'Unknown User' }}</span>
                                        </p>
                                        <p class="text-sm text-gray-600 dark:text-gray-400">
                                            Email: <span class="font-medium">{{ $order->user->email ?? 'N/A' }}</span>
                                        </p>
                                        <p class="text-sm text-gray-600 dark:text-gray-400">
                                            Date: {{ $order->created_at->format('M d, Y H:i') }}
                                        </p>
                                    </div>
                                    <div class="text-left lg:text-right">
                                        <!-- Calculate total amount if column doesn't exist -->
                                        @php
                                            $totalAmount = 0;
                                            if($order->orderItems) {
                                                foreach($order->orderItems as $item) {
                                                    $totalAmount += $item->price * $item->quantity;
                                                }
                                            }
                                        @endphp
                                        <p class="text-xl font-bold text-green-600 dark:text-green-400">
                                            ${{ number_format($totalAmount, 2) }}
                                        </p>
                                        
                                        <!-- FIXED: Status badge with proper parentheses -->
                                        @php
                                            $statusClasses = match($order->status) {
                                                'completed' => 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200',
                                                'processing' => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200',
                                                'cancelled' => 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200',
                                                default => 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200'
                                            };
                                        @endphp
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $statusClasses }}">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                    </div>
                                </div>

                                <!-- Order Items -->
                                <div class="border-t border-gray-200 dark:border-gray-700 pt-4 mt-4">
                                    <h4 class="font-medium text-gray-900 dark:text-white mb-3">Order Items:</h4>
                                    <div class="space-y-2">
                                        @if($order->orderItems && $order->orderItems->count() > 0)
                                            @foreach($order->orderItems as $item)
                                            <div class="flex justify-between items-center text-sm py-2 px-3 bg-gray-50 dark:bg-gray-700 rounded">
                                                <div>
                                                    <span class="font-medium text-gray-900 dark:text-white">{{ $item->book->title ?? 'Unknown Book' }}</span>
                                                    <span class="text-gray-500 dark:text-gray-400 ml-2">(x{{ $item->quantity }})</span>
                                                </div>
                                                <span class="font-semibold text-green-600 dark:text-green-400">
                                                    ${{ number_format(($item->price ?? 0) * $item->quantity, 2) }}
                                                </span>
                                            </div>
                                            @endforeach
                                        @else
                                            <p class="text-sm text-gray-500 dark:text-gray-400 py-2">No items found in this order</p>
                                        @endif
                                    </div>
                                </div>

                                <!-- Order Actions -->
                                <div class="border-t border-gray-200 dark:border-gray-700 pt-4 mt-4">
                                    <div class="flex flex-wrap gap-2">
                                        <!-- Status Update Buttons -->
                                        <form action="{{ route('admin.orders.update-status', $order) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <input type="hidden" name="status" value="pending">
                                            <button type="submit" class="text-xs bg-blue-500 hover:bg-blue-600 text-white px-3 py-2 rounded transition-colors {{ $order->status == 'pending' ? 'opacity-50 cursor-not-allowed' : '' }}" {{ $order->status == 'pending' ? 'disabled' : '' }}>
                                                Mark Pending
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.orders.update-status', $order) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <input type="hidden" name="status" value="processing">
                                            <button type="submit" class="text-xs bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-2 rounded transition-colors {{ $order->status == 'processing' ? 'opacity-50 cursor-not-allowed' : '' }}" {{ $order->status == 'processing' ? 'disabled' : '' }}>
                                                Mark Processing
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.orders.update-status', $order) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <input type="hidden" name="status" value="completed">
                                            <button type="submit" class="text-xs bg-green-500 hover:bg-green-600 text-white px-3 py-2 rounded transition-colors {{ $order->status == 'completed' ? 'opacity-50 cursor-not-allowed' : '' }}" {{ $order->status == 'completed' ? 'disabled' : '' }}>
                                                Mark Completed
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.orders.update-status', $order) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <input type="hidden" name="status" value="cancelled">
                                            <button type="submit" class="text-xs bg-red-500 hover:bg-red-600 text-white px-3 py-2 rounded transition-colors {{ $order->status == 'cancelled' ? 'opacity-50 cursor-not-allowed' : '' }}" {{ $order->status == 'cancelled' ? 'disabled' : '' }}>
                                                Cancel Order
                                            </button>
                                        </form>
                                        
                                        <!-- Delete Order -->
                                        <form action="{{ route('admin.orders.delete', $order) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="text-xs bg-red-700 hover:bg-red-800 text-white px-3 py-2 rounded transition-colors"
                                                    onclick="return confirm('Are you sure you want to delete Order #{{ $order->id }}? This action cannot be undone.')">
                                                Delete Order
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-12">
                            <i class="fas fa-shopping-cart text-gray-400 dark:text-gray-500 text-5xl mb-4"></i>
                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">No Orders Found</h3>
                            <p class="text-gray-500 dark:text-gray-400">There are no orders to display at the moment.</p>
                        </div>
                    @endif

                    <!-- Back Button -->
                    <div class="mt-8 pt-6 border-t border-gray-200 dark:border-gray-700">
                        <x-secondary-button onclick="location.href='{{ route('admin.dashboard') }}'">
                            <i class="fas fa-arrow-left mr-2"></i>Back to Dashboard
                        </x-secondary-button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>