<?php $__env->startSection('content'); ?>
    <?php echo $__env->make($themeManager->view('service.section.breadcrumb_banner'), ['title' => $title], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->make($themeManager->view('service.section.overview'), \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make($themeManager->view('layouts.main'), \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/gghmvqpi/gdcs.in/src/resources/views/frontend/themes/denim/pages/service.blade.php ENDPATH**/ ?>