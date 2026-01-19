<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Prescription PDF</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; padding: 20px; }
        .header { font-size: 22px; font-weight: bold; }
        .section-title { font-size: 18px; margin-top: 20px; }
        .box { border: 1px solid #000; padding: 10px; margin-top: 5px; }
    </style>
</head>

<body>

<h2 class="header">Prescription</h2>

<p><strong>Doctor:</strong> Dr. {{ $doctor->name }}</p>
<p><strong>Patient:</strong> {{ $patient->name }}</p>
<p><strong>Date:</strong> {{ now()->format('d M Y') }}</p>

<hr>

<h3 class="section-title">Care to be Taken</h3>
<div class="box">
    {{ $prescription->care_to_be_taken }}
</div>

<h3 class="section-title">Medicines</h3>
<div class="box">
    {{ $prescription->medicines ?? '—' }}
</div>

</body>
</html>
