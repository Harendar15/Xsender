

<section class="gateways pt-120">
  <div class="container-fluid container-wrapper">
    <div class="gateway-wrapper">
      <div class="row g-0 align-items-center">
        <div class="col-xl-6">
          <div class="px-xl-5 px-4 py-4">
            <div class="gateway-content">
              <h4 class="gateway-title title-anim"><?php echo e(getTranslatedArrayValue(@$gateway_content->section_value, 'heading')); ?>l</h4>
              

              <div class="gateway-bottom">
                <p class="lines-anim mb-5">
                  <?php echo e(getTranslatedArrayValue(@$gateway_content->section_value, 'sub_heading')); ?>

                </p>
                <a href="<?php echo e(getArrayValue(@$gateway_content->section_value, 'btn_url')); ?>" class="i-btn btn--primary btn--xl pill w-max-content">
                  <?php echo e(getTranslatedArrayValue(@$gateway_content->section_value, 'btn_name')); ?>

                </a>
              </div>
            </div>
          </div>
        </div>

        <div class="col-xl-6 h-100">
          <div class="marquee h-100">
            <div class="marquee-carousel marquee-carousel-1">
              <div class="marquee-items">
                <?php $__currentLoopData = $gateway_element->shuffle(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $element): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="marquee-item">
                  <img src="<?php echo e(showImage(config("setting.file_path.frontend.element_content.gateway.gateway_image.path").'/'.@$element->section_value['gateway_image'],config("setting.file_path.frontend.element_content.gateway.gateway_image.size"))); ?>" alt="">
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              </div>
            </div>
            <div class="marquee-carousel marquee-carousel-2">
              <div class="marquee-items">
                  <?php $__currentLoopData = $gateway_element->shuffle(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $element): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <div class="marquee-item">
                    <img src="<?php echo e(showImage(config("setting.file_path.frontend.element_content.gateway.gateway_image.path").'/'.@$element->section_value['gateway_image'],config("setting.file_path.frontend.element_content.gateway.gateway_image.size"))); ?>" alt="">
                  </div>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              </div>
            </div>

            <div class="marquee-carousel marquee-carousel-3">
              <div class="marquee-items">
                  <?php $__currentLoopData = $gateway_element->shuffle(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $element): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <div class="marquee-item">
                    <img src="<?php echo e(showImage(config("setting.file_path.frontend.element_content.gateway.gateway_image.path").'/'.@$element->section_value['gateway_image'],config("setting.file_path.frontend.element_content.gateway.gateway_image.size"))); ?>" alt="">
                  </div>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              </div>
            </div>

            <div class="marquee-carousel marquee-carousel-4">
              <div class="marquee-items">
                  <?php $__currentLoopData = $gateway_element->shuffle(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $element): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <div class="marquee-item">
                    <img src="<?php echo e(showImage(config("setting.file_path.frontend.element_content.gateway.gateway_image.path").'/'.@$element->section_value['gateway_image'],config("setting.file_path.frontend.element_content.gateway.gateway_image.size"))); ?>" alt="">
                  </div>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              </div>
            </div>
          </div>

        </div>
      </div>
    </div>
  </div>
</section><?php /**PATH /home/gghmvqpi/gdcs.in/src/resources/views/frontend/themes/denim/sections/gateway.blade.php ENDPATH**/ ?>