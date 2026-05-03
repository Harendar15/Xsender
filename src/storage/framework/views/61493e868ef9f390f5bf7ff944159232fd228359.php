<?php $__env->startSection('content'); ?>
    <?php echo $__env->make($themeManager->view('blog.section.breadcrumb_banner'), ['title' => $title], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <section class="blog pt-120">
      <div class="container-fluid container-wrapper">
        <div class="row g-0 justify-content-center">
          <div class="col-xl-10">
            <div class="blog-detail">
              <div class="detail-img fade-item">
                 <img src="<?php echo e(showImage(config("setting.file_path.blog_images.path").'/'.$blog->image,config("setting.file_path.blog_images.size"))); ?>" alt="<?php echo e($blog->image); ?>" />
              </div>

              <h3 class="blog-detail-title title-anim">
                <?php echo e($blog->title); ?>

              </h3>

              <p><?php echo e($blog->created_at->toDayDateTimeString()); ?></p>

              <div class="blog-description">
                <p class="lines-anim">
                   <?php echo $blog->description ?>
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make($themeManager->view('layouts.main'), \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/gghmvqpi/gdcs.in/src/resources/views/frontend/themes/denim/blog/details.blade.php ENDPATH**/ ?>