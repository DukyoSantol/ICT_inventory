<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Inventory Report</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #1e3a5f; color: white; }
        tr:nth-child(even) { background-color: #f2f2f2; }
        h1 { font-size: 18px; margin-bottom: 5px; }
        p { margin-top: 0; color: #666; }
        .badge { display: inline-block; padding: 3px 8px; border-radius: 4px; font-size: 10px; }
        .badge-success { background-color: #28a745; color: white; }
        .badge-primary { background-color: #007bff; color: white; }
        .badge-warning { background-color: #ffc107; color: black; }
        .badge-danger { background-color: #dc3545; color: white; }
    </style>
</head>
<body>
    <h1>ICT Equipment Inventory Report</h1>
    <p>Generated: {{ now()->format('M d, Y h:i A') }}</p>
    <p>Total Items: {{ $equipment->count() }}</p>

    <table>
        <thead>
            <tr>
                <th>Item Code</th>
                <th>Name</th>
                <th>Category</th>
                <th>Type</th>
                <th>Serial No.</th>
                <th>Status</th>
                <th>Acquisition Date</th>
            </tr>
        </thead>
        <tbody>
            @foreach($equipment as $item)
                <tr>
                    <td>{{ $item->item_code }}</td>
                    <td>{{ $item->name }}</td>
                    <td>{{ $item->category->name }}</td>
                    <td>{{ ucfirst($item->equipment_type) }}</td>
                    <td>{{ $item->serial_number ?? 'N/A' }}</td>
                    <td>
                        <span class="badge badge-{{ $item->status === 'available' ? 'success' : ($item->status === 'assigned' ? 'primary' : ($item->status === 'maintenance' ? 'warning' : 'danger')) }}">
                            {{ ucfirst($item->status) }}
                        </span>
                    </td>
                    <td>{{ $item->acquisition_date?->format('M d, Y') ?? 'N/A' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
