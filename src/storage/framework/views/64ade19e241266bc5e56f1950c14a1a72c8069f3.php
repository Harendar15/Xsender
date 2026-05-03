<div class="col-lg-6 order-lg-0 order-1">
  <div class="auth-left">
      <div>
      <div class="section-title">
          <h3 class="title-anim">
            <?php echo e(getTranslatedArrayValue(@$user_auth_content->section_value, 'heading')); ?>

          </h3>
      </div>

      <div class="auth-features">
        <?php if(@$user_auth_multi_content->section_value): ?>
          <?php $__currentLoopData = $user_auth_multi_content->section_value; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $content): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
              
              <div class="auth-feature-item">
              <span class="auth-feature-icon text-gradient">
                  <i class="bi bi-people"></i>
              </span>

              <div class="auth-feature-info">
                  <h6><?php echo e(\Illuminate\Support\Arr::get($content, "heading", "")); ?></h6>
                  <p>
                  <?php echo e(\Illuminate\Support\Arr::get($content, "sub_heading", "")); ?>

                  </p>
              </div>
            </div>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div><?php /**PATH /home/gghmvqpi/gdcs.in/src/resources/views/frontend/themes/denim/auth/partials/content.blade.php ENDPATH**/ ?>