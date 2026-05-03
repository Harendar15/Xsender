<section class="faqs pt-120">
  <div class="container-fluid container-wrapper">
    <div class="row g-xl-5 gy-5 align-items-center">
      <div class="col-xxl-5 col-xl-6 gs_reveal fromLeft">
        <div class="section-title mb-0">
          <h3 class="title-anim">
            <?php echo e(getTranslatedArrayValue(@$faq_content->section_value, 'heading')); ?>

          </h3>
        </div>
      </div>

      <div class="col-xxl-7 col-xl-6 gs_reveal fromRight">
        <div class="faqs-accordion">
          <div class="accordion-wrapper">
            <div class="accordion" id="faq-accordion">
              <?php $__currentLoopData = $faq_element; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $element): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="accordion-item">
                  <h2 class="accordion-header" id="heading-<?php echo e($element->id); ?>">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse"
                      data-bs-target="#collapse-<?php echo e($element->id); ?>" aria-expanded="true" aria-controls="collapse-<?php echo e($element->id); ?>">
                      <?php echo e($element->section_value['question']); ?>

                    </button>
                  </h2>
                  <div id="collapse-<?php echo e($element->id); ?>" class="accordion-collapse collapse <?php echo e($loop->first ? 'show' : ''); ?>" aria-labelledby="heading-<?php echo e($element->id); ?>">
                    <div class="accordion-body">
                      <p>
                        <?php echo e($element->section_value['answer']); ?>

                      </p>
                    </div>
                  </div>
                </div>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section><?php /**PATH /home/gghmvqpi/gdcs.in/src/resources/views/frontend/themes/denim/sections/faq.blade.php ENDPATH**/ ?>