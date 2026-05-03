<?php $__env->startSection('content'); ?>
    <?php echo $__env->make($themeManager->view('policy.section.breadcrumb_banner'), ['title' => $title], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <section class="blog pb-130">
        <div class="container-fluid container-wrapper">
          <div class="row justify-content-center">
            <div class="col-xl-8">
              
              <?php echo $description; ?>
            </div>
          </div>
        </div>
      </section>
<?php $__env->stopSection(); ?>
<?php echo $__env->make($themeManager->view('layouts.main'), \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/gghmvqpi/gdcs.in/src/resources/views/frontend/themes/denim/pages/policy.blade.php ENDPATH**/ ?>