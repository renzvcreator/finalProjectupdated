<?php $__env->startSection('title', 'Alumni Management System'); ?>

<?php $__env->startSection('content'); ?>
<div class="hero">
    <h1>Welcome to Alumni Management System</h1>
    <p>Manage alumni records efficiently. Please login or register to get started.</p>
    <div>
        <a class="btn" href="<?php echo e(route('login')); ?>">Login</a>
        <a class="btn btn-secondary" href="<?php echo e(route('register')); ?>">Register</a>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Renz folder\renzlaravel\varroncrud\resources\views/welcome.blade.php ENDPATH**/ ?>