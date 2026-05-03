<section class="blog pt-120">
  <div class="container-fluid container-wrapper">
    <div class="row align-items-center mb-60">
      <div class="col-lg-8 col-6">
        <div class="section-title mb-0">
          <h3 class="title-anim"><?php echo e(getTranslatedArrayValue(@$blog_content->section_value, 'heading')); ?></h3>
        </div>
      </div>

      <div class="col-lg-4 col-6">
        <div class="d-flex align-items-center justify-content-end gap-3">
          <a href="<?php echo e(route('blog')); ?>" class="i-btn btn--primary btn--xl pill">
             <?php echo e(translate("More")); ?> <i class="bi bi-chevron-right fs-14"></i>
          </a>
        </div>
      </div>
    </div>

    <div class="row g-4">
      <?php $__currentLoopData = $blogs->take(3); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $blog): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="col-xl-4 col-md-6 fade-item">
          <div class="blog-card">
            <div class="blog-img">
              <img src="<?php echo e(showImage(config("setting.file_path.blog_images.path").'/'.@$blog->image,config("setting.file_path.blog_images.size"))); ?>" alt="blog" loading="lazy"/>
            </div>

            <a href="<?php echo e(route('blog', ['uid' => $blog->uid])); ?>" class="blog-title">
              <h4><?php echo e($blog->title); ?></h4>
            </a>
            <p class="fs-14 mt-2">
              <?php echo e((limit_html_descriptions(text: $blog->description, ellipsis: true))); ?>

            </p>

            <a href="<?php echo e(route('blog', ['uid' => $blog->uid])); ?>" class="blog-view-more-btn">
              <span><?php echo e(translate("View more")); ?></span>
              <i class="bi bi-chevron-right fs-14"></i>
            </a>
          </div>
        </div>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
  </div>
</section><?php /**PATH /home/gghmvqpi/gdcs.in/src/resources/views/frontend/themes/denim/sections/blog.blade.php ENDPATH**/ ?>