<?php
/**
 * Section: Grid Icons
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-section-tri">
	<div class="uk-container">
		<div class="uk-grid-large uk-child-width-1-3@m uk-text-center" uk-grid>
			<?php while ( have_rows( 'items' ) ) : the_row(); ?>
<div>
				<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" class="es-icon"><?php endif; ?>
				<?php if ( get_sub_field( 'heading' ) ) : ?><h3 class="es-feature-title"><?php dd_text( 'heading' ); ?></h3><?php endif; ?>
				<?php if ( get_sub_field( 'text' ) ) : ?><p class="uk-text-light"><?php dd_text( 'text' ); ?></p><?php endif; ?>
			</div>
			<?php endwhile; ?>
		</div>
	</div>
</div>
