<?php
/**
 * Section: Download
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="<?php dd_attr( 'css_class' ); ?>" style="<?php dd_attr( 'style' ); ?>">
	<div class="uk-container">
		<div class="uk-grid uk-flex-middle uk-grid-small" uk-grid>
			<div class="uk-width-1-2@m" style="text-align:center;">
				<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" style="max-width: 40%; height: auto;"><?php endif; ?>
			</div>

			<div class="uk-width-1-2@m" style="padding-left: -50px;">
				<?php if ( get_sub_field( 'heading' ) ) : ?><h3 class="" style="color: #0af; margin-top:20px;"><?php dd_text( 'heading' ); ?></h3><?php endif; ?>
				<?php if ( get_sub_field( 'text' ) ) : ?><p style="color: #fff;"><?php dd_text( 'text' ); ?></p><?php endif; ?>

				<a href="<?php dd_url( 'link_url' ); ?>" class="uk-button uk-button-primary-v2 uk-margin-top" target="_blank" rel="noopener">
					<?php dd_text( 'text_2' ); ?>
				</a>
			</div>
		</div>
	</div>
</div>
