<meta name="description" content="<?php echo e(site_settings("meta_description")); ?>"> 
<meta name="keywords" content="<?php echo e(implode(',', json_decode(site_settings('meta_keywords'), true))); ?>">
<meta property="og:title" content="<?php echo e(site_settings('site_name')); ?>">
<meta property="og:description" content="<?php echo e(site_settings("meta_description")); ?>">
<meta property="og:image" content="<?php echo e(showImage(config('setting.file_path.meta_image.path').'/'.site_settings('meta_image'),config('setting.file_path.meta_image.size'))); ?>">
<meta property="og:url" content="<?php echo e(url('/')); ?>">
<meta name="twitter:card" content="<?php echo e(showImage(config('setting.file_path.meta_image.path').'/'.site_settings('meta_image'),config('setting.file_path.meta_image.size'))); ?>">
<meta name="twitter:title" content="<?php echo e(site_settings('site_name')); ?>">
<meta name="twitter:description" content="<?php echo e(site_settings("meta_description")); ?>">
<meta name="twitter:image" content="<?php echo e(showImage(config('setting.file_path.meta_image.path').'/'.site_settings('meta_image'),config('setting.file_path.meta_image.size'))); ?>"><?php /**PATH /home/gghmvqpi/gdcs.in/src/resources/views/partials/content/additional/header/meta_content.blade.php ENDPATH**/ ?>