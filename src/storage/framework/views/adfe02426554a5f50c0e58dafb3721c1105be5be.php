<section class="our-journey">
  <div class="container-fluid container-wrapper">
    <div class="row gy-5 align-items-center">
      <div class="col-xxl-7 col-lg-6">
        <div class="journey-header">
          <span></span>
          <h6><?php echo e(getTranslatedArrayValue(@$client_content->section_value, 'heading')); ?></h6>
        </div>
        <div class="journey-counter">
          <?php $__currentLoopData = @$client_multi_content->section_value ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="journey-counter-item fade-item">
              <span data-value="<?php echo e($value['heading']); ?>"><?php echo e(translate($value['heading'])); ?></span>
              <p><?php echo e(translate($value['sub_heading'])); ?></p>
            </div>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
      </div>

      <div class="col-xxl-5 col-lg-6">
        <div class="journey-content">
          <p class="lines-anim">
            <?php echo e(getTranslatedArrayValue(@$client_content->section_value, 'sub_heading')); ?>

          </p>
        </div>
      </div>
    </div>
  </div>
</section><?php /**PATH /home/gghmvqpi/gdcs.in/src/resources/views/frontend/themes/denim/sections/client.blade.php ENDPATH**/ ?>