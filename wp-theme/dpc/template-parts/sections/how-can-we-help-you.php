<?php
/**
 * Section: How Can We Help You
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-section-tri">
	<div class="uk-container">
		<?php if ( get_sub_field( 'heading' ) ) : ?><h3 class="uk-text-center" style="color:#0af;"><?php dd_text( 'heading' ); ?></h3><?php endif; ?>
		<div class="uk-grid-medium uk-child-width-1-2@m uk-grid-match uk-margin-medium-top" uk-grid>
			<?php while ( have_rows( 'items' ) ) : the_row(); ?>
<div>
				<a href="<?php dd_url( 'link_url' ); ?>" class="path-card">
					<div class="path-card-img"><?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>"><?php endif; ?></div>
					<div class="path-card-body">
						<?php if ( get_sub_field( 'heading' ) ) : ?><h3><?php dd_text( 'heading' ); ?></h3><?php endif; ?>
						<?php the_sub_field( 'text' ); ?>
						<span class="path-card-link"><?php dd_text( 'text_2' ); ?> <span uk-icon="icon: arrow-right"></span></span>
					</div>
				</a>
			</div>
			<?php endwhile; ?>
		</div>
	</div>
</div>
