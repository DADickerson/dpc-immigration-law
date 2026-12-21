<?php
/**
 * Section: Download 3
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-section-secondary" style="padding: 40px 0;">
	<div class="uk-container">
		<div class="uk-grid uk-flex-middle uk-grid-small" uk-grid>
			<div class="uk-width-1-2@m" style="text-align:center;">
				<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" style="max-width: 40%; height: auto;"><?php endif; ?>
			</div>

			<div class="uk-width-1-2@m" style="padding-left: -50px;">
				<?php if ( get_sub_field( 'heading' ) ) : ?><h3 class="" style="color: #0af; margin-top:20px;"><?php dd_text( 'heading' ); ?></h3><?php endif; ?>
				<?php if ( get_sub_field( 'text' ) ) : ?><p style="color: #fff;"><?php dd_text( 'text' ); ?></p><?php endif; ?>

				<?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" download class="uk-button uk-button-primary uk-margin-small-top" style="margin-top:20px;"><?php dd_link_title( 'link' ); ?></a><?php endif; ?>
			</div>
		</div>
	</div>
</div>
