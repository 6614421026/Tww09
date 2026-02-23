

<?php $__env->startSection('title', 'Idol Detail'); ?>
<?php $__env->startSection('nav_title', 'Idol Management'); ?>

<?php $__env->startSection('content'); ?>

<div class="max-w-3xl mx-auto my-12 animate-fade-in">

    
    <div class="flex items-center justify-between mb-8">
        <h2 class="text-3xl font-bold text-purple-400 drop-shadow-sm">
            🎤 Idol Detail
        </h2>

        <a
            href="<?php echo e(route('idols.index')); ?>"
            class="px-5 py-2 rounded-xl text-xs font-semibold text-white
                   bg-gradient-to-r from-gray-400 to-gray-500
                   hover:from-gray-500 hover:to-gray-600
                   shadow hover:shadow-md
                   transition-all duration-300"
        >
            ← Back
        </a>
    </div>

    
    <div
        class="bg-white/80 backdrop-blur
               rounded-2xl shadow-xl
               border border-purple-100
               px-8 py-6
               animate-slide-up"
    >
        <dl class="divide-y divide-purple-100">

            
            <div class="py-4 flex items-start gap-6">
                <dt class="w-1/3 text-sm font-medium text-gray-500">
                    คีย์หลัก
                </dt>
                <dd class="text-sm text-gray-800 font-semibold">
                    <?php echo e($idol->id); ?>

                </dd>
            </div>

            
            <div class="py-4 flex items-start gap-6">
                <dt class="w-1/3 text-sm font-medium text-gray-500">
                    ชื่อวง
                </dt>
                <dd class="text-sm text-gray-800">
                    <?php echo e($idol->band?->bnd_name); ?>

                </dd>
            </div>

            
            <div class="py-4 flex items-start gap-6">
                <dt class="w-1/3 text-sm font-medium text-gray-500">
                    ชื่อ
                </dt>
                <dd class="text-sm text-gray-800 font-semibold">
                    <?php echo e($idol->idl_name); ?>

                </dd>
            </div>

            
            <div class="py-4 flex items-start gap-6">
                <dt class="w-1/3 text-sm font-medium text-gray-500">
                    อายุ
                </dt>
                <dd class="text-sm text-gray-800">
                    <?php echo e($idol->idl_age); ?> ปี
                </dd>
            </div>

            
            <div class="py-4 flex items-start gap-6">
                <dt class="w-1/3 text-sm font-medium text-gray-500">
                    ตำแหน่ง
                </dt>
                <dd class="text-sm text-green-600 font-semibold">
                    <?php echo e($idol->idl_position); ?>

                </dd>
            </div>

            
            <div class="py-4 flex items-start gap-6">
                <dt class="w-1/3 text-sm font-medium text-gray-500">
                    เชื้อชาติ
                </dt>
                <dd class="text-sm text-gray-800">
                    <?php echo e($idol->idl_nation); ?>

                </dd>
            </div>

        </dl>
    </div>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\9024051\ebd-id-w09\resources\views/idols/show.blade.php ENDPATH**/ ?>