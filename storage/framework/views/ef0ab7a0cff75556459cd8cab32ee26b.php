

<?php $__env->startSection('title', 'Edit Idol'); ?>

<?php $__env->startSection('content'); ?>

<div class="max-w-3xl mx-auto my-12 animate-fade-in">

    <h2 class="text-3xl font-bold text-center mb-8 text-sky-400 drop-shadow-sm">
        ✏️ แก้ไขข้อมูลไอดอล
    </h2>

    <div
        class="bg-white/80 backdrop-blur
               shadow-xl rounded-2xl
               border border-sky-100
               px-8 py-8
               animate-slide-up"
    >
        <form action="<?php echo e(route('idols.update', $idol->id)); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>

            
            <div class="mb-5">
                <label class="block text-sm font-semibold text-gray-600 mb-2">
                    วง
                </label>

                <select
                    name="idl_bnd_id"
                    class="w-full rounded-xl border border-sky-200
                           px-4 py-2 text-sm
                           <?php $__errorArgs = ['idl_bnd_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> border-red-400 <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                >
                    <?php $__currentLoopData = $bands; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $band): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($band->id); ?>"
                            <?php if(old('idl_bnd_id', $idol->idl_bnd_id) == $band->id): echo 'selected'; endif; ?>>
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
                    ชื่อ
                </label>

                <input
                    type="text"
                    name="idl_name"
                    value="<?php echo e(old('idl_name', $idol->idl_name)); ?>"
                    class="w-full rounded-xl border border-sky-200 px-4 py-2 text-sm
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
                    value="<?php echo e(old('idl_age', $idol->idl_age)); ?>"
                    class="w-full rounded-xl border border-sky-200 px-4 py-2 text-sm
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
                    value="<?php echo e(old('idl_position', $idol->idl_position)); ?>"
                    class="w-full rounded-xl border border-sky-200 px-4 py-2 text-sm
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
                    value="<?php echo e(old('idl_nation', $idol->idl_nation)); ?>"
                    class="w-full rounded-xl border border-sky-200 px-4 py-2 text-sm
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

            
            <div class="flex justify-between items-center">
                <a href="<?php echo e(route('idols.index')); ?>"
                   class="px-5 py-2 rounded-xl text-sm font-semibold
                          bg-gray-400 hover:bg-gray-500
                          text-white transition">
                    ← Back
                </a>

                <button type="submit"
                        class="px-6 py-2 rounded-xl text-sm font-semibold
                               bg-sky-400 hover:bg-sky-500
                               text-white transition">
                    💾 Save
                </button>
            </div>

        </form>
    </div>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\9024051\ebd-id-w09\resources\views/idols/edit.blade.php ENDPATH**/ ?>