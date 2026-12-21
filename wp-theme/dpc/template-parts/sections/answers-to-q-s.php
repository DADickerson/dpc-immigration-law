<?php
/**
 * Section: Answers To Q S
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-section-tri" style="padding: 40px 0;">
	<div class="uk-container">
		<?php if ( get_sub_field( 'heading' ) ) : ?><h3 class="uk-text-center" style="color: #0af; margin-bottom: 40px;"><?php dd_text( 'heading' ); ?></h3><?php endif; ?>
		
		<div class="uk-flex uk-flex-center" style="justify-content: center;">
			<ul class="uk-list uk-list-divider" style="max-width: 800px; width: 100%;">
				<?php while ( have_rows( 'items' ) ) : the_row(); ?>
<li>
					<div class="uk-flex uk-flex-column uk-align-center" style="align-items: center;">
						<?php if ( get_sub_field( 'heading' ) ) : ?><h3 class="uk-text-center uk-margin-remove-bottom uk-margin-small-top" style="color:#0af;font-size:1.55em;"><?php dd_text( 'heading' ); ?></h3><?php endif; ?>
						<?php if ( get_sub_field( 'text' ) ) : ?><p class="uk-text-center uk-margin-large-bottom" style="color:#fff;">
							<?php dd_text( 'text' ); ?>
						</p><?php endif; ?>
					</div>
				</li>
				
				<?php endwhile; ?>

			</ul>
		</div>
		
		<div class="uk-text-center" style="margin-top: 20px;">
			<a href="<?php dd_url( 'link_url' ); ?>" class="uk-button uk-button-primary-v2 uk-margin-top"><?php dd_text( 'text' ); ?></a>
		</div>
	</div>
</div>
