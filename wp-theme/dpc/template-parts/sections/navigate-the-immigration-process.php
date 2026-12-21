<?php
/**
 * Section: Navigate The Immigration Process
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-position-relative" style="background-image: url('<?php dd_image( 'background_image' ); ?>'); background-size: cover; background-position: left;">
  <div class="overlay-v2"></div>
  <div class="uk-container content">
	<div class="uk-container uk-text-center uk-width-4-5@m" style="padding: 20px;">
	  <?php if ( get_sub_field( 'heading' ) ) : ?><h3 class="uk-margin-remove uk-width-2-3@m" style="display: inline-block; text-align: center;"><?php dd_text( 'heading' ); ?></h3><?php endif; ?>
	  <?php if ( get_sub_field( 'text' ) ) : ?><p class="uk-text-lead" style="color:#fff;"><?php dd_text( 'text' ); ?></p><?php endif; ?>
	  <?php if ( get_sub_field( 'text_2' ) ) : ?><p class="uk-text-lead" style="color:#fff;"><?php dd_text( 'text_2' ); ?></p><?php endif; ?>
	</div>
  </div>
</div>
