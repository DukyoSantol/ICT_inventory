<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Personnel Report</title>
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
    <h1>Personnel Report</h1>
    <p>Generated: {{ now()->format('M d, Y h:i A') }}</p>
    <p>Total Personnel: {{ $personnel->count() }}</p>

    <table>
        <thead>
            <tr>
                <th>Employee ID</th>
                <th>Name</th>
                <th>Division</th>
                <th>Position</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Date Hired</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($personnel as $person)
                <tr>
                    <td>{{ $person->employee_id }}</td>
                    <td>{{ $person->full_name }}</td>
                    <td>{{ $person->division }}</td>
                    <td>{{ $person->position }}</td>
                    <td>{{ $person->email }}</td>
                    <td>{{ $person->phone ?? 'N/A' }}</td>
                    <td>{{ $person->date_hired?->format('M d, Y') ?? 'N/A' }}</td>
                    <td>{{ ucfirst($person->status) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
