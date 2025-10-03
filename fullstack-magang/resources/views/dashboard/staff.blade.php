<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Dashboard</title>
    <style>
        /* Menyusun tombol Edit dan Delete secara horizontal di dalam daftar */
        ul {
            list-style-type: none;
            padding: 0;
            margin: 0;
        }

        ul li {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            padding: 10px;
            background-color: #f9f9f9;
            border-radius: 5px;
        }

        /* Tombol Edit */
        .edit-button {
            background-color: #4CAF50;
            color: white;
            padding: 8px 20px;
            font-size: 16px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-align: center;
        }

        .edit-button:hover {
            background-color: #45a049;
        }

        /* Tombol Delete */
        .delete-button {
            background-color: red;
            color: white;
            padding: 8px 20px;
            font-size: 16px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .delete-button:hover {
            background-color: darkred;
        }

        /* Menata kontainer utama */
        .container {
            display: flex;
            justify-content: space-between;
            padding: 30px;
            gap: 20px; /* Membuat ruang antar kolom */
        }

        /* Formulir untuk input */
        .form-section,
        .info-section {
            background-color: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            width: 48%; /* Membagi dua kolom */
        }

        .form-section label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }

        .form-section input {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }

        .button {
            padding: 10px 20px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            width: 100%;
        }

        .button:hover {
            background-color: #45a049;
        }

        .info-section h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        /* Mengatur tampilan list */
        .info-section ul li {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }

        .info-section ul li div {
            flex: 1;
        }

        /* Responsif */
        @media (max-width: 768px) {
            .container {
                flex-direction: column;
                align-items: center;
            }

            .form-section,
            .info-section {
                width: 100%;
            }
        }
    </style>
</head>

<body>

    <h1>Welcome to the Staff Dashboard</h1>
    <p class="text-center">This is the staff section of the dashboard.</p>

    <div class="container">
        <!-- Form Section -->
        <div class="form-section">
            <h2>Create Production Plan</h2>
            <form action="{{ route('production.plan.store') }}" method="POST">
                @csrf
                <label for="plan_name">Plan Name:</label>
                <input type="text" id="plan_name" name="plan_name" required><br>

                <label for="production_date">Production Date:</label>
                <input type="date" id="production_date" name="production_date" required><br>

                <button type="submit" class="button">Create Production Plan</button>
            </form>
        </div>

        <!-- Info Section -->
        <div class="info-section">
            <h2>Production Plans</h2>
            @if(isset($productionPlans) && $productionPlans->isNotEmpty())
                <ul>
                    @foreach($productionPlans as $plan)
                        <li>
                            <div>
                                <p>{{ $plan->name }} - Status: {{ $plan->status }}</p>
                                <p>Production Date: {{ $plan->production_date }}</p>
                            </div>
                            <div>
                                <a href="{{ route('production.plan.edit', $plan->id) }}" class="edit-button">Edit</a>
                                <form action="{{ route('production.plan.delete', $plan->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="delete-button" onclick="return confirm('Are you sure you want to delete this production plan?')">Delete</button>
                                </form>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @else
                <p>No production plans available.</p>
            @endif
        </div>
    </div>

</body>

</html>
