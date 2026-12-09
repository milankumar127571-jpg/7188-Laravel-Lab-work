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

        <h5>Student Name: <?php echo e($student->name); ?></h5>
        <h5>Roll Number: <?php echo e($student->roll_no); ?></h5>
        <h5>Class: <?php echo e($student->class); ?></h5>

        <table class="table table-bordered mt-4">

            <tr class="table-primary">
                <th>Subject</th>
                <th>Maximum Marks</th>
                <th>Obtained Marks</th>
            </tr>

            <?php $__currentLoopData = ['gujarati','english','maths','science','computer']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $subject): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td><?php echo e(ucfirst($subject)); ?></td>
                    <td>100</td>
                    <td><?php echo e($student->$subject); ?></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            <tr>
                <th>Total</th>
                <th>500</th>
                <th><?php echo e($total); ?></th>
            </tr>

        </table>

        <h5>Percentage: <?php echo e(number_format($percentage, 2)); ?>%</h5>

        <h5>Result:
            <span class="<?php echo e($result == 'PASS' ? 'text-success' : 'text-danger'); ?>">
                <?php echo e($result); ?>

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
</html><?php /**PATH C:\laragon\www\Marksheet-design\resources\views/marksheet/show.blade.php ENDPATH**/ ?>