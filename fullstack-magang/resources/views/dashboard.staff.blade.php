<x-app-layout>
    <div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
        <!-- Header Section -->
        <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
            <h2 class="text-xl font-semibold text-gray-800">Welcome, Staff</h2>
            <p class="mt-4 text-gray-600">This is the Production module. You can manage production orders and update their status.</p>
        </div>

        <!-- Tabel Order Produksi -->
        <div class="mt-6 bg-white overflow-hidden shadow-xl sm:rounded-lg">
            <h3 class="text-lg font-medium text-gray-900">Production Orders</h3>
            <table class="min-w-full mt-4 table-auto">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-4 py-2 text-left">Order ID</th>
                        <th class="px-4 py-2 text-left">Product</th>
                        <th class="px-4 py-2 text-left">Quantity</th>
                        <th class="px-4 py-2 text-left">Status</th>
                        <th class="px-4 py-2 text-left">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                        <tr>
                            <td class="px-4 py-2">{{ $order->id }}</td>
                            <td class="px-4 py-2">{{ $order->product }}</td>
                            <td class="px-4 py-2">{{ $order->quantity }}</td>
                            <td class="px-4 py-2">{{ $order->status }}</td>
                            <td class="px-4 py-2">
                                <form action="{{ route('production.update.status', $order->id) }}" method="POST">
                                    @csrf
                                    <select name="status" class="border border-gray-300 rounded-md">
                                        <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="in_progress" {{ $order->status == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                                        <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Completed</option>
                                    </select>
                                    <button type="submit" class="ml-2 px-4 py-2 bg-blue-600 text-white rounded-md">Update</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
