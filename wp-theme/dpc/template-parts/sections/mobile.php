<?php
/**
 * Section: Mobile
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-section-tri uk-padding-remove uk-hidden@s" style="position: relative;">
  <div class="uk-container">
	<div class="uk-grid uk-grid-large uk-flex-middle" uk-grid>
	  <div class="uk-width-1-2@s uk-width-1-2@m uk-width-1-2@l uk-padding-large" style="color: white;">
		<?php if ( get_sub_field( 'text' ) ) : ?><p class="uk-text-lead" style="color:#0af;"><?php dd_text( 'text' ); ?></p><?php endif; ?>
		<?php if ( get_sub_field( 'heading' ) ) : ?><h1 class="uk-text-light"><?php dd_text( 'heading' ); ?></h1><?php endif; ?>
		
		<p class="<?php dd_attr( 'css_class' ); ?>"><?php dd_text( 'text_2' ); ?></p>
		<a href="<?php dd_url( 'link_url' ); ?>" class="uk-button uk-button-primary-v2 uk-margin-top"><?php dd_text( 'text_3' ); ?></a>
	  </div>
	  
	  <div class="uk-width-1-2@s uk-width-1-2@m uk-width-1-2@l uk-position-relative">
		<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" class="uk-width-1-1 uk-height-1-1 uk-object-cover"><?php endif; ?>
	  </div>
	</div>
  </div>
</div>
