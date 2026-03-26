<p>Hello {{ $trainee->name }},</p>

<p>Your registration for the training below has been received successfully.</p>

<p>
    <strong>Training:</strong> {{ $training->name }}<br>
    <strong>Category:</strong> {{ $training->category?->name }}<br>
    <strong>Start Date:</strong> {{ $training->start_date }}<br>
    <strong>End Date:</strong> {{ $training->end_date }}
</p>

<p>We will contact you using {{ $trainee->email }} or {{ $trainee->phone_number }} if any additional details are needed.</p>

<p>Regards,<br>{{ config('app.name') }}</p>
