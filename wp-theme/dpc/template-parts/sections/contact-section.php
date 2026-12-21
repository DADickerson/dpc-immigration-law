<?php
/**
 * Section: Contact Section
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="uk-section uk-section-tri contact-section" style="border-top: 1px solid #fff;">
	<div class="uk-container">
		<div class="uk-grid-large" uk-grid>
			<div class="uk-width-3-5@m">
				<?php if ( get_sub_field( 'text' ) ) : ?><p class="uk-text-lead page-hero-eyebrow"><?php dd_text( 'text' ); ?></p><?php endif; ?>
				<?php if ( get_sub_field( 'heading' ) ) : ?><h1 class="uk-text-light page-hero-title"><?php dd_text( 'heading' ); ?></h1><?php endif; ?>
				<?php if ( get_sub_field( 'text_2' ) ) : ?><p class="uk-text-light"><?php dd_text( 'text_2' ); ?></p><?php endif; ?>

				<form action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post" id="consult-form" class="consult-form uk-grid-small" uk-grid>
<?php dd_form_fields(); ?>
					<div class="uk-width-1-2@s">
						<label class="consult-label" for="cf-name">Full name</label>
						<input class="uk-input" id="cf-name" name="name" type="text" autocomplete="name" required>
					</div>
					<div class="uk-width-1-2@s">
						<label class="consult-label" for="cf-phone">Phone</label>
						<input class="uk-input" id="cf-phone" name="phone" type="tel" autocomplete="tel" required>
					</div>
					<div class="uk-width-1-2@s">
						<label class="consult-label" for="cf-email">Email</label>
						<input class="uk-input" id="cf-email" name="email" type="email" autocomplete="email" required>
					</div>
					<div class="uk-width-1-2@s">
						<label class="consult-label" for="cf-lang">Preferred language</label>
						<select class="uk-select" id="cf-lang" name="language">
							<option value="en">English</option>
							<option value="es">Espa&ntilde;ol</option>
						</select>
					</div>
					<div class="uk-width-1-1">
						<label class="consult-label" for="cf-type">What do you need help with?</label>
						<select class="uk-select" id="cf-type" name="case_type" required>
							<option value="">Choose one</option>
							<option value="family">Family-based immigration (spouse, child, parent, sibling)</option>
							<option value="employment">Employment-based immigration / work authorization</option>
							<option value="employer">I&rsquo;m an employer sponsoring an employee</option>
							<option value="other">Something else</option>
						</select>
					</div>
					<div class="uk-width-1-1">
						<label class="consult-label" for="cf-msg">Briefly describe your situation</label>
						<textarea class="uk-textarea" id="cf-msg" name="message" rows="5"></textarea>
					</div>
					<div class="uk-width-1-1">
						<label class="consult-consent"><input class="uk-checkbox" type="checkbox" name="consent" required> I understand that submitting this form does not create an attorney&ndash;client relationship.</label>
					</div>
					<div class="uk-width-1-1">
						<button type="submit" class="uk-button uk-button-primary-v2"><span><b>REQUEST A CONSULTATION</b></span></button>
						<?php if ( get_sub_field( 'text_3' ) ) : ?><p class="consult-thanks" hidden><?php dd_text( 'text_3' ); ?></p><?php endif; ?>
					</div>
				</form>
			</div>

			<div class="uk-width-expand@m">
				<div class="contact-card">
					<?php if ( get_sub_field( 'image' ) ) : ?><img src="<?php dd_image( 'image' ); ?>" alt="<?php dd_alt( 'image' ); ?>" class="contact-card-logo"><?php endif; ?>
					<ul class="contact-list">
						<?php while ( have_rows( 'items' ) ) : the_row(); ?>
<li><span uk-icon="<?php dd_attr( 'uk_icon' ); ?>"></span><?php if ( get_sub_field( 'link' ) ) : ?><a href="<?php dd_link_url( 'link' ); ?>"><?php dd_link_title( 'link' ); ?></a><?php endif; ?></li>
						<?php endwhile; ?>
						<?php while ( have_rows( 'items_2' ) ) : the_row(); ?><li><span uk-icon="icon: location"></span><a href="<?php dd_url( 'link_url' ); ?>" target="_blank" rel="noopener"><?php dd_text( 'text' ); ?></a></li><?php endwhile; ?>
						<?php while ( have_rows( 'items_3' ) ) : the_row(); ?><li><span uk-icon="icon: clock"></span><span><?php dd_text( 'text' ); ?></span></li><?php endwhile; ?>
					</ul>
					<a href="<?php dd_url( 'link_url' ); ?>" target="_blank" rel="noopener" class="uk-button uk-button-primary-v2 uk-margin-small-top"><?php dd_text( 'text_4' ); ?></a>
				</div>
				<div class="contact-card contact-guide">
					<?php if ( get_sub_field( 'image_2' ) ) : ?><img src="<?php dd_image( 'image_2' ); ?>" alt="<?php dd_alt( 'image_2' ); ?>"><?php endif; ?>
					<div>
						<?php if ( get_sub_field( 'text_5' ) ) : ?><p class="contact-guide-title"><?php dd_text( 'text_5' ); ?></p><?php endif; ?>
						<?php the_sub_field( 'text_6' ); ?>
						<a href="<?php dd_url( 'link_url_2' ); ?>" target="_blank" rel="noopener"><?php dd_text( 'text_7' ); ?> <span uk-icon="icon: download; ratio: .8"></span></a>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
