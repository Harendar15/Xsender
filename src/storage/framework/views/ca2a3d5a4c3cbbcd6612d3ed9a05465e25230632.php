<section class="contact pt-120">
  <div class="container-fluid container-wrapper">
    <div class="contact-wrapper">
      <div class="row gy-5 gx-lg-5 align-items-end">
        <div class="col-xl-6 col-lg-6">
          <div class="section-title">
            <h3 class="title-anim"><?php echo e(getTranslatedArrayValue(@$contact_content->section_value, 'heading')); ?></h3>
          </div>

          <ul class="contact-list">
            <li class="fade-item">
              <span>
                <?php echo e(translate("ADDRESS")); ?>

              </span>
              <?php echo e(site_settings('address')); ?>

            </li>

            <li class="fade-item">
              <span>
                <?php echo e(translate("PHONE")); ?>

              </span>
              <?php echo e(site_settings('phone')); ?>

            </li>

            <li class="fade-item">
              <span>
                <?php echo e(translate("EMAIL")); ?>

              </span>
              <?php echo e(site_settings('email')); ?> 
            </li>
          </ul>
        </div>

        <div class="col-xl-5 offset-xl-1 col-lg-6">
          <form action="<?php echo e(route("contact.get_in_touch")); ?>" class="contact-form" method="POST">
            <?php echo csrf_field(); ?>
            <div class="form-element fade-item">
              <input type="text" name="subject" value="<?php echo e(site_settings("site_name"). " get in touch contact"); ?>" hidden>
            </div>

            <div class="form-element fade-item">
              <input type="text" name="email_from_name" placeholder="<?php echo e(translate("Enter your name")); ?>" class="form-control" />
            </div>

            <div class="form-element fade-item">
              <input type="email" name="email_to_address" class="form-control" placeholder="<?php echo e(translate("Enter your email address")); ?>" />
            </div>

            <div class="form-element fade-item">
              <textarea name="message" class="form-control" rows="4" placeholder="<?php echo e(translate("Go ahead, We are listening...")); ?>"></textarea>
            </div>

            <button type="submit" class="i-btn btn--dark btn--xl pill w-100 submit-btn mt-3">
              <?php echo e(translate("Submit")); ?>

            </button>
          </form>
        </div>
      </div>
    </div>
  </div>
</section><?php /**PATH /home/gghmvqpi/gdcs.in/src/resources/views/frontend/themes/denim/contact/section/get_in_touch.blade.php ENDPATH**/ ?>