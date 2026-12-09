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

            <?php if($errors->any()): ?>
                <div class="alert alert-danger">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <p><?php echo e($error); ?></p>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php endif; ?>

            <form action="<?php echo e(route('marksheet.store')); ?>" method="POST">
                <?php echo csrf_field(); ?>

                <label>Student Name</label>
                <input type="text" name="name" class="form-control mb-3" required>

                <label>Roll Number</label>
                <input type="text" name="roll_no" class="form-control mb-3" required>

                <label>Class</label>
                <input type="text" name="class" class="form-control mb-3" required>

                <h5>Enter Subject Marks (Out of 100)</h5>

                <?php $__currentLoopData = ['gujarati','english','maths','science','computer']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $subject): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <label><?php echo e(ucfirst($subject)); ?></label>
                    <input type="number" name="<?php echo e($subject); ?>"
                        class="form-control mb-3"
                        min="0" max="100" required>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                <button class="btn btn-success w-100">
                    Generate Marksheet
                </button>
            </form>

        </div>
    </div>
</div>

</body>
</html><?php /**PATH C:\laragon\www\Marksheet-design\resources\views/marksheet/create.blade.php ENDPATH**/ ?>