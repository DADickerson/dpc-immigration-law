<?php
/**
 * Section: Grid Icons 2
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-section-tri" style="padding: 40px; border-top: 1px solid #fff;">
	<div class="uk-container-alt">
		<div class="uk-grid uk-child-width-1-3@m uk-grid-match" uk-grid>
			<div>
				<div class="uk-card uk-card-body uk-text-center">
					<div class="circle-icon icon-space">
						<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>"><?php endif; ?>
					</div>
					<?php if ( get_sub_field( 'text' ) ) : ?><p class="uk-text-lead icon-space" style="color:#0af;"><?php dd_text( 'text' ); ?></p><?php endif; ?>
					<?php if ( get_sub_field( 'text_2' ) ) : ?><p class="uk-text-light uk-width-1-1 uk-width-3-4@s" style="margin-bottom: 0;">
					  <?php dd_text( 'text_2' ); ?>
					</p><?php endif; ?>
				</div>
			</div>
			<?php while ( have_rows( 'cards' ) ) : the_row(); ?>
<div>
				<div class="uk-card uk-card-body uk-text-center">
					<div class="circle-icon icon-space">
						<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>"><?php endif; ?>
					</div>
					<?php if ( get_sub_field( 'text' ) ) : ?><p class="uk-text-lead icon-space" style="color:#0af;"><?php dd_text( 'text' ); ?></p><?php endif; ?>
					<?php if ( get_sub_field( 'text_2' ) ) : ?><p class="uk-text-light uk-width-1-1 uk-width-3-4@s"><?php dd_text( 'text_2' ); ?></p><?php endif; ?>
				</div>
			</div>
			<?php endwhile; ?>
		</div>
	</div>
</div>
<style>
  .overlay { 
	background-color: rgba(0, 0, 0, 0.65); 
	position: absolute;
	top: 0;
	left: 0;
	right: 0;
	bottom: 0;
	z-index: 1; 
  }
  .overlay-v2 { 
		background-color: rgba(49, 66, 85, .80); 
		position: absolute;
		top: 0;
		left: 0;
		right: 0;
		bottom: 0;
		z-index: 1; 
  }
  .content {
	position: relative;
	z-index: 2; 
  }
</style>
