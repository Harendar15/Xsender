<section class="plan pb-120">
  <div class="container-fluid container-wrapper">
    <div class="row g-4">
      <div class="col-xxl-5 col-xl-6 col-md-9 mx-auto">
        <div class="section-title d-flex align-items-center justify-content-center text-center">
          <h3 class="title-anim"><?php echo e(getTranslatedArrayValue(@$plan_content->section_value, 'heading')); ?></h3>
        </div>
      </div>
    </div>

    <div class="plan-card-wrapper">
      <div class="row g-4">
        <?php $__currentLoopData = $plans->take(3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $plan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>

        <div class="col-lg-4 col-md-6 fade-item">
          <div class="plan-card <?php echo e($plan->recommended_status == \App\Enums\StatusEnum::TRUE->status() ? 'recommend' : ''); ?>">
            <span class="plan-title"> <?php echo e(ucfirst($plan->name)); ?></span>

            <p class="plan-desc">
             <?php echo e($plan->description); ?>

            </p>

            <div class="price">
              <h5><span><?php echo e(getDefaultCurrencySymbol(json_decode(site_settings("currencies"), true))); ?></span><?php echo e(shortAmount($plan->amount)); ?></h5>
              <p><?php echo e($plan->duration ?? translate('N/A')); ?> <?php echo e(translate(" / Days")); ?></p>
            </div>

            <div class="plan-features">
              <h5><?php echo e(translate("What's Include?")); ?></h5>
              <ul class="pricing-list">
                  <?php if($plan->carry_forward == \App\Enums\StatusEnum::TRUE->status()): ?>
                      <li><i class="bi bi-check-circle-fill"></i><?php echo e(translate("Credit carry forward when renewed")); ?></li>
                  <?php endif; ?>
                  <?php if($plan->sms->android->is_allowed == true || $plan->whatsapp->is_allowed == true || $plan->sms->is_allowed == true || $plan->email->is_allowed == true): ?>


                      <?php if($plan->type == \App\Enums\StatusEnum::FALSE->status() && ($plan->sms->android->is_allowed == true || $plan->whatsapp->is_allowed == true)): ?>

                          <?php if($plan->sms->android->is_allowed == true): ?>
                              <li> <i class="bi bi-check-circle-fill"></i><?php echo e(translate('Add ')); ?> <?php echo e($plan->sms->android->gateway_limit == 0 ? "unlimited" : $plan->sms->android->gateway_limit); ?><?php echo e(translate(" Android Gateways")); ?></li>
                          <?php endif; ?>
                          <?php if($plan->whatsapp->is_allowed == true): ?>
                              <li><i class="bi bi-check-circle-fill"></i><?php echo e(translate('Add ')); ?> <?php echo e($plan->whatsapp->gateway_limit == 0 ? "unlimited" : $plan->whatsapp->gateway_limit); ?> <?php echo e(translate(" Whatsapp devices")); ?></li>
                          <?php endif; ?>

                      <?php elseif($plan->type == \App\Enums\StatusEnum::TRUE->status() && $plan->sms->android->is_allowed == true && $plan->whatsapp->is_allowed == true): ?>

                          <li><i class="bi bi-check-circle-fill"></i><?php echo e(translate("Admin Gateways: ")); ?>

                              <?php if($plan->sms->is_allowed == true): ?> <?php echo e(translate(" SMS ")); ?> <?php endif; ?>
                              <?php if($plan->sms->android->is_allowed == true): ?> <?php echo e(translate(" Android ")); ?> <?php endif; ?>
                              <?php if($plan->email->is_allowed == true): ?> <?php echo e(translate(" Email ")); ?> <?php endif; ?>
                          </li>

                      <?php endif; ?>

                      <?php if($plan->type == \App\Enums\StatusEnum::TRUE->status()): ?>
                          <?php if($plan->whatsapp->is_allowed == true): ?>
                              <li><i class="bi bi-check-circle-fill"></i><?php echo e(translate('Add ')); ?><?php echo e($plan->whatsapp->gateway_limit == 0 ? "unlimited" : $plan->whatsapp->gateway_limit); ?><?php echo e(translate(" Whatsapp devices")); ?></li>
                          <?php endif; ?>

                      <?php elseif($plan->type == \App\Enums\StatusEnum::FALSE->status()): ?>
                          <?php if($plan->email->is_allowed == true): ?>
                              <?php
                                  $gateway_mail 		= (array)@$plan->email->allowed_gateways;
                                  $total_mail_gateway = 0;
                                  foreach ($gateway_mail as $email_value) { $total_mail_gateway += $email_value; }
                              ?>
                              <li> <i class="bi bi-check-circle-fill"></i><?php echo e(translate('Add up To ')); ?><?php echo e($total_mail_gateway); ?> <?php echo e(translate(" Mail Gateways")); ?></li>
                          <?php endif; ?>
                          <?php if($plan->sms->is_allowed == true): ?>
                              <?php
                                  $gateway_sms 	   = (array)@$plan->sms->allowed_gateways;
                                  $total_sms_gateway = 0;
                                  foreach ($gateway_sms as $sms_value) { $total_sms_gateway += $sms_value; }

                              ?>
                              <li> <i class="bi bi-check-circle-fill"></i><?php echo e(translate('Add Up To ')); ?> <?php echo e($total_sms_gateway); ?> <?php echo e(translate(" SMS Gateways")); ?></li>
                          <?php endif; ?>
                      <?php endif; ?>
                  <?php endif; ?>

                  <?php if(!is_null($plan->sms_gateways)): ?>
                      <li><i class="bi bi-check-circle-fill"></i><?php echo e(translate('Add ')); ?><?php echo e($plan->total_sms_gateway); ?><?php echo e(translate(" gateways from")); ?><br/><b><?php echo e(strToUpper(implode(", ",($plan->sms_gateways)))); ?></b></li>
                  <?php endif; ?>
                  <li class="d-flex flex-wrap"> <i class="bi bi-check-circle-fill"></i><?php if($plan->email->credits != -1): ?> <?php echo e($plan->email->credits); ?><?php echo e(translate(' Email Credit')); ?> <?php else: ?> <?php echo e(translate("Unlimited Email Credits")); ?> <?php endif; ?> <span class="w-100 ps-1 ms-4 mt-1 fs-14 lh-1 <?php echo e($plan->recommended_status == \App\Enums\StatusEnum::FALSE->status() ? 'text-primary' : ''); ?> fw-medium me-0"><?php if(@$plan->email?->credits_per_day != 0): ?><?php echo e(translate("Spend up to ").@$plan->email?->credits_per_day.translate(" credits per day")); ?><?php else: ?> <?php echo e(translate("Spend unlimited credits per day")); ?><?php endif; ?></span></li>
                  <li class="d-flex flex-wrap"> <i class="bi bi-check-circle-fill"></i><?php if($plan->sms->credits != -1): ?> <?php echo e($plan->sms->credits); ?><?php echo e(translate(' SMS Credit')); ?> <?php else: ?> <?php echo e(translate("Unlimited SMS Credits")); ?> <?php endif; ?> <span class="w-100 ps-1 ms-4 mt-1 fs-14 lh-1 <?php echo e($plan->recommended_status == \App\Enums\StatusEnum::FALSE->status() ? 'text-primary' : ''); ?>  fw-medium me-0"><?php if(@$plan->sms?->credits_per_day != 0): ?><?php echo e(translate("Spend up to ").@$plan->sms?->credits_per_day.translate(" credits per day")); ?><?php else: ?> <?php echo e(translate("Spend unlimited credits per day")); ?><?php endif; ?></span></li>
                  <li class="d-flex flex-wrap"> <i class="bi bi-check-circle-fill"></i><?php if($plan->whatsapp->credits != -1): ?> <?php echo e($plan->whatsapp->credits); ?><?php echo e(translate(' WhatsApp Credit')); ?><?php else: ?> <?php echo e(translate("Unlimited WhatsApp Credits")); ?> <?php endif; ?> <span class="w-100 ps-1 ms-4 mt-1 fs-14 lh-1 <?php echo e($plan->recommended_status == \App\Enums\StatusEnum::FALSE->status() ? 'text-primary' : ''); ?>  fw-medium me-0"><?php if(@$plan->whatsapp?->credits_per_day != 0): ?><?php echo e(translate("Spend up to ").@$plan->whatsapp?->credits_per_day.translate(" credits per day")); ?><?php else: ?> <?php echo e(translate("Spend unlimited credits per day")); ?><?php endif; ?></span></li>
                  <li> <i class="bi bi-check-circle-fill"></i><?php echo e(translate('1 SMS Credit for '.site_settings("sms_word_count").' plain word')); ?></li>
                  <li> <i class="bi bi-check-circle-fill"></i><?php echo e(translate('1 SMS Credit for '.site_settings("sms_word_unicode_count").' unicode word')); ?></li>
                  <li> <i class="bi bi-check-circle-fill"></i><?php echo e(translate('1 WhatsApp Credit for '.site_settings("whatsapp_word_count").' word')); ?></li>
                  <li> <i class="bi bi-check-circle-fill"></i><?php echo e(translate('1 Email Credit per Email')); ?></li>
              </ul>
            </div>

            <div class="plan-action">
              <a href="<?php echo e(route("login")); ?>" class="i-btn btn--primary btn--xl pill w-100">
                <?php echo e(translate("Purchase Now")); ?>

              </a>
            </div>
          </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </div>
    </div>
  </div>
</section>
<?php /**PATH /home/gghmvqpi/gdcs.in/src/resources/views/frontend/themes/denim/sections/plan.blade.php ENDPATH**/ ?>