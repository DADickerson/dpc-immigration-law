<?php
/**
 * Section: Guide 3
 */

defined( 'ABSPATH' ) || exit;
?>
<div style="background-color: #221F1C; padding: 40px 0; border-top: 1px solid #fff;">
	<div class="uk-container">
		<?php if ( get_sub_field( 'heading' ) ) : ?><h3 class="uk-text-center" style="color: #0af;"><?php dd_text( 'heading' ); ?></h3><?php endif; ?>
		
		<div class="uk-text-center">
			<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" style="max-width: 60%; height: auto; margin-top: 20px;"><?php endif; ?>
		</div>

		<div class="uk-text-center uk-align-center uk-width-3-5@m" style="margin-top: 50px;">
			<?php if ( get_sub_field( 'text' ) ) : ?><p class="" style="color: #fff;"><?php dd_text( 'text' ); ?> </p><?php endif; ?>
				
			<?php if ( get_sub_field( 'text_2' ) ) : ?><p class="" style="color: #fff;"><?php dd_text( 'text_2' ); ?></p><?php endif; ?>
		</div>

		<div class="uk-text-center" style="margin-top: 20px;">
			<?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" class="uk-button uk-button-primary"><?php dd_link_title( 'link' ); ?></a><?php endif; ?>
		</div>
	</div>
</div>
