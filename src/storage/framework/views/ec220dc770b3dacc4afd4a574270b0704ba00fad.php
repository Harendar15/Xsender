<?php $__env->startSection('panel'); ?>

    <main class="main-body">
        <div class="container-fluid px-0 main-content">
            <div class="page-header">
                <div class="page-header-left">
                    <h2><?php echo e(k2t($title)); ?></h2>
                    <div class="breadcrumb-wrapper">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="<?php echo e(route("admin.dashboard")); ?>"><?php echo e(translate("Dashboard")); ?></a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page"> <?php echo e(k2t($title)); ?> </li>
                        </ol>
                    </nav>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-body pt-0">
                    <form action="<?php echo e(route("admin.system.setting.store")); ?>" method="POST" enctype="multipart/form-data" class="settingsForm">
                        <?php echo csrf_field(); ?>
                        <div class="form-element">
                            <div class="row gy-4">
                                <div class="col-xxl-2 col-xl-3">
                                    <h5 class="form-element-title"><?php echo e(translate("Webhook Settings")); ?></h5>
                                    </div>
                                    <div class="col-xxl-8 col-xl-9">
                                    <div class="row gy-4">
                                        <div class="col-md-6">
                                            <div class="form-inner">
                                            <label for="meta-app-id" class="form-label"> <?php echo e(translate("Meta App ID")); ?><small class="text-danger">*</small></label>
                                            <input type="text" 
                                                id="meta-app-id" 
                                                name="site_settings[<?php echo e(\App\Enums\SettingKey::META_APP_ID->value); ?>]" 
                                                class="form-control" 
                                                placeholder="<?php echo e(translate('Enter your meta app ID')); ?>" 
                                                aria-label="<?php echo e(translate('Meta App ID')); ?>" 
                                                value="<?php echo e(site_settings(\App\Enums\SettingKey::META_APP_ID->value)); ?>"/>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-inner">
                                            <label for="meta-app-secret" class="form-label"> <?php echo e(translate("Meta App Secret")); ?><small class="text-danger">*</small></label>
                                            <input type="text" 
                                                id="meta-app-secret" 
                                                name="site_settings[<?php echo e(\App\Enums\SettingKey::META_APP_SECRET->value); ?>]" 
                                                class="form-control" 
                                                placeholder="<?php echo e(translate('Enter your meta app secret')); ?>" 
                                                aria-label="<?php echo e(translate('Meta App Secret')); ?>" 
                                                value="<?php echo e(site_settings(\App\Enums\SettingKey::META_APP_SECRET->value)); ?>"/>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-element">
                            <div class="row gy-4">
                                <div class="col-xxl-2 col-xl-3">
                                    <h5 class="form-element-title"><?php echo e(translate("Webhook Settings")); ?></h5>
                                    </div>
                                    <div class="col-xxl-8 col-xl-9">
                                    <div class="row gy-4">
                                        <div class="col-md-6">
                                            <div class="form-inner">
                                                <label for="callback_url" class="form-label"> <?php echo e(translate("Callback URL")); ?> <small class="text-danger">*</small></label>
                                                <div class="input-group">
                                                    <input disabled type="text" id="callback_url" class="form-control" value="<?php echo e(route('webhook')); ?>"/>
                                                    <span id="reset-primary-color" class="input-group-text copy-text pointer"> <i class="ri-file-copy-line"></i> </span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-inner">
                                                <label for="webhook_verify_token" class="form-label "> <?php echo e(translate("Verify Token")); ?> <small class="text-danger">*</small></label>
                                                <div class="input-group">
                                                <input type="text" id="webhook_verify_token" class="form-control verify_token" value="<?php echo e(site_settings("webhook_verify_token")); ?>" name="site_settings[webhook_verify_token]"/>
                                                <span id="reset-primary-color" class="input-group-text generate-token pointer"> <i class="ri-restart-line"></i> </span>
                                                <span id="reset-primary-color" class="input-group-text copy-text pointer"> <i class="ri-file-copy-line"></i> </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-xxl-10">
                                <div class="form-action justify-content-end">
                                    <button type="reset" class="i-btn btn--danger outline btn--md"> <?php echo e(translate("Reset")); ?> </button>
                                    <button type="submit" class="i-btn btn--primary btn--md"> <?php echo e(translate("Save")); ?> </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>
<?php $__env->stopSection(); ?>

<?php $__env->startPush("script-push"); ?>
  <script>
    "use strict";
    $(document).ready(function() {

        $('.copy-text').click(function() {

            var message = "Text copied!";
            copy_text($(this), message);
        });
    });
  </script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('admin.layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/gghmvqpi/gdcs.in/src/resources/views/admin/setting/meta_configurations.blade.php ENDPATH**/ ?>