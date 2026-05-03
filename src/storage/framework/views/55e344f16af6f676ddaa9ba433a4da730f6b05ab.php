<?php
    $primary_hex   = (site_settings('primary_color'));
    $primary_text_hex = (site_settings('primary_text_color'));
    $primary_light = hexToRgba($primary_hex);
    $secondary_hex = (site_settings('secondary_color'));
    $trinaryColor  = (site_settings('trinary_color'));
?>
<style>

:root {
  --color-primary: <?php echo e($primary_hex); ?> !important;
  --color-primary-text: <?php echo e($primary_text_hex); ?> !important;
  --color-primary-light: <?php echo e($primary_light); ?> !important;
  --color-secondary: <?php echo e($secondary_hex); ?> !important;
  --color-trinary: <?php echo e($trinaryColor); ?> !important;
  --color-gradient: linear-gradient(
    102deg,
    <?php echo e($trinaryColor); ?> 5.12%,
    <?php echo e($primary_hex); ?> 53.96%,
    <?php echo e($secondary_hex); ?> 90.8%
  );
  --text-gradient: linear-gradient(
    102deg,
    <?php echo e($trinaryColor); ?> 5.12%,
    <?php echo e($primary_hex); ?> 53.96%,
    <?php echo e($secondary_hex); ?> 90.8%
  );
}
</style>
<?php /**PATH /home/gghmvqpi/gdcs.in/src/resources/views/partials/theme.blade.php ENDPATH**/ ?>