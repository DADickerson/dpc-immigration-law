<?php
/**
 * Section: Grid Cards Iii
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-section-tri" style="padding: 40px;">
	<div class="uk-container-alt">
		<div class="uk-padding uk-text-center">
			<?php if ( get_sub_field( 'heading' ) ) : ?><h3 class="uk-margin-remove uk-width-2-3@m" style="display: inline-block; text-align: center; color:#0af;"><?php dd_text( 'heading' ); ?></h3><?php endif; ?>
		</div>
		<div class="uk-grid-large uk-child-width-1-3@m" uk-grid>
			<?php while ( have_rows( 'cards' ) ) : the_row(); ?>
<div>
				<div class="<?php dd_attr( 'css_class' ); ?>">
					<div class="circle">
						<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>"><?php endif; ?>
					</div>
					<p class="<?php dd_attr( 'css_class_2' ); ?>" style="<?php dd_attr( 'style' ); ?>"><?php dd_text( 'text' ); ?></p>
					<?php if ( get_sub_field( 'text_2' ) ) : ?><p class="uk-text-light uk-width-3-4@m"><?php dd_text( 'text_2' ); ?></p><?php endif; ?>
				</div>
			</div>

			<?php endwhile; ?>
		</div>
		<div class="uk-padding uk-text-center">
			<a href="<?php dd_url( 'link_url' ); ?>" class="uk-button uk-button-primary-v2 uk-margin-top"><?php dd_text( 'text' ); ?></a>
		</div>
	</div>
</div>
