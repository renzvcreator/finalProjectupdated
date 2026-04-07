<?php $__env->startSection('title', 'Login - Alumni Management'); ?>

<?php $__env->startSection('content'); ?>
<div class="card" style="max-width: 500px; margin: 60px auto;">
    <h1 style="font-size: 2rem;">Login</h1>
    <p class="subtext">Sign in to access the Alumni Management System.</p>

    <?php if(session('status')): ?>
        <div class="alert"><?php echo e(session('status')); ?></div>
    <?php endif; ?>

    <?php if($errors->any()): ?>
        <div class="alert" style="background:#fee2e2;color:#991b1b;">
            <ul style="margin:0;padding-left:18px;">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST" action="<?php echo e(route('login')); ?>">
        <?php echo csrf_field(); ?>
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" name="email" id="email" value="<?php echo e(old('email')); ?>" required autofocus>
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" name="password" id="password" required>
        </div>
        <div style="margin-bottom: 20px;">
            <label style="display:flex; align-items:center; gap:8px; cursor:pointer;">
                <input type="checkbox" name="remember" style="width:auto;">
                <span>Remember me</span>
            </label>
        </div>
        <button type="submit" class="btn">Log In</button>
    </form>

    <p style="margin-top: 20px; text-align: center;">
        Don't have an account? <a href="<?php echo e(route('register')); ?>" style="color:#ff0000; font-weight:600;">Register here</a>
    </p>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Renz folder\renzlaravel\varroncrud\resources\views/auth/login.blade.php ENDPATH**/ ?>