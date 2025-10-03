<x-app-layout>
    <div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
        <!-- Header Section -->
        <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
            <h2 class="text-xl font-semibold text-gray-800">Welcome, Manager</h2>
            <p class="mt-4 text-gray-600">This is the PPIC module. You can create and manage production plans here.</p>
        </div>

        <!-- Rencana Produksi Form -->
        <div class="mt-6 bg-white overflow-hidden shadow-xl sm:rounded-lg">
            <h3 class="text-lg font-medium text-gray-900">Create Production Plan</h3>
            <form action="{{ route('production.plan.store') }}" method="POST" class="mt-4">
                @csrf
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="plan_name" class="block text-sm font-medium text-gray-700">Production Plan Name</label>
                        <input type="text" id="plan_name" name="plan_name" class="mt-1 block w-full" required>
                    </div>
                    <div>
                        <label for="production_date" class="block text-sm font-medium text-gray-700">Production Date</label>
                        <input type="date" id="production_date" name="production_date" class="mt-1 block w-full" required>
                    </div>
                </div>
                <button type="submit" class="mt-4 px-6 py-2 bg-blue-600 text-white rounded-md">Add Production Plan</button>
            </form>
        </div>

        <!-- Tabel Rencana Produksi -->
        <div class="mt-6 bg-white overflow-hidden shadow-xl sm:rounded-lg">
            <h3 class="text-lg font-medium text-gray-900">Production Plans</h3>
            <table class="min-w-full mt-4 table-auto">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-4 py-2 text-left">Plan Name</th>
                        <th class="px-4 py-2 text-left">Production Date</th>
                        <th class="px-4 py-2 text-left">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Looping untuk menampilkan data rencana produksi -->
                    @foreach($productionPlans as $plan)
                        <tr>
                            <td class="px-4 py-2">{{ $plan->name }}</td>
                            <td class="px-4 py-2">{{ $plan->production_date }}</td>
                            <td class="px-4 py-2">{{ $plan->status }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
