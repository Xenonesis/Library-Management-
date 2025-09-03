

<?php $__env->startSection('title', 'Add New Book'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header">
    <h1>📖 Add New Book</h1>
    <a href="<?php echo e(route('books.index')); ?>" class="btn btn-secondary">← Back to Books</a>
</div>

<div class="card">
    <form method="POST" action="<?php echo e(route('books.store')); ?>">
        <?php echo csrf_field(); ?>
        
        <div class="form-row">
            <div class="form-group">
                <label for="title">Book Title *</label>
                <input type="text" id="title" name="title" value="<?php echo e(old('title')); ?>" required 
                       placeholder="Enter book title">
            </div>
            
            <div class="form-group">
                <label for="author">Author *</label>
                <input type="text" id="author" name="author" value="<?php echo e(old('author')); ?>" required 
                       placeholder="Enter author name">
            </div>
        </div>
        
        <div class="form-row">
            <div class="form-group">
                <label for="isbn">ISBN *</label>
                <input type="text" id="isbn" name="isbn" value="<?php echo e(old('isbn')); ?>" required 
                       placeholder="978-0-123456-78-9">
            </div>
            
            <div class="form-group">
                <label for="published_year">Published Year *</label>
                <input type="number" id="published_year" name="published_year" 
                       value="<?php echo e(old('published_year')); ?>" required 
                       min="1000" max="<?php echo e(date('Y')); ?>" 
                       placeholder="<?php echo e(date('Y')); ?>">
            </div>
        </div>
        
        <div class="form-group">
            <label for="available_copies">Available Copies *</label>
            <input type="number" id="available_copies" name="available_copies" 
                   value="<?php echo e(old('available_copies', 1)); ?>" required 
                   min="0" max="999" 
                   placeholder="Number of copies available">
        </div>
        
        <div style="display: flex; gap: 1rem; margin-top: 2rem;">
            <button type="submit" class="btn btn-primary">💾 Save Book</button>
            <a href="<?php echo e(route('books.index')); ?>" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>

<div class="card" style="background: #f8f9fa; border: 2px dashed #dee2e6;">
    <h3 style="color: #6c757d; margin-bottom: 1rem;">💡 Tips for Adding Books</h3>
    <ul style="color: #6c757d; margin-left: 1.5rem;">
        <li>Make sure the ISBN is unique and correctly formatted</li>
        <li>Use the full title of the book including subtitles</li>
        <li>Include the author's first and last name</li>
        <li>Set the correct number of available copies for lending</li>
    </ul>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\addy\Downloads\library-management-api\resources\views/books/create.blade.php ENDPATH**/ ?>