<!DOCTYPE html>
<html>
<head>
    <title>Employee Management</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f4f4f4;
        }
        h2 {
            color: #333;
        }
        a {
            background-color: #007bff;
            color: white;
            padding: 10px 15px;
            text-decoration: none;
            border-radius: 5px;
            display: inline-block;
            margin-bottom: 20px;
        }
        a:hover {
            background-color: #0056b3;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #007bff;
            color: white;
        }
        tr:hover {
            background-color: #f9f9f9;
        }
        .action-btn {
            padding: 5px 10px;
            margin: 0 5px;
            text-decoration: none;
            border-radius: 3px;
            display: inline-block;
        }
        .edit-btn {
            background-color: #28a745;
            color: white;
        }
        .edit-btn:hover {
            background-color: #218838;
        }
        .delete-btn {
            background-color: #dc3545;
            color: white;
            border: none;
            padding: 5px 10px;
            border-radius: 3px;
            cursor: pointer;
        }
        .delete-btn:hover {
            background-color: #c82333;
        }
        .delete-form {
            display: inline;
        }
    </style>
</head>
<body>
    <h2>Employee List</h2>

    <a href="<?php echo e(route('employees.create')); ?>">+ Add Employee</a>

    <?php if($employees->count() > 0): ?>
    <table border="1" cellpadding="10">
        <tr>
            <th>ID</th>
            <th>Full Name</th>
            <th>Email</th>
            <th>Position</th>
            <th>Salary</th>
            <th>Action</th>
        </tr>

        <?php $__currentLoopData = $employees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $employee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <tr>
            <td><?php echo e($employee->id); ?></td>
            <td><?php echo e($employee->first_name); ?> <?php echo e($employee->last_name); ?></td>
            <td><?php echo e($employee->email); ?></td>
            <td><?php echo e($employee->position); ?></td>
            <td>$<?php echo e(number_format($employee->salary, 2)); ?></td>
            <td>
                <a href="<?php echo e(route('employees.edit', $employee)); ?>" class="action-btn edit-btn">Edit</a>

                <form action="<?php echo e(route('employees.destroy', $employee)); ?>" method="POST" class="delete-form" onsubmit="return confirm('Are you sure?');">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('DELETE'); ?>
                    <button type="submit" class="delete-btn">Delete</button>
                </form>
            </td>
        </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </table>
    <?php else: ?>
        <p>No employees found. <a href="<?php echo e(route('employees.create')); ?>">Create one</a></p>
    <?php endif; ?>
</body>
</html>
<?php /**PATH /home/jonas67/ian/resources/views/employees/index.blade.php ENDPATH**/ ?>