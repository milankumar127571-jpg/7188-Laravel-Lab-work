<!DOCTYPE html>
<html>
<head>
    <title>Student Marksheet</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        .marksheet {
            border: 3px solid #222;
            padding: 30px;
            background: white;
        }

        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="marksheet">

        <h2 class="text-center text-primary">
            SCHOOL MARKSHEET
        </h2>

        <hr>

        <h5>Student Name: {{ $student->name }}</h5>
        <h5>Roll Number: {{ $student->roll_no }}</h5>
        <h5>Class: {{ $student->class }}</h5>

        <table class="table table-bordered mt-4">

            <tr class="table-primary">
                <th>Subject</th>
                <th>Maximum Marks</th>
                <th>Obtained Marks</th>
            </tr>

            @foreach(['gujarati','english','maths','science','computer'] as $subject)
                <tr>
                    <td>{{ ucfirst($subject) }}</td>
                    <td>100</td>
                    <td>{{ $student->$subject }}</td>
                </tr>
            @endforeach

            <tr>
                <th>Total</th>
                <th>500</th>
                <th>{{ $total }}</th>
            </tr>

        </table>

        <h5>Percentage: {{ number_format($percentage, 2) }}%</h5>

        <h5>Result:
            <span class="{{ $result == 'PASS' ? 'text-success' : 'text-danger' }}">
                {{ $result }}
            </span>
        </h5>

        <br><br>

        <div class="text-end">
            Principal Signature: ____________
        </div>

    </div>

    <div class="text-center mt-4 no-print">
        <button onclick="window.print()" class="btn btn-primary">
            Print Marksheet
        </button>

        <a href="/marksheet/create" class="btn btn-success">
            Add New Student
        </a>
    </div>

</div>

</body>
</html>