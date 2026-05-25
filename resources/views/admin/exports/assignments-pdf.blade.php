<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Assignments Report</title>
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
    <h1>Assignments Report</h1>
    <p>Generated: {{ now()->format('M d, Y h:i A') }}</p>
    <p>Total Records: {{ $assignments->count() }}</p>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Personnel</th>
                <th>Item</th>
                <th>Type</th>
                <th>Qty</th>
                <th>Date Assigned</th>
                <th>Date Returned</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($assignments as $assignment)
                <tr>
                    <td>{{ $assignment->id }}</td>
                    <td>{{ $assignment->personnel->full_name }}</td>
                    <td>{{ $assignment->item_name }}</td>
                    <td>{{ ucfirst(str_replace('_', ' ', $assignment->item_type)) }}</td>
                    <td>{{ $assignment->quantity }}</td>
                    <td>{{ $assignment->date_assigned->format('M d, Y') }}</td>
                    <td>{{ $assignment->date_returned?->format('M d, Y') ?? 'N/A' }}</td>
                    <td>{{ ucfirst($assignment->status) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
