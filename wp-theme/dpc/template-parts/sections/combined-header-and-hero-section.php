<?php
/**
 * Section: Combined Header And Hero Section
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="hero-section uk-padding">
	<header class="uk-container header header-border hero-variant-header">
		<div class="uk-grid-small uk-flex-middle" uk-grid>
			<div class="uk-width-1-4@m uk-flex uk-flex-left logo uk-padding-xsmall" style="margin-right: auto;">  
				<a href="<?php dd_url( 'link_url' ); ?>">
					<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" style="width:55%;" alt="<?php dd_alt( 'image' ); ?>"><?php endif; ?>
				</a>
			</div>

			<div class="uk-width-1-4@m"></div>

			<div class="uk-width-auto@m uk-flex uk-flex-center uk-text-center"> 
				<a href="<?php dd_url( 'link_url_2' ); ?>" class="uk-button uk-nav-button" style="padding: 5px 50px; font-size: 14px;">
					<?php dd_text( 'text' ); ?>
				</a>
			</div>
		</div>
	</header>

	<div class="center-content">
		<div style="max-width: 600px; padding: 20px;">
			<?php if ( get_sub_field( 'heading' ) ) : ?><h1><?php dd_text( 'heading' ); ?></h1><?php endif; ?>
			<?php if ( get_sub_field( 'text_2' ) ) : ?><p class="uk-text-lead"><?php dd_text( 'text_2' ); ?></p><?php endif; ?>
			<?php if ( get_sub_field( 'text_3' ) ) : ?><p class="uk-text-light uk-margin-large-top"><?php dd_text( 'text_3' ); ?></p><?php endif; ?>
			<?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>" uk-scroll class="uk-button uk-button-primary uk-margin-top"><?php dd_link_title( 'link' ); ?></a><?php endif; ?>
		</div>
	</div>
</div>
<style>
	/* Styles for the sticky header */
	.header {
		position: sticky;
		top: 0;
		z-index: 10;
		background-color: rgba(0, 0, 0, 0);
	}

	.header .uk-nav-button {
		background-color: rgba(0, 0, 0, 0.65) !important; 
		border-color: #00a8ff !important; 
		color: #00a8ff !important;  
	}

	.header .uk-nav-button:hover {
		background-color: #00a8ff !important;  
		border-color: #00a8ff !important; 
		color: #505050 !important;  
	}

	/* Hero Section Styling */
	.hero-section {
		background-image: url('<?php echo esc_url( dd_asset( 'images/hero-next.jpg' ) ); ?>'); 
		background-size: cover;
		background-position: center;
		color: white;
		height: 600px; 
		position: relative;
	}

	.hero-section .center-content {
		display: flex;
		align-items: center;
		justify-content: center;
		text-align: center;
		height: 100%;
	}

	.hero-section h1 {
		margin-bottom: 20px;
	}

	.hero-section p {
		margin-bottom: 20px;
	}

	.hero-section .uk-button-primary {
		background-color: rgba(0, 123, 255, 0) !important; 
		border-color: #00a8ff;  
		color: #00a8ff !important;  
	}

	.hero-section .uk-button-primary:hover {
		background-color: rgba(0, 86, 179, 0) !important;  
		border-color: #00a8ff;  
		color: #00a8ff !important;  
	}
</style>
