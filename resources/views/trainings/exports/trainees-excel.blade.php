<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $training->name }} Trainees Export</title>
</head>
<body>
    <table border="1">
        <tr>
            <th colspan="5">Training Trainees Export</th>
        </tr>
        <tr>
            <td><strong>Training</strong></td>
            <td colspan="4">{{ $training->name }}</td>
        </tr>
        <tr>
            <td><strong>Category</strong></td>
            <td colspan="4">{{ $training->category?->name }}</td>
        </tr>
        <tr>
            <td><strong>Dates</strong></td>
            <td colspan="4">{{ $training->start_date }} to {{ $training->end_date }}</td>
        </tr>
        <tr>
            <td><strong>Status</strong></td>
            <td colspan="4">{{ ucfirst($training->status) }}</td>
        </tr>
        <tr>
            <td><strong>Total trainees</strong></td>
            <td colspan="4">{{ $training->trainees->count() }}</td>
        </tr>
    </table>

    <br>

    <table border="1">
        <thead>
            <tr>
                <th>No.</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Profession</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($training->trainees as $trainee)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $trainee->name }}</td>
                    <td>{{ $trainee->email }}</td>
                    <td>{{ $trainee->phone_number }}</td>
                    <td>{{ $trainee->profession?->name }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">No trainees registered for this training.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
