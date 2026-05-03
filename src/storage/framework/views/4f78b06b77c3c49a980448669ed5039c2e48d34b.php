<section class="breadcrumb-banner pt-120 pb-130">
  <div class="container-fluid container-wrapper">
    <div class="banner-wrapper">
      <div class="breadcrumb-content">
        
        <div class="breadcrumb-bottom">
          <div>
            <h2 class="breadcrumb-title title-anim"><?php echo e(getTranslatedArrayValue(@$contact_content->section_value, 'heading')); ?></h2>

            <div class="breadcrumb-actions mt-4">
              <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                  <li class="breadcrumb-item"><a href="<?php echo e(url("/")); ?>"><?php echo e(translate("Home")); ?></a></li>
                  <li class="breadcrumb-item active" aria-current="page">
                    <?php echo e(translate("Contact Us")); ?>

                  </li>
                </ol>
              </nav>
            </div>
          </div>

          <div class="breadcrumb-description">
            <p class="lines-anim">
                <?php echo e(getTranslatedArrayValue(@$contact_content->section_value, 'sub_heading')); ?>

            </p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section><?php /**PATH /home/gghmvqpi/gdcs.in/src/resources/views/frontend/themes/denim/contact/section/breadcrumb_banner.blade.php ENDPATH**/ ?>