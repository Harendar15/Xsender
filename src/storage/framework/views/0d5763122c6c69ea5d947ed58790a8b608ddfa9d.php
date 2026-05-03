<?php $__env->startSection('content'); ?>
<div class="error">
    <div class="container-fluid px-5 h-100">
        <div class="row justify-content-center h-100">
            <div class="col-xl-8 h-100">
                <div class="error_background">
                    <div class="error_container">
                            <div class="error_text">
                                <?php echo e(translate('500')); ?>

                            </div>
                            <h2><?php echo e(translate('Oops!')); ?></h2>
                            <p><?php echo e(translate('Something went wrong')); ?>

                            </p>

                            <a class="i-btn btn--primary btn--lg add-user mt-5" href="<?php echo e(route(request()->route()->getName())); ?>">
                                <i class="bi bi-arrow-clockwise fs-28"></i>
                                <?php echo e(translate('Reload')); ?>

                            </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/gghmvqpi/gdcs.in/src/resources/views/errors/500.blade.php ENDPATH**/ ?>