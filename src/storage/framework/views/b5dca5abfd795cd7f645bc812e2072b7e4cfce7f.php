<?php $__env->startSection('content'); ?>
    <?php echo $__env->make($themeManager->view('blog.section.breadcrumb_banner'), ['title' => $title], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    
    <section class="blog pt-120">
        <div class="container-fluid container-wrapper">
        <div class="row gx-xxl-5 g-4">
            <?php $__empty_1 = true; $__currentLoopData = $blogs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $blog): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="col-xl-4 col-md-6 fade-item">
                <div class="blog-card">
                    <div class="blog-img">
                        <img src="<?php echo e(showImage(config("setting.file_path.blog_images.path").'/'.@$blog->image, config("setting.file_path.blog_images.size"))); ?>" alt="blog" />
                    </div>

                    <a href="<?php echo e(route('blog', ['uid' => $blog->uid])); ?>" class="blog-title">
                    <h4><?php echo e($blog->title); ?></h4>
                    </a>
                    <p class="fs-14 mt-2">
                    <?php echo e((limit_html_descriptions(text: $blog->description, ellipsis: true))); ?>

                    </p>

                    <a href="<?php echo e(route("blog")); ?>" class="blog-view-more-btn">
                    <span><?php echo e(translate("View more")); ?></span>
                    <i class="bi bi-chevron-right fs-14"></i>
                    </a>
                </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="col-12">
                    <p><?php echo e(translate("No blogs found.")); ?></p>
                </div>
            <?php endif; ?>
        </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>
<?php echo $__env->make($themeManager->view('layouts.main'), \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/gghmvqpi/gdcs.in/src/resources/views/frontend/themes/denim/blog/list.blade.php ENDPATH**/ ?>