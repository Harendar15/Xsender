<?php $__env->startSection('panel'); ?>

<main class="main-body">
    <div class="container-fluid px-0 main-content">
      <div class="page-header">
        <div class="page-header-left">
            <h2><?php echo e($title); ?></h2>
            <div class="breadcrumb-wrapper">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="<?php echo e(route("admin.dashboard")); ?>"><?php echo e(translate("Dashboard")); ?></a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page"> <?php echo e($title); ?> </li>
                    </ol>
                </nav>
            </div>
        </div>
      </div>

      <div class="pill-tab mb-4">
        <ul class="nav" role="tablist">
            <li class="nav-item" role="presentation">
                <a class="nav-link <?php echo e(request()->routeis('admin.gateway.email.index') ? 'active' : ''); ?>" href="<?php echo e(route("admin.gateway.email.index")); ?>" role="tab" <?php echo e(request()->routeis('admin.gateway.email.index') ? "aria-selected='true'" : "aria-selected='false' tabindex='-1'"); ?>>
                <i class="ri-mail-line"></i> <?php echo e(translate("Email Gateways")); ?> </a>
            </li>
            <li class="nav-item" role="presentation">
                <a class="nav-link <?php echo e(request()->routeis('admin.gateway.sms.api.index') ? 'active' : ''); ?>" href="<?php echo e(route("admin.gateway.sms.api.index")); ?>" role="tab" <?php echo e(request()->routeis('admin.gateway.sms.api.index') ? "aria-selected='true'" : "aria-selected='false' tabindex='-1'"); ?>>
                <i class="ri-message-2-line"></i> <?php echo e(translate("SMS API Gateway")); ?> </a>
            </li>
            <li class="nav-item" role="presentation">
                <a class="nav-link <?php echo e(request()->routeis('admin.gateway.sms.android.index') ? 'active' : ''); ?>" href="<?php echo e(route("admin.gateway.sms.android.index")); ?>" role="tab" <?php echo e(request()->routeis('admin.gateway.sms.android.index') ? "aria-selected='true'" : "aria-selected='false' tabindex='-1'"); ?> >
                    <i class="ri-android-line"></i> <?php echo e(translate("Android Session")); ?> </a>
            </li>
            <li class="nav-item" role="presentation">
                <a class="nav-link <?php echo e(request()->routeis('admin.gateway.whatsapp.cloud.api.index') ? 'active' : ''); ?>" href="<?php echo e(route("admin.gateway.whatsapp.cloud.api.index")); ?>" role="tab" <?php echo e(request()->routeis('admin.gateway.whatsapp.cloud.api.index') ? "aria-selected='true'" : "aria-selected='false' tabindex='-1'"); ?>>
                <i class="ri-whatsapp-line"></i> <?php echo e(translate("Whatsapp Cloud API")); ?> </a>
            </li>

            <li class="nav-item" role="presentation">
                <a class="nav-link <?php echo e(request()->routeis('admin.gateway.whatsapp.device.index') ? 'active' : ''); ?>" href="<?php echo e(route("admin.gateway.whatsapp.device.index")); ?>" role="tab" <?php echo e(request()->routeis('admin.gateway.whatsapp.device.index') ? "aria-selected='true'" : "aria-selected='false' tabindex='-1'"); ?>>
                <i class="ri-whatsapp-line"></i> <?php echo e(translate("Whatsapp Node Device")); ?> </a>
            </li>
        </ul>
      </div>
      
      <div class="tab-content">
        <?php echo $__env->yieldContent('tab-content'); ?>
      </div>
    </div>
</main>

<?php $__env->stopSection(); ?>
<?php $__env->startSection("modal"); ?>
    <?php echo $__env->yieldContent('modal'); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/gghmvqpi/gdcs.in/src/resources/views/admin/gateway/index.blade.php ENDPATH**/ ?>