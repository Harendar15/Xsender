<footer class="footer pt-120">
  <div class="footer-content">

    <div class="footer-bottom">
      <div class="container-fluid container-wrapper">
        <div class="row gx-lg-5 gy-5">
          <div class="col-xxl-4 col-lg-4 col-md-10 fade-item">
            <div class="me-xl-5">
               <a href="<?php echo e(url('/')); ?>" class="logo-wrapper">
                <img src="<?php echo e(showImage(config('setting.file_path.site_logo.path').'/'.site_settings('site_logo'),config('setting.file_path.site_logo.size'))); ?>" alt="logo" />
              </a>
              <p>
                <?php echo e(getTranslatedArrayValue(@$footer_content->section_value, 'heading')); ?>

              </p>

              <ul class="footer-social">
                 <?php $__currentLoopData = $social_element; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $element): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  
                  <li title="<?php echo e($element->section_value['title']); ?>">
                    <a href="<?php echo e($element->section_value['url']); ?>">
                      <?php echo $element->section_value['icon'] ?>
                    </a>
                  </li>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
              </ul>
            </div>

          </div>

          <div class="col-xxl-7 offset-xxl-1 col-lg-8">
            <div class="row gy-5 gx-4">
              <div class="col-lg-4 col-sm-4 col-6 fade-item">
                <div class="footer-nav">
                  <h6><?php echo e(translate("Quick Navigation")); ?></h6>
                  <ul>
                    <li>
                      <a href="<?php echo e(route("blog")); ?>"><?php echo e(translate("Blogs")); ?></a>
                    </li>
                    <li>
                      <a href="<?php echo e(route("service")); ?>"><?php echo e(translate("About Us")); ?></a>
                    </li>
                    <li>
                      <a href="<?php echo e(route("pricing")); ?>"><?php echo e(translate("Pricing Plans")); ?></a>
                    </li>
                    <li>
                      <a href="<?php echo e(route("contact")); ?>"><?php echo e(translate("Contact")); ?></a>
                    </li>
                  </ul>
                </div>
              </div>

              <div class="col-lg-4 col-sm-4 col-6 fade-item">
                <div class="footer-nav">
                  <h6><?php echo e(translate("About")); ?></h6>
                  <ul>
                    <li>
                      <a href="<?php echo e(route("about")); ?>"><?php echo e(translate("About Us")); ?></a>
                    </li>
                    <li>
                      <a href="<?php echo e(route("contact")); ?>"><?php echo e(translate("Contact Us")); ?></a>
                    </li>
                  </ul>
                </div>
              </div>

              <div class="col-lg-4 col-sm-4 fade-item">
                <div class="footer-nav">
                  <h6><?php echo e(translate("Information")); ?></h6>
                  <div class="contact-info">
                    <a href="mailto:info@example.com" class="contact-info-item text-break">
                      <i class="bi bi-envelope"></i>
                       <?php echo e(site_settings('email')); ?> 
                    </a>

                    <a href="tel:012-345-67891" class="contact-info-item">
                      <i class="bi bi-telephone"></i>
                      <?php echo e(site_settings('phone')); ?>

                    </a>

                    <span class="contact-info-item">
                      <i class="bi bi-geo-alt"></i>
                      <?php echo e(site_settings('address')); ?>

                    </span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        
        <div class="copy-right">
          <p>&copy; <?php echo e(site_settings('copyright')); ?></p>
          <ul>
            <?php $__currentLoopData = $pages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li>
                    <a target="_blank" href="<?php echo e(route('page',[Str::slug(getArrayValue(@$page->section_value, 'title')),$page->id])); ?>" class="footer-menu"><?php echo e(getTranslatedArrayValue(@$page->section_value, 'title')); ?></a>
                </li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
          </ul>
        </div>
      </div>
    </div>
  </div>
</footer>
<?php /**PATH /home/gghmvqpi/gdcs.in/src/resources/views/frontend/themes/denim/sections/footer.blade.php ENDPATH**/ ?>