<?php
/**
 * Section: Header
 */

defined( 'ABSPATH' ) || exit;
?>
<header class="uk-background-tri header header-border" style="" uk-sticky="top: 0; animation: uk-animation-slide-top">
	<div class="uk-container">
		<div class="uk-grid-small uk-flex-middle" uk-grid>
			<div class="uk-width-1-4@m uk-flex uk-flex-left logo uk-padding-xsmall header-image" style="margin-right: auto;">  
				<a href="<?php dd_url( 'link_url' ); ?>">
					<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" style="width:55%;" alt="<?php dd_alt( 'image' ); ?>"><?php endif; ?>
				</a>
			</div>
			
			<div class="uk-width-1-4@m"></div>

			<div class="uk-width-auto@m uk-flex uk-flex-center uk-text-center ipad-pro"> 
				
				<div class="language-links">
					<?php while ( have_rows( 'links' ) ) : the_row(); ?>
<?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" class="<?php dd_attr( 'css_class' ); ?>" lang="<?php dd_attr( 'lang' ); ?>"><?php dd_link_title( 'link' ); ?></a><?php endif; ?>
					<?php endwhile; ?>
				</div>
				
				<a href="<?php dd_url( 'link_url_2' ); ?>" class="<?php dd_attr( 'css_class' ); ?>">
					<?php dd_text( 'text' ); ?>
				</a>
			</div>
		</div>
	</div>
</header>
