<?php
/**
 * Section: Guide 2
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-section-tri" style="background-color:; padding: 40px 0; border-top: 1px solid #fff;">
	<div class="uk-container">
		<?php if ( get_sub_field( 'heading' ) ) : ?><h3 class="uk-text-center" style="color: #0af;"><?php dd_text( 'heading' ); ?></h3><?php endif; ?>
		
		<div class="uk-text-center">
			<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" style="max-width: 60%; height: auto; margin-top: 20px;"><?php endif; ?>
		</div>

		<div class="uk-text-center uk-align-center uk-width-3-5@m" style="margin-top: 50px;">
			<?php if ( get_sub_field( 'text' ) ) : ?><p class="" style="color: #fff;"><?php dd_text( 'text' ); ?> </p><?php endif; ?>
				
			<?php if ( get_sub_field( 'text_2' ) ) : ?><p class="" style="color: #fff;"><?php dd_text( 'text_2' ); ?></p><?php endif; ?>
				
			<div class="uk-text-center uk-align-center uk-width-4-6@m" style="margin-top: 50px;">
				<?php if ( get_sub_field( 'image_2' ) ) : ?><img src="<?php dd_image( 'image_2' ); ?>" alt="<?php dd_alt( 'image_2' ); ?>" style="max-width: 100%; height: auto;"><?php endif; ?>
			</div>
		</div>
		
		<div class="uk-text-center" style="margin-top: 20px;">
			<?php if ( get_sub_field( 'text_3' ) ) : ?><p style="color: #00a8ff; font-size: 1em;"><?php dd_text( 'text_3' ); ?></p><?php endif; ?>
		</div>
		
		<div class="uk-text-center" style="margin-top: 20px;">
			<a href="<?php dd_url( 'link_url' ); ?>" class="uk-button uk-button-primary-v2 uk-margin-top"><?php dd_text( 'text_4' ); ?></a>
		</div>
	</div>
</div>
