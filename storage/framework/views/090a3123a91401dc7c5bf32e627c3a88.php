<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'Alumni Management System'); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body>
    <div class="container">
        <nav class="navbar">
            <div style="font-weight:700;">Alumni Management</div>
            <div class="nav-links">
                <?php if(auth()->guard()->check()): ?>
                    <a class="nav-link <?php echo e(request()->routeIs('dashboard') ? 'active' : ''); ?>" href="<?php echo e(route('dashboard')); ?>">Dashboard</a>
                    <a class="nav-link <?php echo e(request()->routeIs('alumni.index') ? 'active' : ''); ?>" href="<?php echo e(route('alumni.index')); ?>">View Records</a>
                    <?php if(auth()->user()->isAdmin()): ?>
                        <a class="nav-link <?php echo e(request()->routeIs('alumni.create') ? 'active' : ''); ?>" href="<?php echo e(route('alumni.create')); ?>">Add Record</a>
                    <?php endif; ?>
                    <a class="nav-link <?php echo e(request()->routeIs('about') ? 'active' : ''); ?>" href="<?php echo e(route('about')); ?>">About</a>
                    <span class="nav-link" style="color:#666; cursor:default;">
                        <?php echo e(auth()->user()->name); ?> (<?php echo e(ucfirst(auth()->user()->role)); ?>)
                    </span>
                    <form method="POST" action="<?php echo e(route('logout')); ?>" style="display:inline;">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="nav-link" style="background:none;border:none;cursor:pointer;font-family:inherit;font-size:inherit;color:#dc2626;font-weight:600;">Logout</button>
                    </form>
                <?php else: ?>
                    <a class="nav-link <?php echo e(request()->routeIs('login') ? 'active' : ''); ?>" href="<?php echo e(route('login')); ?>">Login</a>
                    <a class="nav-link <?php echo e(request()->routeIs('register') ? 'active' : ''); ?>" href="<?php echo e(route('register')); ?>">Register</a>
                <?php endif; ?>
            </div>
        </nav>

        <?php echo $__env->yieldContent('content'); ?>

        <footer class="footer">
            <p>&copy; 2026 Alumni Management System. All rights reserved.</p>
        </footer>
    </div>
</body>
</html>
<?php /**PATH D:\Renz folder\renzlaravel\varroncrud\resources\views/layouts/app.blade.php ENDPATH**/ ?>