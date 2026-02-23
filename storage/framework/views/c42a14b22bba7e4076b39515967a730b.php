

<?php $__env->startSection('title', 'Add Idol'); ?>
<?php $__env->startSection('nav_title', 'Idol Management'); ?>

<?php $__env->startSection('content'); ?>

<div class="max-w-3xl mx-auto my-12 animate-fade-in">

    <h2 class="text-3xl font-bold mb-8 text-pink-400 drop-shadow-sm">
        ➕ เพิ่มข้อมูลไอดอล
    </h2>

    <div
        class="bg-white/80 backdrop-blur
               shadow-xl rounded-2xl
               border border-pink-100
               px-8 py-8
               animate-slide-up"
    >
        <form action="<?php echo e(route('idols.store')); ?>" method="POST">
            <?php echo csrf_field(); ?>

            
            <div class="mb-5">
                <label class="block text-sm font-semibold text-gray-600 mb-2">
                    วง
                </label>

                <select
                    name="idl_bnd_id"
                    class="w-full rounded-xl border border-pink-200 px-4 py-2 text-sm
                           <?php $__errorArgs = ['idl_bnd_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-400 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                >
                    <option value="">-- เลือกวง --</option>
                    <?php $__currentLoopData = $bands; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $band): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($band->id); ?>"
                            <?php if(old('idl_bnd_id') == $band->id): echo 'selected'; endif; ?>>
                            <?php echo e($band->bnd_name); ?>

                        </option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>

                <?php $__errorArgs = ['idl_bnd_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <p class="text-red-400 text-xs mt-1"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            
            <div class="mb-5">
                <label class="block text-sm font-semibold text-gray-600 mb-2">
                    ชื่อไอดอล
                </label>

                <input
                    type="text"
                    name="idl_name"
                    value="<?php echo e(old('idl_name')); ?>"
                    placeholder="ชื่อไอดอล"
                    class="w-full rounded-xl border border-pink-200 px-4 py-2 text-sm
                           <?php $__errorArgs = ['idl_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-400 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                >

                <?php $__errorArgs = ['idl_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <p class="text-red-400 text-xs mt-1"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            
            <div class="mb-5">
                <label class="block text-sm font-semibold text-gray-600 mb-2">
                    อายุ
                </label>

                <input
                    type="number"
                    name="idl_age"
                    value="<?php echo e(old('idl_age')); ?>"
                    placeholder="อายุ"
                    class="w-full rounded-xl border border-pink-200 px-4 py-2 text-sm
                           <?php $__errorArgs = ['idl_age'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-400 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                >

                <?php $__errorArgs = ['idl_age'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <p class="text-red-400 text-xs mt-1"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            
            <div class="mb-5">
                <label class="block text-sm font-semibold text-gray-600 mb-2">
                    ตำแหน่ง
                </label>

                <input
                    type="text"
                    name="idl_position"
                    value="<?php echo e(old('idl_position')); ?>"
                    placeholder="ตำแหน่ง"
                    class="w-full rounded-xl border border-pink-200 px-4 py-2 text-sm
                           <?php $__errorArgs = ['idl_position'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-400 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                >

                <?php $__errorArgs = ['idl_position'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <p class="text-red-400 text-xs mt-1"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            
            <div class="mb-8">
                <label class="block text-sm font-semibold text-gray-600 mb-2">
                    เชื้อชาติ
                </label>

                <input
                    type="text"
                    name="idl_nation"
                    value="<?php echo e(old('idl_nation')); ?>"
                    placeholder="เชื้อชาติ"
                    class="w-full rounded-xl border border-pink-200 px-4 py-2 text-sm
                           <?php $__errorArgs = ['idl_nation'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-400 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                >

                <?php $__errorArgs = ['idl_nation'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <p class="text-red-400 text-xs mt-1"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            
            <div class="flex items-center justify-between">
                <a href="<?php echo e(route('idols.index')); ?>"
                   class="px-5 py-2 rounded-xl text-sm font-semibold
                          bg-gray-400 hover:bg-gray-500
                          text-white transition">
                    ← Back
                </a>

                <button type="submit"
                        class="px-6 py-2 rounded-xl text-sm font-semibold
                               bg-pink-400 hover:bg-pink-500
                               text-white transition">
                    ✔ Submit
                </button>
            </div>

        </form>
    </div>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\9024051\ebd-id-w09\resources\views/idols/create.blade.php ENDPATH**/ ?>