<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Supplies Report</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #1e3a5f; color: white; }
        tr:nth-child(even) { background-color: #f2f2f2; }
        h1 { font-size: 18px; margin-bottom: 5px; }
        p { margin-top: 0; color: #666; }
    </style>
</head>
<body>
    <h1>Office Supplies Report</h1>
    <p>Generated: {{ now()->format('M d, Y h:i A') }}</p>
    <p>Total Items: {{ $supplies->count() }}</p>

    <table>
        <thead>
            <tr>
                <th>Item Code</th>
                <th>Name</th>
                <th>Category</th>
                <th>Unit</th>
                <th>Available Stock</th>
                <th>Min Stock</th>
                <th>Unit Cost</th>
                <th>Total Value</th>
            </tr>
        </thead>
        <tbody>
            @foreach($supplies as $supply)
                <tr>
                    <td>{{ $supply->item_code }}</td>
                    <td>{{ $supply->name }}</td>
                    <td>{{ $supply->category->name }}</td>
                    <td>{{ $supply->unit }}</td>
                    <td>{{ $supply->available_stock }}</td>
                    <td>{{ $supply->minimum_stock }}</td>
                    <td>₱{{ number_format($supply->unit_cost ?? 0, 2) }}</td>
                    <td>₱{{ number_format($supply->total_value ?? 0, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
