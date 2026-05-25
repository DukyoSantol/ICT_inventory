<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ICT Equipment Master List - 2026</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body { background-color: #f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 30px 0; margin-bottom: 30px; }
        .header h1 { font-size: 28px; font-weight: bold; }
        .header p { margin: 5px 0 0 0; opacity: 0.9; }
        table { font-size: 11px; }
        th { background-color: #667eea !important; color: white !important; }
        .footer { text-align: center; margin-top: 30px; padding: 20px; color: #666; font-size: 12px; }
    </style>
</head>
<body>
    <div class="header">
        <div class="container">
            <h1><i class="fas fa-desktop"></i> MINES AND GEOSCIENCES BUREAU - XI</h1>
            <p>ICT Equipment Master List - As of 2026</p>
        </div>
    </div>

    <div class="container-fluid">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Article</th>
                    <th>Expense Classification</th>
                    <th>Serial Number</th>
                    <th>Unit Classification</th>
                    <th>Brand/Model</th>
                    <th>Mains Specifications</th>
                    <th>Acquisition Cost</th>
                    <th>Acquisition Date</th>
                    <th>Property No.</th>
                    <th>Remarks</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($equipment as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $item->article ?: '-' }}</td>
                    <td>{{ $item->expense_classification ?: '-' }}</td>
                    <td>{{ $item->serial_number ?: '-' }}</td>
                    <td>{{ $item->unit_classification ?: '-' }}</td>
                    <td>{{ $item->brand }} {{ $item->model }}</td>
                    <td>{{ Str::limit($item->mains_specifications, 40) ?: '-' }}</td>
                    <td class="text-right">₱{{ $item->acquisition_cost ? number_format($item->acquisition_cost, 2) : '-' }}</td>
                    <td>{{ $item->acquisition_date ? $item->acquisition_date->format('Y-m-d') : '-' }}</td>
                    <td>{{ $item->property_number ?: '-' }}</td>
                    <td>{{ Str::limit($item->notes, 30) ?: '-' }}</td>
                    <td>
                        @if($item->status == 'available')
                            <span style="padding: 3px 8px; border-radius: 3px; font-size: 11px; background-color: #28a745; color: white;">
                        @elseif($item->status == 'assigned')
                            <span style="padding: 3px 8px; border-radius: 3px; font-size: 11px; background-color: #007bff; color: white;">
                        @elseif($item->status == 'maintenance')
                            <span style="padding: 3px 8px; border-radius: 3px; font-size: 11px; background-color: #ffc107; color: white;">
                        @else
                            <span style="padding: 3px 8px; border-radius: 3px; font-size: 11px; background-color: #dc3545; color: white;">
                        @endif
                            {{ ucfirst($item->status) }}
                        </span>
                    </td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="11" class="text-right"><strong>Total Items:</strong></td>
                    <td><strong>{{ $equipment->count() }} items</strong></td>
                </tr>
            </tfoot>
        </table>
    </div>

    <div class="footer">
        <p>Generated on {{ now()->format('F d, Y h:i A') }} | ICT Inventory System 2026</p>
    </div>
</body>
</html>
