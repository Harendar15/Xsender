<?php
$fixedContent = array_values(array_filter($service_feature_content, function($item) use($type) {
    return $item->section_key === "service_feature.$type.fixed_content";
}))[0] ?? null;
$elementContent = array_values(array_filter($service_feature_element, function($item) use($type) {
    return $item->section_key === "service_feature.$type.element_content";
})) ?? null;
?>

<section class="service pt-120 pb-120">
  <div class="container-fluid container-wrapper">
    <div class="row">
      <div class="col-xxl-5 col-xl-7 col-md-10 mx-auto">
        <div class="section-title d-flex flex-column align-items-center text-center">
          <h3 class="title-anim"><?php echo e(getTranslatedArrayValue(@$fixedContent->section_value, 'title')); ?></h3>
        </div>
      </div>
    </div>

    <div class="service-list">
      <div class="row g-4">
        <?php $__currentLoopData = $elementContent; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $element): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <div class="col-xl-4 col-md-6 fade-item">
            <div class="service-item">
              <div class="service-title">
                <span><i class="bi bi-chat-text"></i></span>
                <h4><?php echo e($element->section_value['heading']); ?></h4>
              </div>

              <p class="service-description">
                <?php echo e($element->section_value['description']); ?>

              </p>
            </div>
          </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </div>
    </div>
  </div>
</section><?php /**PATH /home/gghmvqpi/gdcs.in/src/resources/views/frontend/themes/denim/service/section/feature.blade.php ENDPATH**/ ?>