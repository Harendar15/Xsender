<?php
$fixedSmsContent = array_values(array_filter($service_breadcrumb_content, function($item) {
    return $item->section_key === "service_breadcrumb.sms.fixed_content";
}))[0] ?? null;
$fixedWhatsappContent = array_values(array_filter($service_breadcrumb_content, function($item) {
    return $item->section_key === "service_breadcrumb.whatsapp.fixed_content";
}))[0] ?? null;
$fixedEmailContent = array_values(array_filter($service_breadcrumb_content, function($item) {
    return $item->section_key === "service_breadcrumb.email.fixed_content";
}))[0] ?? null;
$featureSmsElementContent = array_values(array_filter($service_feature_element, function($item) {
    return $item->section_key === "service_feature.sms.element_content";
})) ?? null;
$featureEmailElementContent = array_values(array_filter($service_feature_element, function($item) {
    return $item->section_key === "service_feature.email.element_content";
})) ?? null;
$featureWhatsAppElementContent = array_values(array_filter($service_feature_element, function($item) {
    return $item->section_key === "service_feature.whatsapp.element_content";
})) ?? null;
?>

<?php if(!request("type")): ?>
<section class="our-services pt-120 pb-120">
  <div class="container-fluid container-wrapper">
    
    <div class="our-service-list">
      <?php if($fixedSmsContent): ?>
        <a href="<?php echo e(route("service", ["type" => "sms"])); ?>" class="our-service-item fade-item">
          <span class="our-service-item-count"><?php echo e(translate("01")); ?></span>

          <div class="service-content mt-3">
            <div class="service-title">
              <h4><?php echo e(translate($fixedSmsContent->section_value['heading'])); ?></h4>
            </div>

            <div class="service-content-right">
              <p class="lines-anim">
                <?php echo e(translate($fixedSmsContent->section_value['sub_heading'])); ?>

              </p>
              <ul>
                <?php $__currentLoopData = $featureSmsElementContent; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $content): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <li><span></span> <?php echo e($content->section_value['heading']); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              </ul>
            </div>
          </div>
        </a>
      <?php endif; ?>
      <?php if($fixedEmailContent): ?>
      <a href="<?php echo e(route("service", ["type" => "email"])); ?>" class="our-service-item fade-item">
        <span class="our-service-item-count"><?php echo e(translate("02")); ?></span>

        <div class="service-content mt-3">
          <div class="service-title">
            <h4><?php echo e(translate($fixedEmailContent->section_value['heading'])); ?></h4>
          </div>

          <div class="service-content-right">
            <p class="lines-anim">
              <?php echo e(translate($fixedEmailContent->section_value['sub_heading'])); ?>

            </p>
            <ul>
              <?php $__currentLoopData = $featureEmailElementContent; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $content): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li><span></span> <?php echo e($content->section_value['heading']); ?></li>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
          </div>
        </div>
      </a>
      <?php endif; ?>
      <?php if($fixedWhatsappContent): ?>
      <a href="<?php echo e(route("service", ["type" => "whatsapp"])); ?>" class="our-service-item fade-item">
        <span class="our-service-item-count"><?php echo e(translate("03")); ?></span>

        <div class="service-content mt-3">
          <div class="service-title">
            <h4><?php echo e(translate($fixedWhatsappContent->section_value['heading'])); ?></h4>
          </div>

          <div class="service-content-right">
            <p class="lines-anim">
             <?php echo e(translate($fixedWhatsappContent->section_value['sub_heading'])); ?>

            </p>
            <ul>
              <?php $__currentLoopData = $featureEmailElementContent; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $content): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li><span></span> <?php echo e($content->section_value['heading']); ?></li>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
          </div>
        </div>
      </a>
      <?php endif; ?>
    </div>
  </div>
</section>
<?php else: ?>
<?php echo $__env->make($themeManager->view('service.section.highlight'), ["type" => request("type")], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make($themeManager->view('service.section.feature'), ["type" => request("type")], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php endif; ?>
<?php /**PATH /home/gghmvqpi/gdcs.in/src/resources/views/frontend/themes/denim/service/section/overview.blade.php ENDPATH**/ ?>