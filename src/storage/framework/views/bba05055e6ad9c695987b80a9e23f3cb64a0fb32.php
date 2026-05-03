<!DOCTYPE html>
<html 
    lang="<?php echo e(App::getLocale()); ?>" 
    dir="<?php echo e(site_settings('theme_dir', \App\Enums\StatusEnum::FALSE->status()) == \App\Enums\StatusEnum::FALSE->status() 
                ? 'ltr' 
                : 'rtl'); ?>" 
    class="is-loading">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="color-scheme" content="light dark" />
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <meta name="base-url" content="<?php echo e(url('')); ?>">

    <?php echo $__env->make('partials.content.additional.header.meta_content', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    
    <title><?php echo e(site_settings('site_name')); ?> - <?php echo e(@$title); ?></title>
    <link rel="shortcut icon" 
        href="<?php echo e(showImage(config('setting.file_path.favicon.path').'/'.site_settings('favicon'),config('setting.file_path.favicon.size'))); ?>" 
        type="image/x-icon">
        <script>
            (function() {
                // Language RTL states from PHP
                window.languageRtlStates = <?php echo getLanguageRtlStates(); ?>;
                
                // Current language
                window.currentLanguage = "<?php echo e(app()->getLocale()); ?>";

                // Get stored data immediately
                const siteDataJSON = localStorage.getItem("siteData");
                const storedData = siteDataJSON ? JSON.parse(siteDataJSON) :
                { lang: window.currentLanguage, dir: "ltr" };
                
                // Determine direction based on current language
                const currentLang = window.currentLanguage;
                const autoDir = window.languageRtlStates[currentLang] ? "rtl" : "ltr";
                
                // Use auto-determined direction if language changed or no stored direction
                const finalDir = (storedData.lang !== currentLang) ? autoDir : storedData.dir;
                
                // Set direction and theme on html element immediately
                document.documentElement.setAttribute("dir", finalDir);
                document.documentElement.setAttribute("lang", currentLang);
        
                // Store asset URLs for later use
                window.assetUrls = {
                    bootstrapLtr: "<?php echo e($themeManager->asset('css/bootstrap.min.css')); ?>",
                    bootstrapRtl: "<?php echo e($themeManager->asset('css/bootstrap.rtl.min.css')); ?>"
                };

                const cssFile = finalDir === "rtl" 
                    ? window.assetUrls.bootstrapRtl 
                    : window.assetUrls.bootstrapLtr;

                const link = document.createElement('link');
                link.rel = 'stylesheet';
                link.type = 'text/css';
                link.href = cssFile;
                link.id = 'bootstrap-css';
                document.head.appendChild(link);

                // Update localStorage with current language and direction
                const updatedData = { ...storedData, lang: currentLang, dir: finalDir };
                localStorage.setItem("siteData", JSON.stringify(updatedData));

            })();
        </script>
    <link rel="stylesheet" href="<?php echo e($themeManager->asset('css/bootstrap.min.css')); ?>" id="bootstrap-css">
    <link rel="stylesheet" href="<?php echo e($themeManager->asset('css/bootstrap-icons.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e($themeManager->asset('css/swiper-bundle.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e($themeManager->asset('css/dimbox.min.css')); ?>">
    <link rel="stylesheet" href="<?php echo e($themeManager->asset('css/main.css')); ?>">
    <link rel="stylesheet" href="<?php echo e($themeManager->asset('css/toastr.css')); ?>">

    <?php echo $__env->make('partials.theme', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    
    <script>
        window.cssPathsConfig = {
            ltr: "<?php echo e($themeManager->asset('css/bootstrap.min.css')); ?>",
            rtl: "<?php echo e($themeManager->asset('css/bootstrap.rtl.min.css')); ?>"
        };
    </script>
</head>
<body>

    <?php if(!isUserAuthRoute()): ?>
        <?php echo $__env->make($themeManager->view('sections.topbar'), \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php endif; ?>
    <div id="smooth-wrapper">
        <div id="smooth-content">
            <main>
                <?php echo $__env->yieldContent('content'); ?>
            </main>
            <?php if(!isUserAuthRoute()): ?>
                <?php echo $__env->make($themeManager->view('sections.footer'), \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <?php endif; ?>
        </div>
    </div>
    
    <script src="<?php echo e($themeManager->asset('js/bootstrap.bundle.min.js')); ?>"></script>
    <script src="<?php echo e($themeManager->asset('js/jquery-3.7.1.min.js')); ?>"></script>
    <script src="<?php echo e($themeManager->asset('js/toastr.js')); ?>"></script>
    <script src="<?php echo e($themeManager->asset('js/swiper-bundle.min.js')); ?>"></script>
    <script src="<?php echo e($themeManager->asset('js/dimbox.min.js')); ?>"></script>
    <script src="<?php echo e($themeManager->asset('js/gsap.min.js')); ?>"></script>
    <script src="<?php echo e($themeManager->asset('js/ScrollTrigger.min.js')); ?>"></script>
    <script src="<?php echo e($themeManager->asset('js/ScrollSmoother.min.js')); ?>"></script>
    <script src="<?php echo e($themeManager->asset('js/SplitText.min.js')); ?>"></script>
    <script src="<?php echo e($themeManager->asset('js/animation-init.js')); ?>"></script>
    <script src="<?php echo e($themeManager->asset('js/theme-setting.js')); ?>"></script>
    <script src="<?php echo e($themeManager->asset('js/app.js')); ?>"></script>
    
    <?php echo $__env->make('partials.notify', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->yieldPushContent('script-push'); ?>
</body>
</html><?php /**PATH /home/gghmvqpi/gdcs.in/src/resources/views/frontend/themes/denim/layouts/main.blade.php ENDPATH**/ ?>