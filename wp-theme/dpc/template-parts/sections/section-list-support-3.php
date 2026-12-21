<?php
/**
 * Section: Section List Support 3
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-background-secondary">
	<div class="uk-container">
		<div class="uk-grid uk-flex-middle" uk-grid>
			<div class="uk-width-3-5@m uk-flex uk-flex-center uk-flex-middle">
				<div>
					<?php if ( get_sub_field( 'heading' ) ) : ?><h3 class="uk-margin-remove" style="text-align: left;"><?php dd_text( 'heading' ); ?> </h3><?php endif; ?>
					<?php if ( get_sub_field( 'text' ) ) : ?><p style="color:#fff;"><?php dd_text( 'text' ); ?></p><?php endif; ?>
					<div>
						<?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" class="uk-button uk-button-primary uk-margin-top"><?php dd_link_title( 'link' ); ?></a><?php endif; ?>
					</div>
				</div>
			</div>

			<div class="uk-width-1-3@m uk-flex uk-flex-center uk-flex-middle">
				<ul class="uk-list uk-list-divider">
					<?php while ( have_rows( 'items' ) ) : the_row(); ?>
<li>
						<div style="display: flex; align-items: center;">
							<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" style="width: 60px; margin-right: 10px;"><?php endif; ?>
							<?php if ( get_sub_field( 'text' ) ) : ?><p style="color:#fff;"><?php dd_text( 'text' ); ?></p><?php endif; ?>
						</div>
					</li>
					<?php endwhile; ?>
				</ul>
			</div>
		</div>
	</div>
</div>
