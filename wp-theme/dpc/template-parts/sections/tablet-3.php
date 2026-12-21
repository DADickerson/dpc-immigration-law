<?php
/**
 * Section: Tablet 3
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-section-primary uk-visible@s uk-hidden@m" 
		style="position: relative; display: flex; align-items: center; padding: 0; height: 600px; overflow: hidden;">
	
	<div style="width: 40%; padding: 50px; z-index: 2; color: white;">
		<?php if ( get_sub_field( 'heading' ) ) : ?><h1 class="uk-text-light"><?php dd_text( 'heading' ); ?></h1><?php endif; ?>
		<?php if ( get_sub_field( 'text' ) ) : ?><p class="uk-text-lead" style="color:#0af;"><?php dd_text( 'text' ); ?></p><?php endif; ?>
		<?php if ( get_sub_field( 'text_2' ) ) : ?><p class="uk-text-light uk-width-3-4@m">
			<?php dd_text( 'text_2' ); ?>
		</p><?php endif; ?>
		<a href="<?php dd_url( 'link_url' ); ?>" class="uk-button uk-button-primary-v2 uk-margin-top"><?php dd_text( 'text_3' ); ?></a>
	</div>
	
	<div style="width: 100%; height: 55%; position: absolute; bottom: 0; right: 0; overflow: hidden; z-index: 1; display: flex; justify-content: flex-end;">
		<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" style="width: auto; height: 100%; object-fit: contain; margin-right: -35px;"><?php endif; ?>
	</div>
</div>
