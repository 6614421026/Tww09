

<?php $__env->startSection('title', 'Idol List'); ?>
<?php $__env->startSection('nav_title', 'Idol Management'); ?>

<?php $__env->startSection('content'); ?>


<div class="flex items-center justify-between mb-8 animate-fade-in">
    <h1 class="text-3xl font-bold text-pink-400 drop-shadow-sm">
        🎤 รายการนักร้อง
    </h1>

    <a
        href="<?php echo e(route('idols.create')); ?>"
        class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl
               bg-gradient-to-r from-pink-300 to-purple-300
               hover:from-pink-400 hover:to-purple-400
               text-white text-sm font-semibold
               shadow-md hover:shadow-lg
               transform hover:-translate-y-0.5 transition-all duration-300"
    >
        ➕ เพิ่มคนใหม่
    </a>
</div>


<div class="bg-white/80 backdrop-blur
            rounded-2xl shadow-xl border border-pink-100
            overflow-x-auto animate-slide-up">

    <table class="min-w-full">
        <thead>
            <tr class="bg-gradient-to-r from-pink-100 to-purple-100 text-gray-700">
                <th class="px-4 py-3 text-left text-sm font-semibold">คีย์หลัก</th>
                <th class="px-4 py-3 text-left text-sm font-semibold">วง</th>
                <th class="px-4 py-3 text-left text-sm font-semibold">ชื่อ</th>
                <th class="px-4 py-3 text-left text-sm font-semibold">อายุ</th>
                <th class="px-4 py-3 text-left text-sm font-semibold">ตำแแหน่ง</th>
                <th class="px-4 py-3 text-left text-sm font-semibold">เชื้อชาติ</th>
                <th class="px-4 py-3 text-center text-sm font-semibold">จัดการ</th>
            </tr>
        </thead>

        <tbody class="divide-y divide-pink-50">
<?php $__currentLoopData = $idols; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<tr class="hover:bg-pink-50/60 transition-all duration-300 hover:scale-[1.01]">

    <td class="px-4 py-3 text-sm text-gray-700">
        <?php echo e($item->id); ?>

    </td>

    <td class="px-4 py-3 text-sm">
        <?php echo e($item->band?->bnd_name ?? '-'); ?>

    </td>

    <td class="px-4 py-3 text-sm">
        <?php echo e($item->idl_name); ?>

    </td>

    <td class="px-4 py-3 text-sm">
        <?php echo e($item->idl_age); ?>

    </td>

    <td class="px-4 py-3 text-sm text-green-600 font-medium">
        <?php echo e($item->idl_position); ?>

    </td>

    <td class="px-4 py-3 text-sm">
        <?php echo e($item->idl_nation); ?>

    </td>

    <td class="px-4 py-3">
        <div class="flex items-center justify-center gap-2">

            <a href="<?php echo e(route('idols.show', $item->id)); ?>"
               class="px-3 py-1.5 rounded-lg bg-yellow-200 text-yellow-800 text-xs font-semibold shadow">
                Detail
            </a>

            <a href="<?php echo e(route('idols.edit', $item->id)); ?>"
               class="px-3 py-1.5 rounded-lg bg-sky-200 text-sky-800 text-xs font-semibold shadow">
                Edit
            </a>

            <form action="<?php echo e(route('idols.destroy', $item->id)); ?>"
                  method="POST"
                  onsubmit="return confirm('ยืนยันการลบข้อมูลไอดอลคนนี้?');">
                <?php echo csrf_field(); ?>
                <?php echo method_field('DELETE'); ?>

                <button type="submit"
                        class="px-3 py-1.5 rounded-lg bg-rose-200 text-rose-800 text-xs font-semibold shadow">
                    Delete
                </button>
            </form>

        </div>
    </td>

</tr>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            <?php if($idols->isEmpty()): ?>
                <tr>
                    <td colspan="7"
                        class="px-4 py-8 text-center text-sm text-gray-400 italic">
                        ยังไม่มีข้อมูลไอดอลในระบบ 🌸
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>


<style>
@keyframes fade-in {
    from { opacity: 0; }
    to { opacity: 1; }
}
.animate-fade-in {
    animation: fade-in 0.8s ease-out;
}

@keyframes slide-up {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
.animate-slide-up {
    animation: slide-up 0.6s ease-out;
}
</style>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\9024051\ebd-id-w09\resources\views/idols/index.blade.php ENDPATH**/ ?>