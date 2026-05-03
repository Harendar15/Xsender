<div class="providers fade-item">
     <div class="swiper providers-slider">
          <div class="swiper-wrapper">
               <?php $__currentLoopData = $gateway_element; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $element): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="swiper-slide" title="<?php echo e($element->section_value['name']); ?>">
                         <div class="provider-img">
                              <img src="<?php echo e(showImage(config("setting.file_path.frontend.element_content.gateway.gateway_image.path").'/'.@$element->section_value['gateway_image'],config("setting.file_path.frontend.element_content.gateway.gateway_image.size"))); ?>" alt="gateway" />
                         </div>
                    </div>
               <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </div>
     </div>
</div><?php /**PATH /home/gghmvqpi/gdcs.in/src/resources/views/frontend/themes/denim/sections/gateway_items.blade.php ENDPATH**/ ?>