<header class="header">
    <div class="container-fluid container-wrapper">
      <div class="header-wrapper">
        <div class="header-left">
          <a href="<?php echo e(url('/')); ?>" class="logo-wrapper">
            <img src="<?php echo e(showImage(config('setting.file_path.site_logo.path').'/'.site_settings('site_logo'),config('setting.file_path.site_logo.size'))); ?>" alt="logo" />
          </a>
        </div>

        <div class="header-middle">
          <div class="sidebar">
            <div class="sidebar-logo">
              <img src="<?php echo e(showImage(config('setting.file_path.site_logo.path').'/'.site_settings('site_logo'),config('setting.file_path.site_logo.size'))); ?>" alt="logo" />
            </div>

            <div class="sidebar-menu-wrapper">
              <nav>
                <ul>
                  <li>
                    <a href="<?php echo e(route("service")); ?>" class="menu-link <?php echo e(request()->routeIs('service') ? 'active' : ''); ?>"><?php echo e(translate("Our Services")); ?></a>
                  </li>

                  <li>
                    <a href="<?php echo e(route("about")); ?>" class="<?php echo e(request()->routeIs('about') ? 'active' : ''); ?> menu-link"><?php echo e(translate("About Us")); ?></a>
                  </li>

                  <li>
                    <a href="<?php echo e(route("blog")); ?>" class="<?php echo e(request()->routeIs('blog') ? 'active' : ''); ?> menu-link"><?php echo e(translate("Blogs")); ?></a>
                  </li>

                  <li>
                    <a href="<?php echo e(route("pricing")); ?>" class="<?php echo e(request()->routeIs('pricing') ? 'active' : ''); ?> menu-link"><?php echo e(translate("Pricing")); ?></a>
                  </li>

                  <li>
                    <a href="<?php echo e(route("contact")); ?>" class="<?php echo e(request()->routeIs('contact') ? 'active' : ''); ?> menu-link"><?php echo e(translate("Contact")); ?></a>
                  </li>
                </ul>
              </nav>

              <div class="d-lg-none align-items-start align-items-lg-center gap-3 d-flex flex-column mt-80">
                <a href="<?php echo e(route('login')); ?>" class="i-btn btn--primary outline btn--xl pill w-100">
                  <?php echo e(translate("Sign in")); ?>

                </a>
                <?php if(site_settings("onboarding_bonus") == \App\Enums\StatusEnum::TRUE->status()): ?>
                <a href="<?php echo e(route('login')); ?>" class="i-btn btn--primary btn--xl pill w-100">
                  <?php echo e(translate("Try Free")); ?>

                </a>
                <?php endif; ?>
              </div>
            </div>
          </div>
        </div>

        <div class="header-right">
          <button class="icon-btn btn-lg dark-soft circle fs-22 btn-ghost theme-toggle" id="theme-toggle">
            <i class="bi bi-moon-fill"></i>
          </button>

          <div class="lang-dropdown">
              <div class="icon-btn btn-lg dark-soft circle btn-ghost dropdown-toggle" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                   <span class="flag-img">
                      <img class="lang-image" src="<?php echo e(asset('assets/theme/global/images/flags/' . App::getLocale() . '.svg')); ?>" alt="<?php echo e(App::getLocale()); ?>" />
                  </span>
              </div>
              <div class="dropdown-menu dropdown-menu-end">
                  <ul>
                      <?php $__currentLoopData = $top_bar_languages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $language): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                          <li>
                              <a class="pointer language-switch" data-lang-id="<?php echo e($language->id); ?>" data-lang-code="<?php echo e($language->code); ?>" onclick="changeLang('<?php echo e($language->id); ?>', '<?php echo e($language->code); ?>')">
                                  <i class="flag-icon-<?php echo e($language->code); ?> flag-icon flag-icon-squared rounded-circle"></i>
                                  <?php echo e($language->name); ?>

                              </a>
                          </li>
                      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                  </ul>
              </div>
          </div>

          <div class="d-lg-flex align-items-center gap-4 d-none">
            <a href="<?php echo e(route('login')); ?>" class="fs-16 fw-semibold text-dark">
              <?php echo e(translate("Sign in")); ?>

            </a>
            <?php if(site_settings("onboarding_bonus") == \App\Enums\StatusEnum::TRUE->status()): ?>
            <a href="<?php echo e(route('login')); ?>" class="i-btn btn--primary btn--xl pill"> <?php echo e(translate("Try Free")); ?> </a>
            <?php endif; ?>
          </div>

          <button class="d-lg-none icon-btn btn-lg primary-solid circle" id="menu-btn">
            <i class="bi bi-list"></i>
          </button>
        </div>
      </div>
    </div>
     <script>
        function changeLang(val, code) {
            fetch("<?php echo e(route('language.change')); ?>/" + val, {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.status) {
                    localStorage.setItem('app_language', data.lang_code);
                    window.location.reload();
                } else {
                    console.error('Language change failed:', data.message);
                }
            })
            .catch(error => console.error('Error:', error));
        }
    </script>
</header><?php /**PATH /home/gghmvqpi/gdcs.in/src/resources/views/frontend/themes/denim/sections/topbar.blade.php ENDPATH**/ ?>