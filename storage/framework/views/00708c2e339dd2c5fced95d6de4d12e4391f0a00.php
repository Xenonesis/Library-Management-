

<?php $__env->startSection('title', 'Book Assignments'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header">
    <h1>📋 Book Assignments</h1>
    <a href="<?php echo e(route('assignments.create')); ?>" class="btn btn-primary">+ Assign Book</a>
</div>

<?php if($assignments->count() > 0): ?>
    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th>Book</th>
                    <th>Student</th>
                    <th>Assigned Date</th>
                    <th>Due Date</th>
                    <th>Status</th>
                    <th>Days</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $assignments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $assignment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td>
                        <strong><?php echo e($assignment->book->title); ?></strong><br>
                        <small style="color: #6c757d;">by <?php echo e($assignment->book->author); ?></small>
                    </td>
                    <td>
                        <strong><?php echo e($assignment->student->name); ?></strong><br>
                        <small style="color: #6c757d;"><?php echo e($assignment->student->student_id); ?></small>
                    </td>
                    <td><?php echo e(\Carbon\Carbon::parse($assignment->assigned_date)->format('M d, Y')); ?></td>
                    <td><?php echo e(\Carbon\Carbon::parse($assignment->due_date)->format('M d, Y')); ?></td>
                    <td>
                        <?php if($assignment->returned_date): ?>
                            <span class="badge badge-success">
                                Returned <?php echo e(\Carbon\Carbon::parse($assignment->returned_date)->format('M d')); ?>

                            </span>
                        <?php else: ?>
                            <?php
                                $dueDate = \Carbon\Carbon::parse($assignment->due_date);
                                $isOverdue = $dueDate->isPast();
                            ?>
                            <?php if($isOverdue): ?>
                                <span class="badge badge-danger">Overdue</span>
                            <?php else: ?>
                                <span class="badge badge-warning">Active</span>
                            <?php endif; ?>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if($assignment->returned_date): ?>
                            <?php
                                $assignedDate = \Carbon\Carbon::parse($assignment->assigned_date);
                                $returnedDate = \Carbon\Carbon::parse($assignment->returned_date);
                                $daysHeld = $assignedDate->diffInDays($returnedDate);
                            ?>
                            <small style="color: #28a745;"><?php echo e($daysHeld); ?> days held</small>
                        <?php else: ?>
                            <?php
                                $dueDate = \Carbon\Carbon::parse($assignment->due_date);
                                $today = \Carbon\Carbon::now();
                                $daysLeft = $today->diffInDays($dueDate, false);
                            ?>
                            <?php if($daysLeft < 0): ?>
                                <small style="color: #dc3545; font-weight: bold;"><?php echo e(abs($daysLeft)); ?> days overdue</small>
                            <?php elseif($daysLeft <= 3): ?>
                                <small style="color: #fd7e14; font-weight: bold;"><?php echo e($daysLeft); ?> days left</small>
                            <?php else: ?>
                                <small style="color: #6c757d;"><?php echo e($daysLeft); ?> days left</small>
                            <?php endif; ?>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>
    
    <div class="card" style="background: #f8f9fa;">
        <h4 style="color: #333; margin-bottom: 1rem;">📊 Assignment Statistics</h4>
        <?php
            $activeAssignments = $assignments->whereNull('returned_date')->count();
            $completedAssignments = $assignments->whereNotNull('returned_date')->count();
            $overdueAssignments = $assignments->whereNull('returned_date')->filter(function($assignment) {
                return \Carbon\Carbon::parse($assignment->due_date)->isPast();
            })->count();
        ?>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; text-align: center;">
            <div>
                <div style="font-size: 1.5rem; font-weight: bold; color: #ffc107;"><?php echo e($activeAssignments); ?></div>
                <div style="color: #6c757d;">Active Assignments</div>
            </div>
            <div>
                <div style="font-size: 1.5rem; font-weight: bold; color: #28a745;"><?php echo e($completedAssignments); ?></div>
                <div style="color: #6c757d;">Completed Returns</div>
            </div>
            <div>
                <div style="font-size: 1.5rem; font-weight: bold; color: #dc3545;"><?php echo e($overdueAssignments); ?></div>
                <div style="color: #6c757d;">Overdue Books</div>
            </div>
        </div>
    </div>
<?php else: ?>
    <div class="card">
        <div class="empty-state">
            <div class="icon">📋</div>
            <h3>No Book Assignments Yet</h3>
            <p>Start lending books to students by creating your first assignment!</p>
            <a href="<?php echo e(route('assignments.create')); ?>" class="btn btn-primary" style="margin-top: 1rem;">Create First Assignment</a>
        </div>
    </div>
<?php endif; ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\addy\Downloads\library-management-api\resources\views/assignments/index.blade.php ENDPATH**/ ?>