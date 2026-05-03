<section class="banner">
  <div class="container-fluid container-wrapper">
    <div class="banner-wrapper">
      <div class="row gy-5 align-items-center">
        <div class="col-xl-6">
          <div class="banner-content pe-xxl-5 me-xxl-5">
            <h1 class="banner-title quote-title">
              <?php
                echo(applyStyleToTitle(getTranslatedArrayValue(@$banner_content->section_value, 'heading'), true ))
              ?>
            </h1>
          </div>
        </div>
        <div class="col-xl-6">
          <div class="banner-right">
            <p class="banner-description lines-anim">
               <?php echo e(getTranslatedArrayValue(@$banner_content->section_value, 'sub_heading')); ?> 
            </p>

            <div class="d-flex align-items-center flex-wrap gap-4 mt-30">
              <a href="<?php echo e(getArrayValue(@$banner_content->section_value, 'video_url')); ?>" data-dimbox="youtube" data-dimbox-ratio="16x9"
                class="i-btn btn--primary outline btn--xl pill video-play-btn">
                <?php echo e(translate("View demo")); ?>

              </a>

              <a href="<?php echo e(getArrayValue(@$banner_content->section_value, 'btn_url')); ?>" class="i-btn btn--primary btn--xl pill">
                <?php echo e(getTranslatedArrayValue(@$banner_content->section_value, 'btn_name')); ?>

              </a>
            </div>

            <div class="overall-user fade-item">
              <div class="avatar-group">
                <?php $__currentLoopData = $users->take(3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <span class="avatar-group-item">
                    <img class="avatar avatar-lg circle img-fluid" src="<?php echo e(showImage(filePath()['profile']['user']['path'].'/'.$user->image, filePath()['profile']['user']['size'])); ?>" alt="<?php echo e($user->name); ?>" />
                  </span>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              </div>

              <div class="user-content">
                <h6><?php echo e($users->count().' '.translate("Business People")); ?></h6>
                <p><?php echo e(translate("Already registered")); ?></p>
              </div>
            </div>
          </div>
        </div>
      </div>

      <?php echo $__env->make($themeManager->view('sections.gateway_items'), \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    </div>
  </div>
</section><?php /**PATH /home/gghmvqpi/gdcs.in/src/resources/views/frontend/themes/denim/sections/banner.blade.php ENDPATH**/ ?>