<!DOCTYPE html>
<html>
<head>
    <title>Student Marksheet</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h3>Student Marksheet Form</h3>
        </div>

        <div class="card-body">

            @if($errors->any())
                <div class="alert alert-danger">
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('marksheet.store') }}" method="POST">
                @csrf

                <label>Student Name</label>
                <input type="text" name="name" class="form-control mb-3" required>

                <label>Roll Number</label>
                <input type="text" name="roll_no" class="form-control mb-3" required>

                <label>Class</label>
                <input type="text" name="class" class="form-control mb-3" required>

                <h5>Enter Subject Marks (Out of 100)</h5>

                @foreach(['gujarati','english','maths','science','computer'] as $subject)
                    <label>{{ ucfirst($subject) }}</label>
                    <input type="number" name="{{ $subject }}"
                        class="form-control mb-3"
                        min="0" max="100" required>
                @endforeach

                <button class="btn btn-success w-100">
                    Generate Marksheet
                </button>
            </form>

        </div>
    </div>
</div>

</body>
</html>