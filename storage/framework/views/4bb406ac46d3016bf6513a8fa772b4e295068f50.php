

<?php $__env->startSection('title', 'Book Returns'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header">
    <h1>📚⬅️ Book Returns</h1>
    <a href="<?php echo e(route('assignments.index')); ?>" class="btn btn-secondary">View All Assignments</a>
</div>

<?php if($activeAssignments->count() > 0): ?>
    <div class="card">
        <h3 style="margin-bottom: 1.5rem; color: #333;">📋 Books Currently On Loan</h3>
        
        <div class="table-container">
            <table class="table">
                <thead>
                    <tr>
                        <th>Book</th>
                        <th>Student</th>
                        <th>Assigned</th>
                        <th>Due Date</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $activeAssignments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $assignment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td>
                            <strong><?php echo e($assignment->book->title); ?></strong><br>
                            <small style="color: #6c757d;">by <?php echo e($assignment->book->author); ?></small><br>
                            <code style="font-size: 0.75rem; color: #6c757d;"><?php echo e($assignment->book->isbn); ?></code>
                        </td>
                        <td>
                            <strong><?php echo e($assignment->student->name); ?></strong><br>
                            <small style="color: #6c757d;"><?php echo e($assignment->student->student_id); ?></small><br>
                            <small style="color: #6c757d;"><?php echo e($assignment->student->email); ?></small>
                        </td>
                        <td><?php echo e(\Carbon\Carbon::parse($assignment->assigned_date)->format('M d, Y')); ?></td>
                        <td>
                            <?php
                                $dueDate = \Carbon\Carbon::parse($assignment->due_date);
                                $isOverdue = $dueDate->isPast();
                                $daysLeft = \Carbon\Carbon::now()->diffInDays($dueDate, false);
                            ?>
                            <?php echo e($dueDate->format('M d, Y')); ?>

                            <br>
                            <?php if($isOverdue): ?>
                                <small style="color: #dc3545; font-weight: bold;">
                                    <?php echo e(abs($daysLeft)); ?> days overdue
                                </small>
                            <?php elseif($daysLeft <= 3): ?>
                                <small style="color: #fd7e14; font-weight: bold;">
                                    <?php echo e($daysLeft); ?> days left
                                </small>
                            <?php else: ?>
                                <small style="color: #28a745;">
                                    <?php echo e($daysLeft); ?> days left
                                </small>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if($isOverdue): ?>
                                <span class="badge badge-danger">Overdue</span>
                            <?php elseif($daysLeft <= 3): ?>
                                <span class="badge badge-warning">Due Soon</span>
                            <?php else: ?>
                                <span class="badge badge-success">Active</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <form method="POST" action="<?php echo e(route('returns.store')); ?>" style="display: inline;">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="assignment_id" value="<?php echo e($assignment->id); ?>">
                                <button type="submit" class="btn btn-success btn-sm" 
                                        onclick="return confirm('Mark this book as returned?')">
                                    ✅ Mark Returned
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <div class="card" style="background: #f8f9fa;">
        <h4 style="color: #333; margin-bottom: 1rem;">📊 Current Loan Summary</h4>
        <?php
            $totalActive = $activeAssignments->count();
            $overdue = $activeAssignments->filter(function($assignment) {
                return \Carbon\Carbon::parse($assignment->due_date)->isPast();
            })->count();
            $dueSoon = $activeAssignments->filter(function($assignment) {
                $dueDate = \Carbon\Carbon::parse($assignment->due_date);
                $daysLeft = \Carbon\Carbon::now()->diffInDays($dueDate, false);
                return $daysLeft >= 0 && $daysLeft <= 3;
            })->count();
        ?>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; text-align: center;">
            <div>
                <div style="font-size: 1.5rem; font-weight: bold; color: #667eea;"><?php echo e($totalActive); ?></div>
                <div style="color: #6c757d;">Total Active Loans</div>
            </div>
            <div>
                <div style="font-size: 1.5rem; font-weight: bold; color: #dc3545;"><?php echo e($overdue); ?></div>
                <div style="color: #6c757d;">Overdue Books</div>
            </div>
            <div>
                <div style="font-size: 1.5rem; font-weight: bold; color: #fd7e14;"><?php echo e($dueSoon); ?></div>
                <div style="color: #6c757d;">Due Within 3 Days</div>
            </div>
        </div>
        
        <?php if($overdue > 0): ?>
            <div style="margin-top: 1.5rem; padding: 1rem; background-color: #f8d7da; border-radius: 8px; border: 1px solid #f5c6cb;">
                <strong style="color: #721c24;">⚠️ Attention:</strong>
                <span style="color: #721c24;">You have <?php echo e($overdue); ?> overdue book(s). Please follow up with students to ensure timely returns.</span>
            </div>
        <?php endif; ?>
    </div>
<?php else: ?>
    <div class="card">
        <div class="empty-state">
            <div class="icon">✅</div>
            <h3>No Active Book Loans</h3>
            <p>Great! All books have been returned or no books are currently assigned.</p>
            <div style="display: flex; gap: 1rem; justify-content: center; margin-top: 1rem;">
                <a href="<?php echo e(route('assignments.create')); ?>" class="btn btn-primary">Assign a Book</a>
                <a href="<?php echo e(route('assignments.index')); ?>" class="btn btn-secondary">View All Assignments</a>
            </div>
        </div>
    </div>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script>
    // Auto-refresh every 30 seconds to keep status current
    setTimeout(function() {
        window.location.reload();
    }, 30000);
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\addy\Downloads\library-management-api\resources\views/returns/index.blade.php ENDPATH**/ ?>