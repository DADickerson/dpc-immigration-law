<?php
/**
 * Section: Services
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-background-card">
	<div class="uk-container">
		<?php if ( get_sub_field( 'heading' ) ) : ?><h3 class="uk-text-center" style="color:#0af;"><?php dd_text( 'heading' ); ?></h3><?php endif; ?>
		<div class="uk-grid-medium uk-child-width-1-2@m uk-grid-match uk-margin-medium-top" uk-grid>
			<?php while ( have_rows( 'items' ) ) : the_row(); ?>
<div><div class="es-service">
				<?php if ( get_sub_field( 'heading' ) ) : ?><h3><?php dd_text( 'heading' ); ?></h3><?php endif; ?>
				<?php the_sub_field( 'text' ); ?>
			</div></div>
			<?php endwhile; ?>
		</div>
		<div class="uk-text-center"><a href="<?php dd_url( 'link_url' ); ?>" class="uk-button uk-button-primary-v2 uk-margin-top"><?php dd_text( 'text' ); ?></a></div>
	</div>
</div>
