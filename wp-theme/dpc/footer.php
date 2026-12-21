<?php
/**
 * Site footer. Edit it under Site Settings.
 */

defined( 'ABSPATH' ) || exit;
?>
<?php
if ( ! dd_hide( 'footer' ) ) :
	while ( have_rows( 'footer', 'option' ) ) :
		the_row();
		?>
<footer class="uk-section uk-section-tri uk-section-small uk-text-center site-footer" style="border-top: 1px solid #fff;">
	<div class="uk-container">
		<a href="<?php dd_url( 'link_url' ); ?>"><?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" class="uk-margin-bottom footer-logo"><?php endif; ?></a>
		<?php if ( get_sub_field( 'text' ) ) : ?><p class="uk-text-small footer-contact">
			<?php dd_text( 'text' ); ?>
		</p><?php endif; ?>
		<ul class="footer-links">
			<?php while ( have_rows( 'items' ) ) : the_row(); ?>
<li><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></li>
			<?php endwhile; ?>
			<?php while ( have_rows( 'items_2' ) ) : the_row(); ?><li><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" target="_blank" rel="noopener"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></li><?php endwhile; ?>
			<?php while ( have_rows( 'items_3' ) ) : the_row(); ?><li><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></li><?php endwhile; ?>
			<?php while ( have_rows( 'items_4' ) ) : the_row(); ?><li><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" lang="es"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></li><?php endwhile; ?>
		</ul>
		<?php if ( get_sub_field( 'text_2' ) ) : ?><p class="footer-disclaimer"><?php dd_text( 'text_2' ); ?></p><?php endif; ?>
		<p class="footer" style="color:#fff;"><?php dd_text( 'text_3' ); ?> <span data-current-year><?php dd_text( 'text_4' ); ?></span><?php dd_text( 'text_5' ); ?></p>
	</div>
</footer>


		<?php
	endwhile;
endif;
?>
<?php wp_footer(); ?>
</body>
</html>
