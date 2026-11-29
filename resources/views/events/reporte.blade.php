<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $title }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; margin: 20px; }
        h1 { text-align: center; color: #2c3e50; }
        .date { text-align: right; font-size: 11px; margin-bottom: 15px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #000; padding: 6px; text-align: center; }
        th { background: #f2f2f2; }
        .total { text-align: right; font-weight: bold; margin-top: 15px; }
    </style>
</head>
<body>
<h1>{{ $title }}</h1>
<p class="date">Generated on: {{ $date }}</p>

<table>
    <thead>
    <tr>
        <th>ID</th>
        <th>Event</th>
        <th>Description</th>
        <th>Start Date</th>
        <th>Location</th>
        <th>Attendees</th>
        <th>Status</th>
    </tr>
    </thead>
    <tbody>
    @foreach($events as $event)
    <tr>
        <td>{{ $event->id }}</td>
        <td>{{ $event->name }}</td>
        <td>{{ $event->description }}</td>
        <td>{{ \Carbon\Carbon::parse($event->start_date)->format('Y-m-d') }}</td>
        <td>{{ $event->location }}</td>
        <td>{{ $event->registration_count }}</td>
        <td>{{ $event->status ? 'Active' : 'Inactive' }}</td>
    </tr>
    @endforeach
    </tbody>
</table>

<p class="total">Total Events: {{ $events->count() }}</p>
</body>
</html>
