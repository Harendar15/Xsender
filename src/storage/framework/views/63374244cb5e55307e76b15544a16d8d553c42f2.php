<?php $__env->startSection('content'); ?>
    
    <?php echo $__env->make($themeManager->view('pricing.section.breadcrumb_banner'), ['title' => $title], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <div class="pt-120">
        <?php echo $__env->make($themeManager->view('sections.plan'), \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    </div>
    <?php echo $__env->make($themeManager->view('sections.blog'), \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make($themeManager->view('layouts.main'), \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/gghmvqpi/gdcs.in/src/resources/views/frontend/themes/denim/pages/pricing.blade.php ENDPATH**/ ?>