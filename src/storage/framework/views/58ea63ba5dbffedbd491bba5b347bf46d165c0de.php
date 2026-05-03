<?php $__env->startPush("style-include"); ?>
<link rel="stylesheet" href="<?php echo e(asset('assets/theme/admin/css/dashboard.css')); ?>">
<?php $__env->stopPush(); ?>
<?php $__env->startSection("panel"); ?>
  
  <main class="main-body">
    <div class="container-fluid px-0 main-content">
      <div class="page-header">
        <h2><?php echo e($title); ?></h2>
      </div>
      <div class="row g-4">
        <div class="col-12">
          <div class="row g-4">
            <div class="col-xxl-10 order-lg-1 order-xxl-0">
              <div class="row g-4">
                
                <div class="col-xxl-4 col-xl-4 col-lg-6 col-md-6">
                  <div class="card feature-card border-0 shadow-sm h-100">
                      <div class="card-header bg-transparent border-0 pb-2 px-3 pt-3">
                          <div class="d-flex gap-3 justify-content-between align-items-center w-100">
                              <div class="card-header-left">
                                  <h4 class="card-title mb-0 fw-semibold fs-6"><?php echo e(translate("SMS Statistics")); ?></h4>
                              </div>
                              <div class="card-header-right">
                                  <span class="fs-4">
                                      <i class="ri-message-2-line"></i>
                                  </span>
                              </div>
                          </div>
                      </div>
                      <div class="card-body pt-1 px-3 pb-3">
                          <div class="row g-2">
                              
                              <div class="col-6">
                                  <a href="<?php echo e(route('admin.communication.sms.index')); ?>" target="_blank" class="text-decoration-none">
                                      <div class="feature-status feature-status-primary p-3 rounded-3 border position-relative overflow-hidden">
                                          <div class="d-flex justify-content-start mb-2">
                                              <span class="feature-icon d-inline-flex align-items-center justify-content-center rounded-2 shadow-sm">
                                                  <i class="ri-message-2-line"></i>
                                              </span>
                                          </div>
                                          <div class="text-center">
                                              <p class="feature-status-count fs-4 fw-bold mb-1 lh-1">
                                                  <?php echo e(formatNumber($logs['sms']['all'])); ?>

                                              </p>
                                              <p class="mb-0 fw-medium text-uppercase">
                                                  <?php echo e(translate("Total")); ?>

                                              </p>
                                          </div>
                                          <div class="new-tab-icon position-absolute">
                                              <i class="ri-external-link-line"></i>
                                          </div>
                                      </div>
                                  </a>
                              </div>
                              
                              <div class="col-6">
                                  <a href="<?php echo e(route('admin.communication.sms.index')); ?>?status=<?php echo e(\App\Enums\System\CommunicationStatusEnum::DELIVERED->value); ?>" target="_blank" class="text-decoration-none">
                                      <div class="feature-status feature-status-success p-3 rounded-3 border position-relative overflow-hidden">
                                          <div class="d-flex justify-content-start mb-2">
                                              <span class="feature-icon d-inline-flex align-items-center justify-content-center rounded-2 shadow-sm">
                                                  <i class="ri-check-double-line"></i>
                                              </span>
                                          </div>
                                          <div class="text-center">
                                              <p class="feature-status-count fs-4 fw-bold mb-1 lh-1">
                                                  <?php echo e(formatNumber($logs['sms']['success'])); ?>

                                              </p>
                                              <p class="mb-0 fw-medium text-uppercase">
                                                  <?php echo e(translate("Success")); ?>

                                              </p>
                                          </div>
                                          <div class="new-tab-icon position-absolute">
                                              <i class="ri-external-link-line"></i>
                                          </div>
                                      </div>
                                  </a>
                              </div>
                              
                              <div class="col-6">
                                  <a href="<?php echo e(route('admin.communication.sms.index')); ?>?status=<?php echo e(\App\Enums\System\CommunicationStatusEnum::PENDING->value); ?>" target="_blank" class="text-decoration-none">
                                      <div class="feature-status feature-status-warning p-3 rounded-3 border position-relative overflow-hidden">
                                          <div class="d-flex justify-content-start mb-2">
                                              <span class="feature-icon d-inline-flex align-items-center justify-content-center rounded-2 shadow-sm">
                                                  <i class="ri-hourglass-fill"></i>
                                              </span>
                                          </div>
                                          <div class="text-center">
                                              <p class="feature-status-count fs-4 fw-bold mb-1 lh-1">
                                                  <?php echo e(formatNumber($logs['sms']['pending'])); ?>

                                              </p>
                                              <p class="mb-0 fw-medium text-uppercase">
                                                  <?php echo e(translate("Pending")); ?>

                                              </p>
                                          </div>
                                          <div class="new-tab-icon position-absolute">
                                              <i class="ri-external-link-line"></i>
                                          </div>
                                      </div>
                                  </a>
                              </div>
                              
                              <div class="col-6">
                                  <a href="<?php echo e(route('admin.communication.sms.index')); ?>?status=<?php echo e(\App\Enums\System\CommunicationStatusEnum::FAIL->value); ?>" target="_blank" class="text-decoration-none">
                                      <div class="feature-status feature-status-danger p-3 rounded-3 border position-relative overflow-hidden">
                                          <div class="d-flex justify-content-start mb-2">
                                              <span class="feature-icon d-inline-flex align-items-center justify-content-center rounded-2 shadow-sm">
                                                  <i class="ri-mail-close-line"></i>
                                              </span>
                                          </div>
                                          <div class="text-center">
                                              <p class="feature-status-count fs-4 fw-bold mb-1 lh-1">
                                                  <?php echo e(formatNumber($logs['sms']['failed'])); ?>

                                              </p>
                                              <p class="mb-0 fw-medium text-uppercase">
                                                  <?php echo e(translate("Failed")); ?>

                                              </p>
                                          </div>
                                          <div class="new-tab-icon position-absolute">
                                              <i class="ri-external-link-line"></i>
                                          </div>
                                      </div>
                                  </a>
                              </div>
                          </div>
                      </div>
                  </div>
                </div>

                <div class="col-xxl-4 col-xl-4 col-lg-6 col-md-6">
                    <div class="card feature-card border-0 shadow-sm h-100">
                        <div class="card-header bg-transparent border-0 pb-2 px-3 pt-3">
                            <div class="d-flex gap-3 justify-content-between align-items-center w-100">
                                <div class="card-header-left">
                                    <h4 class="card-title mb-0 fw-semibold fs-6"><?php echo e(translate("Email Statistics")); ?></h4>
                                </div>
                                <div class="card-header-right">
                                    <span class="fs-4">
                                        <i class="ri-mail-line text-danger"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="card-body pt-1 px-3 pb-3">
                            <div class="row g-2">
                                
                                <div class="col-6">
                                    <a href="<?php echo e(route('admin.communication.email.index')); ?>" target="_blank" class="text-decoration-none">
                                        <div class="feature-status feature-status-primary p-3 rounded-3 border position-relative overflow-hidden">
                                            <div class="d-flex justify-content-start mb-2">
                                                <span class="feature-icon d-inline-flex align-items-center justify-content-center rounded-2 shadow-sm">
                                                    <i class="ri-mail-line"></i>
                                                </span>
                                            </div>
                                            <div class="text-center">
                                                <p class="feature-status-count fs-4 fw-bold mb-1 lh-1">
                                                    <?php echo e(formatNumber($logs['email']['all'])); ?>

                                                </p>
                                                <p class="mb-0 fw-medium text-uppercase">
                                                    <?php echo e(translate("Total")); ?>

                                                </p>
                                            </div>
                                            <div class="new-tab-icon position-absolute">
                                                <i class="ri-external-link-line"></i>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                                
                                <div class="col-6">
                                    <a href="<?php echo e(route('admin.communication.email.index')); ?>?status=<?php echo e(\App\Enums\System\CommunicationStatusEnum::DELIVERED->value); ?>" target="_blank" class="text-decoration-none">
                                        <div class="feature-status feature-status-success p-3 rounded-3 border position-relative overflow-hidden">
                                            <div class="d-flex justify-content-start mb-2">
                                                <span class="feature-icon d-inline-flex align-items-center justify-content-center rounded-2 shadow-sm">
                                                    <i class="ri-check-double-line"></i>
                                                </span>
                                            </div>
                                            <div class="text-center">
                                                <p class="feature-status-count fs-4 fw-bold mb-1 lh-1">
                                                    <?php echo e(formatNumber($logs['email']['success'])); ?>

                                                </p>
                                                <p class="mb-0 fw-medium text-uppercase">
                                                    <?php echo e(translate("Success")); ?>

                                                </p>
                                            </div>
                                            <div class="new-tab-icon position-absolute">
                                                <i class="ri-external-link-line"></i>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                                
                                <div class="col-6">
                                    <a href="<?php echo e(route('admin.communication.email.index')); ?>?status=<?php echo e(\App\Enums\System\CommunicationStatusEnum::PENDING->value); ?>" target="_blank" class="text-decoration-none">
                                        <div class="feature-status feature-status-warning p-3 rounded-3 border position-relative overflow-hidden">
                                            <div class="d-flex justify-content-start mb-2">
                                                <span class="feature-icon d-inline-flex align-items-center justify-content-center rounded-2 shadow-sm">
                                                    <i class="ri-hourglass-fill"></i>
                                                </span>
                                            </div>
                                            <div class="text-center">
                                                <p class="feature-status-count fs-4 fw-bold mb-1 lh-1">
                                                    <?php echo e(formatNumber($logs['email']['pending'])); ?>

                                                </p>
                                                <p class="mb-0 fw-medium text-uppercase">
                                                    <?php echo e(translate("Pending")); ?>

                                                </p>
                                            </div>
                                            <div class="new-tab-icon position-absolute">
                                                <i class="ri-external-link-line"></i>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                                
                                <div class="col-6">
                                    <a href="<?php echo e(route('admin.communication.email.index')); ?>?status=<?php echo e(\App\Enums\System\CommunicationStatusEnum::FAIL->value); ?>" target="_blank" class="text-decoration-none">
                                        <div class="feature-status feature-status-danger p-3 rounded-3 border position-relative overflow-hidden">
                                            <div class="d-flex justify-content-start mb-2">
                                                <span class="feature-icon d-inline-flex align-items-center justify-content-center rounded-2 shadow-sm">
                                                    <i class="ri-mail-close-line"></i>
                                                </span>
                                            </div>
                                            <div class="text-center">
                                                <p class="feature-status-count fs-4 fw-bold mb-1 lh-1">
                                                    <?php echo e(formatNumber($logs['email']['failed'])); ?>

                                                </p>
                                                <p class="mb-0 fw-medium text-uppercase">
                                                    <?php echo e(translate("Failed")); ?>

                                                </p>
                                            </div>
                                            <div class="new-tab-icon position-absolute">
                                                <i class="ri-external-link-line"></i>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xxl-4 col-xl-4 col-lg-6 col-md-6">
                    <div class="card feature-card border-0 shadow-sm h-100">
                        <div class="card-header bg-transparent border-0 pb-2 px-3 pt-3">
                            <div class="d-flex gap-3 justify-content-between align-items-center w-100">
                                <div class="card-header-left">
                                    <h4 class="card-title mb-0 fw-semibold fs-6"><?php echo e(translate("Whatsapp Statistics")); ?></h4>
                                </div>
                                <div class="card-header-right">
                                    <span class="fs-4">
                                        <i class="ri-whatsapp-line text-success"></i>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="card-body pt-1 px-3 pb-3">
                            <div class="row g-2">
                                
                                <div class="col-6">
                                    <a href="<?php echo e(route('admin.communication.whatsapp.index')); ?>" target="_blank" class="text-decoration-none">
                                        <div class="feature-status feature-status-primary p-3 rounded-3 border position-relative overflow-hidden">
                                            <div class="d-flex justify-content-start mb-2">
                                                <span class="feature-icon d-inline-flex align-items-center justify-content-center rounded-2 shadow-sm">
                                                    <i class="ri-whatsapp-line"></i>
                                                </span>
                                            </div>
                                            <div class="text-center">
                                                <p class="feature-status-count fs-4 fw-bold mb-1 lh-1">
                                                    <?php echo e(formatNumber($logs['whats_app']['all'])); ?>

                                                </p>
                                                <p class="mb-0 fw-medium text-uppercase">
                                                    <?php echo e(translate("Total")); ?>

                                                </p>
                                            </div>
                                            <div class="new-tab-icon position-absolute">
                                                <i class="ri-external-link-line"></i>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                                
                                <div class="col-6">
                                    <a href="<?php echo e(route('admin.communication.whatsapp.index')); ?>?status=<?php echo e(\App\Enums\System\CommunicationStatusEnum::DELIVERED->value); ?>" target="_blank" class="text-decoration-none">
                                        <div class="feature-status feature-status-success p-3 rounded-3 border position-relative overflow-hidden">
                                            <div class="d-flex justify-content-start mb-2">
                                                <span class="feature-icon d-inline-flex align-items-center justify-content-center rounded-2 shadow-sm">
                                                    <i class="ri-check-double-line"></i>
                                                </span>
                                            </div>
                                            <div class="text-center">
                                                <p class="feature-status-count fs-4 fw-bold mb-1 lh-1">
                                                    <?php echo e(formatNumber($logs['whats_app']['success'])); ?>

                                                </p>
                                                <p class="mb-0 fw-medium text-uppercase">
                                                    <?php echo e(translate("Success")); ?>

                                                </p>
                                            </div>
                                            <div class="new-tab-icon position-absolute">
                                                <i class="ri-external-link-line"></i>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                                
                                <div class="col-6">
                                    <a href="<?php echo e(route('admin.communication.whatsapp.index')); ?>?status=<?php echo e(\App\Enums\System\CommunicationStatusEnum::PENDING->value); ?>" target="_blank" class="text-decoration-none">
                                        <div class="feature-status feature-status-warning p-3 rounded-3 border position-relative overflow-hidden">
                                            <div class="d-flex justify-content-start mb-2">
                                                <span class="feature-icon d-inline-flex align-items-center justify-content-center rounded-2 shadow-sm">
                                                    <i class="ri-hourglass-fill"></i>
                                                </span>
                                            </div>
                                            <div class="text-center">
                                                <p class="feature-status-count fs-4 fw-bold mb-1 lh-1">
                                                    <?php echo e(formatNumber($logs['whats_app']['pending'])); ?>

                                                </p>
                                                <p class="mb-0 fw-medium text-uppercase">
                                                    <?php echo e(translate("Pending")); ?>

                                                </p>
                                            </div>
                                            <div class="new-tab-icon position-absolute">
                                                <i class="ri-external-link-line"></i>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                                
                                <div class="col-6">
                                    <a href="<?php echo e(route('admin.communication.whatsapp.index')); ?>?status=<?php echo e(\App\Enums\System\CommunicationStatusEnum::FAIL->value); ?>" target="_blank" class="text-decoration-none">
                                        <div class="feature-status feature-status-danger p-3 rounded-3 border position-relative overflow-hidden">
                                            <div class="d-flex justify-content-start mb-2">
                                                <span class="feature-icon d-inline-flex align-items-center justify-content-center rounded-2 shadow-sm">
                                                    <i class="ri-mail-close-line"></i>
                                                </span>
                                            </div>
                                            <div class="text-center">
                                                <p class="feature-status-count fs-4 fw-bold mb-1 lh-1">
                                                    <?php echo e(formatNumber($logs['whats_app']['failed'])); ?>

                                                </p>
                                                <p class="mb-0 fw-medium text-uppercase">
                                                    <?php echo e(translate("Failed")); ?>

                                                </p>
                                            </div>
                                            <div class="new-tab-icon position-absolute">
                                                <i class="ri-external-link-line"></i>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
              </div>
            </div>
            <div class="col-xxl-2">
              <div class="membership-card card-height-100">
                <div class="membership-content">
                  <h5><?php echo e(translate("Enhanced Automations")); ?></h5>
                  <p> <?php echo e(translate("Explore our app's powerful automation features, including cURL, command, and supervisor support for seamless queue work, plus flexible queue connections like database, Redis, and SQS")); ?> </p>
                </div>
                <a href="<?php echo e(route("admin.system.setting", ["type" => "automation"])); ?>" class="membership-btn"><?php echo e(translate("Check It Out")); ?>

                   <span class="ps-2">
                    <i class="ri-external-link-line"></i>
                  </span>
                </a>
              </div>
            </div>
          </div>
        </div>
        
        <div class="col-xxl-4 col-xl-5">
          <div class="card card-height-100">
            <div class="card-header">
              <h4 class="card-title"><?php echo e(translate("Application Usage")); ?></h4>
            </div>
            <div class="card-body">
              <div id="application_usage" 
                   class="apex-charts" 
                   data-name='["application_usage"]'
                   data-sms-heading="SMS"
                   
                   data-sms-color="<?php echo e(site_settings("primary_color")); ?>"
                   data-sms="<?php echo e($logs["sms"]["all"]); ?>"
                   data-whatsapp-heading="WhatsApp"
                   
                   data-whatsapp-color="<?php echo e(site_settings("secondary_color")); ?>"
                   data-whatsapp="<?php echo e($logs["whats_app"]["all"]); ?>"
                   data-email-heading="Email"
                   
                   data-email-color="<?php echo e(site_settings("trinary_color")); ?>"
                   data-email="<?php echo e($logs["email"]["all"]); ?>">
              </div>
            </div>
          </div>
        </div>
        <div class="col-xxl-8 col-xl-7">
          <div class="card card-height-100">
            <div class="card-header pb-0">
              <div class="card-header-left">
                <h4 class="card-title"><?php echo e(translate("Subscribptions")); ?></h4>
              </div>
            </div>
            <div class="card-body">
             
              <div id="subscription-chart" 
                   class="apex-charts"
                   data-chartData="<?php echo e(json_encode($totalUser)); ?>"
                   data-tool-tip-theme="<?php echo e(site_settings("theme_mode") == \App\Enums\StatusEnum::TRUE->status() ? 'light' : 'dark'); ?>"
                   data-legend-theme="<?php echo e(site_settings("theme_mode") == \App\Enums\StatusEnum::TRUE->status() ? '#000000a2' : '#ffffffa9'); ?>">
              </div>
            </div>
          </div>
        </div>

       
        <div class="col-xxl-6">
          <div class="card">
            <div class="card-header">
              <div class="card-header-left">
                <h4 class="card-title"><?php echo e(translate("New Users")); ?></h4>
              </div>
            </div>
            <div class="card-body px-0 pt-0">
              <div class="table-container">
                <div class="default_table">
                  <table>
                    <thead>
                      <tr>
                        <th scope="col"><?php echo e(translate("Name")); ?></th>
                        <th scope="col"><?php echo e(translate("Email/Phone")); ?></th>
                        <th scope="col"><?php echo e(translate("Status")); ?></th>
                        <th scope="col"><?php echo e(translate("Joined At")); ?></th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php $__currentLoopData = $customers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $customer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> 
                        <tr>
                          <td>
                            <p class="text-dark fw-medium"><?php echo e($customer?->name); ?></p>
                          </td>
                          <td>
                            <a href="mailto:<?php echo e($customer?->email); ?>" class="text-dark"><?php echo e($customer?->email); ?></a>
                          </td>
                          <td>
                            <span class="i-badge dot <?php echo e($customer->status == \App\Enums\StatusEnum::TRUE->status() ? 'success' : 'danger'); ?>-soft pill"><?php echo e($customer->status == \App\Enums\StatusEnum::TRUE->status() ? translate("Active") : translate("Banned")); ?></span>
                          </td>
                          <td>
                            <span><?php echo e(@$customer?->created_at?->diffForHumans()); ?></span>
                            <p><?php echo e(@$customer?->created_at?->toDayDateTimeString()); ?></p>
                          </td>
                        </tr>
                      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-xxl-6">
          <div class="card">
            <div class="card-header">
              <div class="card-header-left">
                <h4 class="card-title"><?php echo e(translate("Latest Payment Log")); ?></h4>
              </div>
            </div>
            <div class="card-body px-0 pt-0">
              <div class="table-container">
                <div class="default_table">
                  <table>
                    <thead>
                      <tr>
                        <th scope="col"><?php echo e(translate("Customer")); ?></th>
                        <th scope="col"><?php echo e(translate("Payment Gateway")); ?></th>
                        <th scope="col"><?php echo e(translate("Amount")); ?></th>
                        <th scope="col"><?php echo e(translate("TrxID")); ?></th>
                        <th scope="col"><?php echo e(translate("Date/Time")); ?></th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php $__empty_1 = true; $__currentLoopData = $paymentLogs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $paymentLog): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                          <td>
                            <p class="text-dark fw-medium"><?php echo e($paymentLog?->user?->name); ?></p>
                          </td>
                          <td>
                            <span><?php echo e($paymentLog->paymentGateway ? $paymentLog->paymentGateway->name : translate("N\A")); ?></span>
                          </td>
                          <td>
                            <span class="text-dark fw-semibold"><?php echo e(shortAmount(@$paymentLog->amount)); ?> <?php echo e($paymentLog->paymentGateway ? $paymentLog->paymentGateway->currency_code : translate("N\A")); ?></span>
                          </td>
                          <td>
                            <p><?php echo e($paymentLog->trx_number); ?></p>
                            <?php echo payment_status($paymentLog->status)  ?>
                          </td>
                          <td>
                            <span><?php echo e($paymentLog?->created_at->diffForHumans()); ?></span>
                            <p> <?php echo e($customer?->created_at->toDayDateTimeString()); ?></p>
                          </p>
                          </td>
                        </tr>
                      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                          <td class="text-muted text-center" colspan="100%"><?php echo e(translate('No Data Found')); ?></td>
                        </tr>
                      <?php endif; ?>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </main>

<?php $__env->stopSection(); ?>

<?php echo $__env->make("admin.layouts.app", \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/gghmvqpi/gdcs.in/src/resources/views/admin/dashboard.blade.php ENDPATH**/ ?>