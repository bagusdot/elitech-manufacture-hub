<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Production Plan</title>
    <!-- CSS untuk Styling -->
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            margin: 0;
            padding: 20px;
        }

        .container {
            background-color: white;
            width: 50%;
            margin: auto;
            padding: 30px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }

        h1 {
            text-align: center;
            color: #333;
        }

        label {
            font-size: 1rem;
            margin-bottom: 8px;
            display: block;
            color: #333;
        }

        input[type="text"], input[type="date"] {
            width: 100%;
            padding: 12px;
            margin: 8px 0 20px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
        }

        button {
            background-color: #4CAF50;
            color: white;
            padding: 12px;
            width: 100%;
            border: none;
            border-radius: 5px;
            font-size: 1.1rem;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        button:hover {
            background-color: #45a049;
        }
    </style>
</head>

<body>

    <div class="container">
        <h1>Edit Production Plan</h1>

        <!-- Form untuk mengedit rencana produksi -->
        <form action="{{ route('production.plan.update', $plan->id) }}" method="POST">
            @csrf
            @method('PUT') <!-- Method spoofing untuk PUT -->

            <div>
                <label for="plan_name">Plan Name:</label>
                <input type="text" id="plan_name" name="plan_name" value="{{ $plan->name }}" required>
            </div>

            <div>
                <label for="production_date">Production Date:</label>
                <input type="date" id="production_date" name="production_date" value="{{ $plan->production_date }}" required>
            </div>

            <button type="submit">Update Production Plan</button>
        </form>
    </div>

</body>

</html>
