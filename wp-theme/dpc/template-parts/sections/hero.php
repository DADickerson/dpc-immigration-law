<?php
/**
 * Section: Hero
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="page-hero" style="background-image:url('<?php dd_image( 'background_image' ); ?>');">
	<div class="page-hero-overlay"></div>
	<div class="uk-container uk-position-relative">
		<?php if ( get_sub_field( 'text' ) ) : ?><p class="uk-text-lead page-hero-eyebrow"><?php dd_text( 'text' ); ?></p><?php endif; ?>
		<?php if ( get_sub_field( 'heading' ) ) : ?><h1 class="uk-text-light page-hero-title"><?php dd_text( 'heading' ); ?></h1><?php endif; ?>
		<?php if ( get_sub_field( 'text_2' ) ) : ?><p class="uk-text-light page-hero-text"><?php dd_text( 'text_2' ); ?></p><?php endif; ?>
		<a href="<?php dd_url( 'link_url' ); ?>" class="uk-button uk-button-primary-v2 uk-margin-top"><?php dd_text( 'text_3' ); ?></a>
	</div>
</div>
