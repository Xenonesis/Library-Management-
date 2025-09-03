

<?php $__env->startSection('title', 'Students Management'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header">
    <h1>🎓 Students Management</h1>
    <a href="<?php echo e(route('students.create')); ?>" class="btn btn-primary">+ Register New Student</a>
</div>

<?php if($students->count() > 0): ?>
    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Student ID</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Registered Date</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $student): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td><strong><?php echo e($student->name); ?></strong></td>
                    <td><code><?php echo e($student->student_id); ?></code></td>
                    <td><?php echo e($student->email); ?></td>
                    <td><?php echo e($student->phone ?: 'N/A'); ?></td>
                    <td><?php echo e($student->created_at->format('M d, Y')); ?></td>
                    <td>
                        <?php
                            $activeBooks = \App\Models\BookAssignment::where('student_id', $student->id)->whereNull('returned_date')->count();
                        ?>
                        <?php if($activeBooks > 0): ?>
                            <span class="badge badge-warning"><?php echo e($activeBooks); ?> book(s) borrowed</span>
                        <?php else: ?>
                            <span class="badge badge-success">Available</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>
<?php else: ?>
    <div class="card">
        <div class="empty-state">
            <div class="icon">🎓</div>
            <h3>No Students Registered</h3>
            <p>Start by registering your first student to enable book lending!</p>
            <a href="<?php echo e(route('students.create')); ?>" class="btn btn-primary" style="margin-top: 1rem;">Register First Student</a>
        </div>
    </div>
<?php endif; ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\addy\Downloads\library-management-api\resources\views/students/index.blade.php ENDPATH**/ ?>