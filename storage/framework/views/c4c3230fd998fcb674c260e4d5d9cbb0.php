<?php $__env->startSection('main_content'); ?>
    <h2 class="text-center mb-4">أهلاً بك في معرضنا، اختر الماركة:</h2>
    <div class="row justify-content-center gap-2">
        <?php $__currentLoopData = $brands; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a href="/car/<?php echo e($b); ?>" class="btn btn-outline-primary col-md-2"><?php echo e($b); ?></a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <a href="/car" class="btn btn-dark col-md-2">كل السيارات</a>
    </div>

    <div class="p-5 mb-4 bg-dark text-white rounded-5 shadow-lg text-center">
    <h1 class="display-4 fw-bold">قيادة أحلامك تبدأ من هنا</h1>
    <p class="lead">أكبر تشكيلة سيارات في المملكة بأفضل الأسعار والضمانات</p>
    <hr class="my-4 border-secondary">
    <button class="btn btn-warning btn-lg px-5 fw-bold">استكشف العروض</button>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/slpax/Coding/web/E-commerce-car/resources/views/land_page.blade.php ENDPATH**/ ?>