<?php
/**
 * Section: Reviews 3
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section" style="background-color: #221F1C;">
	<div class="uk-container">
		<?php if ( get_sub_field( 'heading' ) ) : ?><h3 class="uk-text-center title-minus-margin" style="color: #0af;"><?php dd_text( 'heading' ); ?></h3><?php endif; ?>

		<div class="uk-container">
			<div class="uk-grid uk-child-width-1-3@m uk-child-width-1-1@s uk-grid-small" uk-grid>
				<?php while ( have_rows( 'items' ) ) : the_row(); ?>
<div>
					<div class="testimonial-card">
						<?php while ( have_rows( 'sub_images' ) ) : the_row(); ?>
<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" class="<?php dd_attr( 'css_class' ); ?>"><?php endif; ?>
						<?php endwhile; ?>
						<div class="testimonial-content">
							<?php the_sub_field( 'text' ); ?>
						</div>
						<?php if ( get_sub_field( 'text_2' ) ) : ?><p class="client-testimonial"><?php dd_text( 'text_2' ); ?></p><?php endif; ?>
					</div>
				</div>
				<?php endwhile; ?>
			</div>
		</div>

		<div class="uk-text-center" style="margin-top: 80px;">
			<?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" class="uk-button uk-button-primary"><?php dd_link_title( 'link' ); ?></a><?php endif; ?>
		</div>
	</div>
</div>
