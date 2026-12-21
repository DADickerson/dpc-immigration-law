<?php
/**
 * Section: Desktop
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-section-tri uk-visible@m" style="position: relative; display: flex; align-items: center; padding: 0; height: 600px; border-top: 1px solid #fff;">
  <div style="width: 45%; padding: 50px; z-index: 2; color: white;">
	<?php if ( get_sub_field( 'text' ) ) : ?><p class="uk-text-lead" style="color:#0af;"><?php dd_text( 'text' ); ?></p><?php endif; ?>
	<?php if ( get_sub_field( 'heading' ) ) : ?><h1 class="uk-text-light" style="font-size:3.0em;"><?php dd_text( 'heading' ); ?></h1><?php endif; ?>
	
	<?php if ( get_sub_field( 'text_2' ) ) : ?><p class="uk-text-light uk-margin-top uk-width-5-6@m"><?php dd_text( 'text_2' ); ?></p><?php endif; ?>
	<a href="<?php dd_url( 'link_url' ); ?>" class="uk-button uk-button-primary-v2 uk-margin-top"><?php dd_text( 'text_3' ); ?></a>
	
  </div>
  
  <div style="width: 50%; height: 100%; position: absolute; top: 0; right: 0; overflow: hidden; z-index: 1;">
	<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" style="width: 100%; height: 100%; object-fit: cover;"><?php endif; ?>
  </div>
</div>
