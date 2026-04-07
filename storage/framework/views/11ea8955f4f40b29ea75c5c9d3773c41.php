<?php $__env->startSection('title', 'About - Alumni Management'); ?>

<?php $__env->startSection('content'); ?>
<div class="card">
    <h1>About Alumni Management System</h1>
    <p class="subtext">This is the Alumni Management System with authentication and role-based access control.</p>
    <p class="subtext">Features:</p>
    <ul>
        <li>User Registration and Login Laravel Breeze</li>
        <li>Role-Based Access Control Admin & User</li>
        <li>Create records Admin only</li>
        <li>Read records All authenticated users</li>
        <li>Update details Admin only</li>
        <li>Delete records Admin only</li>
    </ul>

    <div style="margin-top: 20px;">
        <h2 style="font-size: 1.3rem; margin-bottom: 10px;">Role Permissions</h2>
        <table style="width:100%; border-collapse:collapse;">
            <thead>
                <tr style="border-bottom: 2px solid #000;">
                    <th style="text-align:left; padding:10px;">Action</th>
                    <th style="text-align:center; padding:10px;">Admin</th>
                    <th style="text-align:center; padding:10px;">User</th>
                </tr>
            </thead>
            <tbody>
                <tr style="border-bottom:1px solid #ddd;">
                    <td style="padding:10px;">View Records</td>
                    <td style="text-align:center; padding:10px; color:green;">Yes</td>
                    <td style="text-align:center; padding:10px; color:green;">Yes</td>
                </tr>
                <tr style="border-bottom:1px solid #ddd;">
                    <td style="padding:10px;">Create Records</td>
                    <td style="text-align:center; padding:10px; color:green;">Yes</td>
                    <td style="text-align:center; padding:10px; color:red;">No</td>
                </tr>
                <tr style="border-bottom:1px solid #ddd;">
                    <td style="padding:10px;">Edit Records</td>
                    <td style="text-align:center; padding:10px; color:green;">Yes</td>
                    <td style="text-align:center; padding:10px; color:red;">No</td>
                </tr>
                <tr style="border-bottom:1px solid #ddd;">
                    <td style="padding:10px;">Delete Records</td>
                    <td style="text-align:center; padding:10px; color:green;">Yes</td>
                    <td style="text-align:center; padding:10px; color:red;">No</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Renz folder\renzlaravel\varroncrud\resources\views/about.blade.php ENDPATH**/ ?>