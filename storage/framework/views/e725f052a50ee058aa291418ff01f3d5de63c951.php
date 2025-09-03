

<?php $__env->startSection('title', 'Books Management'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header">
    <h1>📚 Books Management</h1>
    <a href="<?php echo e(route('books.create')); ?>" class="btn btn-primary">+ Add New Book</a>
</div>

<?php if($books->count() > 0): ?>
    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Author</th>
                    <th>ISBN</th>
                    <th>Year</th>
                    <th>Available Copies</th>
                    <th>Added Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $books; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $book): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td><strong><?php echo e($book->title); ?></strong></td>
                    <td><?php echo e($book->author); ?></td>
                    <td><code><?php echo e($book->isbn); ?></code></td>
                    <td><?php echo e($book->published_year); ?></td>
                    <td>
                        <span class="badge <?php echo e($book->available_copies > 0 ? 'badge-success' : 'badge-danger'); ?>">
                            <?php echo e($book->available_copies); ?> copies
                        </span>
                    </td>
                    <td><?php echo e($book->created_at->format('M d, Y')); ?></td>
                    <td class="actions">
                        <a href="<?php echo e(route('books.edit', $book->id)); ?>" class="btn btn-secondary btn-sm">Edit</a>
                        <form method="POST" action="<?php echo e(route('books.destroy', $book->id)); ?>" style="display: inline;" 
                              onsubmit="return confirm('Are you sure you want to delete this book?')">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>
<?php else: ?>
    <div class="card">
        <div class="empty-state">
            <div class="icon">📚</div>
            <h3>No Books Yet</h3>
            <p>Start building your library by adding your first book!</p>
            <a href="<?php echo e(route('books.create')); ?>" class="btn btn-primary" style="margin-top: 1rem;">Add First Book</a>
        </div>
    </div>
<?php endif; ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\addy\Downloads\library-management-api\resources\views/books/index.blade.php ENDPATH**/ ?>