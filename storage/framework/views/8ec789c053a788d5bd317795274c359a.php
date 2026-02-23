<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title'); ?></title>
            <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />


        <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>


</head>
<body>
    <div>
        <div>
            <?php echo $__env->yieldContent('banner'); ?>
        </div>
        <div>
            <?php echo $__env->yieldContent('content'); ?>
        </div>
    </div>
   
</body>
</html><?php /**PATH D:\9024051\ebd-id-w09\resources\views/layouts/app.blade.php ENDPATH**/ ?>