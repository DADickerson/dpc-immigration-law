<?php
/**
 * What can be edited: one entry per section, plus the header and footer.
 * Field keys are added automatically in inc/acf.php.
 */

defined( 'ABSPATH' ) || exit;

function dd_section_layouts() {
	return array(
		'hero' => array( 'label' => 'Hero', 'fields' => array(
			dd_f( 'image', 'background_image', 'Background Image' ),
			dd_f( 'text', 'text', 'Text', 'Immigration Attorney in Gainesville, Florida' ),
			dd_f( 'textarea', 'heading', 'Heading', 'Clear Guidance Through U.S. Immigration' ),
			dd_f( 'textarea', 'text_2', 'Text 2', 'Whether you are bringing your family together or …' ),
			dd_f( 'text', 'link_url', 'Link Url' ),
			dd_f( 'textarea', 'text_3', 'Text 3', 'SCHEDULE A CONSULTATION' ),
		) ),
		'how_can_we_help_you' => array( 'label' => 'How Can We Help You', 'fields' => array(
			dd_f( 'text', 'heading', 'Heading', 'How Can We Help You?' ),
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'text', 'link_url', 'Link Url' ),
				dd_f( 'image', 'image', 'Image' ),
				dd_f( 'text', 'heading', 'Heading', 'Family-Based Immigration' ),
				dd_f( 'wysiwyg', 'text', 'Text' ),
				dd_f( 'text', 'text_2', 'Text 2', 'Learn more' ),
			) ),
		) ),
		'section_list_support' => array( 'label' => 'Section List Support', 'fields' => array(
			dd_f( 'text', 'heading', 'Heading', 'Your Family Matters to Us' ),
			dd_f( 'textarea', 'text', 'Text', 'The uncertainty of whether your family will be to…' ),
			dd_f( 'text', 'link_url', 'Link Url' ),
			dd_f( 'textarea', 'text_2', 'Text 2', 'SCHEDULE A CONSULTATION' ),
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'image', 'image', 'Image' ),
				dd_f( 'textarea', 'text', 'Text', 'Laura dePaz Cabrera is Vice President of the Amer…' ),
			) ),
		) ),
		'reviews' => array( 'label' => 'Reviews', 'fields' => array(
			dd_f( 'text', 'heading', 'Heading', 'What Our Clients Say' ),
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'repeater', 'sub_images', 'Sub Images', array(
					dd_f( 'image', 'image', 'Image' ),
					dd_f( 'attr', 'css_class', 'Css Class', 'quote-marks' ),
				) ),
				dd_f( 'wysiwyg', 'text', 'Text' ),
				dd_f( 'text', 'text_2', 'Text 2', '- José Molinero' ),
			) ),
			dd_f( 'text', 'link_url', 'Link Url' ),
			dd_f( 'textarea', 'text', 'Text', 'SCHEDULE A CONSULTATION' ),
		) ),
		'guide' => array( 'label' => 'Guide', 'fields' => array(
			dd_f( 'text', 'heading', 'Heading', 'Get Legal Residency with Confidence and Clarity' ),
			dd_f( 'image', 'image', 'Image' ),
			dd_f( 'textarea', 'text', 'Text', 'Our firm is committed to lighting the way forward…' ),
			dd_f( 'image', 'image_2', 'Image 2' ),
			dd_f( 'textarea', 'text_2', 'Text 2', 'LAURA DEPAZ CABRERA, FOUNDING PARTNER' ),
			dd_f( 'text', 'link_url', 'Link Url' ),
			dd_f( 'textarea', 'text_3', 'Text 3', 'SCHEDULE A CONSULTATION' ),
		) ),
		'download' => array( 'label' => 'Download', 'fields' => array(
			dd_f( 'attr', 'css_class', 'Css Class', 'uk-section' ),
			dd_f( 'attr', 'style', 'Style', 'background-color:#293543; padding: 40px 0;' ),
			dd_f( 'image', 'image', 'Image' ),
			dd_f( 'text', 'heading', 'Heading', 'Download the Free Guide' ),
			dd_f( 'textarea', 'text', 'Text', 'Are you prepared to take the next step toward ach…' ),
			dd_f( 'text', 'link_url', 'Link Url' ),
			dd_f( 'textarea', 'text_2', 'Text 2', 'DOWNLOAD THE GUIDE' ),
		) ),
		'contact_section' => array( 'label' => 'Contact Section', 'fields' => array(
			dd_f( 'text', 'text', 'Text', 'Schedule a Consultation' ),
			dd_f( 'textarea', 'heading', 'Heading', 'Let’s Talk About Your Case' ),
			dd_f( 'textarea', 'text_2', 'Text 2', 'Tell us a little about your situation and our tea…' ),
			dd_f( 'textarea', 'text_3', 'Text 3', 'Thank you — we received your request and will con…' ),
			dd_f( 'image', 'image', 'Image' ),
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'attr', 'uk_icon', 'Uk Icon', 'icon: receiver' ),
				dd_f( 'link', 'link', 'Link', '(352) 378-3634' ),
			) ),
			dd_f( 'repeater', 'items_2', 'Items 2', array(
				dd_f( 'text', 'link_url', 'Link Url' ),
				dd_f( 'textarea', 'text', 'Text', '4400 NW 23rd Avenue, Suite DGainesville, FL 32606' ),
			) ),
			dd_f( 'repeater', 'items_3', 'Items 3', array(
				dd_f( 'text', 'text', 'Text', 'Hours coming soon' ),
			) ),
			dd_f( 'text', 'link_url', 'Link Url' ),
			dd_f( 'textarea', 'text_4', 'Text 4', 'GET DIRECTIONS' ),
			dd_f( 'image', 'image_2', 'Image 2' ),
			dd_f( 'text', 'text_5', 'Text 5', 'Free guide' ),
			dd_f( 'wysiwyg', 'text_6', 'Text 6' ),
			dd_f( 'text', 'link_url_2', 'Link Url 2' ),
			dd_f( 'text', 'text_7', 'Text 7', 'Download the PDF' ),
		) ),
		'header' => array( 'label' => 'Header', 'fields' => array(
			dd_f( 'text', 'link_url', 'Link Url' ),
			dd_f( 'image', 'image', 'Image' ),
			dd_f( 'repeater', 'links', 'Links', array(
				dd_f( 'link', 'link', 'Link', 'English' ),
				dd_f( 'attr', 'css_class', 'Css Class', 'lang-link' ),
				dd_f( 'attr', 'lang', 'Lang', 'en' ),
			) ),
			dd_f( 'text', 'link_url_2', 'Link Url 2' ),
			dd_f( 'attr', 'css_class', 'Css Class', 'uk-button uk-nav-button' ),
			dd_f( 'textarea', 'text', 'Text', 'PROGRAME UNA CONSULTA' ),
		) ),
		'grid_icons' => array( 'label' => 'Grid Icons', 'fields' => array(
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'image', 'image', 'Image' ),
				dd_f( 'text', 'heading', 'Heading', 'Asesoría legal personalizada' ),
				dd_f( 'textarea', 'text', 'Text', 'Escuchamos su historia y le damos un plan claro p…' ),
			) ),
		) ),
		'services' => array( 'label' => 'Services', 'fields' => array(
			dd_f( 'text', 'heading', 'Heading', '¿Cómo Podemos Ayudarle?' ),
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'text', 'heading', 'Heading', 'Inmigración Familiar' ),
				dd_f( 'wysiwyg', 'text', 'Text' ),
			) ),
			dd_f( 'text', 'link_url', 'Link Url' ),
			dd_f( 'textarea', 'text', 'Text', 'PROGRAME UNA CONSULTA' ),
		) ),
		'guide_english_only' => array( 'label' => 'Guide English Only', 'fields' => array(
			dd_f( 'image', 'image', 'Image' ),
			dd_f( 'text', 'heading', 'Heading', 'Descargue la Guía Gratuita' ),
			dd_f( 'textarea', 'text', 'Text', 'Conozca los errores más comunes que retrasan las …' ),
			dd_f( 'text', 'link_url', 'Link Url' ),
			dd_f( 'textarea', 'text_2', 'Text 2', 'DESCARGAR LA GUÍA' ),
		) ),
		'desktop' => array( 'label' => 'Desktop', 'fields' => array(
			dd_f( 'text', 'text', 'Text', 'Job Offer Secured. Now, Let’s Obtain Work Clearan…' ),
			dd_f( 'textarea', 'heading', 'Heading', 'An Attorney to Help You Secure Authorization to W…' ),
			dd_f( 'textarea', 'text_2', 'Text 2', 'Navigate the paperwork, wait times, and confusing…' ),
			dd_f( 'text', 'link_url', 'Link Url' ),
			dd_f( 'textarea', 'text_3', 'Text 3', 'SCHEDULE A CONSULTATION' ),
			dd_f( 'image', 'image', 'Image' ),
		) ),
		'tablet' => array( 'label' => 'Tablet', 'fields' => array(
			dd_f( 'text', 'text', 'Text', 'Job Offer Secured. Now, Let’s Obtain Work Clearan…' ),
			dd_f( 'textarea', 'heading', 'Heading', 'An Attorney to Help You Secure Authorization to W…' ),
			dd_f( 'textarea', 'text_2', 'Text 2', 'Navigate the paperwork, wait times, and confusing…' ),
			dd_f( 'text', 'link_url', 'Link Url' ),
			dd_f( 'textarea', 'text_3', 'Text 3', 'SCHEDULE A CONSULTATION' ),
			dd_f( 'image', 'image', 'Image' ),
		) ),
		'mobile' => array( 'label' => 'Mobile', 'fields' => array(
			dd_f( 'text', 'text', 'Text', 'Job Offer Secured. Now, Let’s Obtain Work Clearan…' ),
			dd_f( 'textarea', 'heading', 'Heading', 'An Attorney to Help You Secure Authorization to W…' ),
			dd_f( 'attr', 'css_class', 'Css Class', 'uk-text-light uk-margin-large-top uk-width-5-6@m' ),
			dd_f( 'textarea', 'text_2', 'Text 2', 'Navigate the paperwork, wait times, and confusing…' ),
			dd_f( 'text', 'link_url', 'Link Url' ),
			dd_f( 'textarea', 'text_3', 'Text 3', 'SCHEDULE A CONSULTATION' ),
			dd_f( 'image', 'image', 'Image' ),
		) ),
		'grid_icons_2' => array( 'label' => 'Grid Icons 2', 'fields' => array(
			dd_f( 'image', 'image', 'Image' ),
			dd_f( 'textarea', 'text', 'Text', 'Save Time, Reduce Stress' ),
			dd_f( 'text', 'text_2', 'Text 2', 'The immigration process is time intensive, you’ll…' ),
			dd_f( 'repeater', 'cards', 'Cards', array(
				dd_f( 'image', 'image', 'Image' ),
				dd_f( 'text', 'text', 'Text', 'Clear Guidance Through Rapid Policy Change' ),
				dd_f( 'text', 'text_2', 'Text 2', 'We take a hands-on, personal approach to guide yo…' ),
			) ),
		) ),
		'overwhelmed_by_the_changes_to' => array( 'label' => 'Overwhelmed By The Changes To', 'fields' => array(
			dd_f( 'image', 'background_image', 'Background Image' ),
			dd_f( 'text', 'heading', 'Heading', 'Overwhelmed By The Changes To Immigration Law?' ),
			dd_f( 'textarea', 'text', 'Text', 'Immigration policies can change rapidly and the p…' ),
			dd_f( 'text', 'link_url', 'Link Url' ),
			dd_f( 'textarea', 'text_2', 'Text 2', 'SCHEDULE A CONSULTATION' ),
		) ),
		'grid_cards_iii' => array( 'label' => 'Grid Cards Iii', 'fields' => array(
			dd_f( 'text', 'heading', 'Heading', 'Our Process' ),
			dd_f( 'repeater', 'cards', 'Cards', array(
				dd_f( 'attr', 'css_class', 'Css Class', 'uk-card background-card uk-card-body' ),
				dd_f( 'image', 'image', 'Image' ),
				dd_f( 'attr', 'css_class_2', 'Css Class 2', 'uk-text-lead icon-space uk-width-5-6@m' ),
				dd_f( 'attr', 'style', 'Style', 'color:#0af;' ),
				dd_f( 'textarea', 'text', 'Text', 'Schedule a Consultation' ),
				dd_f( 'textarea', 'text_2', 'Text 2', 'No more guesswork. We start by learning your situ…' ),
			) ),
			dd_f( 'text', 'link_url', 'Link Url' ),
			dd_f( 'textarea', 'text', 'Text', 'SCHEDULE A CONSULTATION' ),
		) ),
		'section_list_support_2' => array( 'label' => 'Section List Support 2', 'fields' => array(
			dd_f( 'text', 'heading', 'Heading', 'We Understand You Need Support. The Immigration P…' ),
			dd_f( 'textarea', 'text', 'Text', 'Don’t get lost in the process. Work one-on-one wi…' ),
			dd_f( 'text', 'link_url', 'Link Url' ),
			dd_f( 'textarea', 'text_2', 'Text 2', 'SCHEDULE A CONSULTATION' ),
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'image', 'image', 'Image' ),
				dd_f( 'text', 'text', 'Text', 'Successfully Obtained Work Clearance For Employee…' ),
			) ),
		) ),
		'reviews_2' => array( 'label' => 'Reviews 2', 'fields' => array(
			dd_f( 'text', 'heading', 'Heading', 'How We’ve Helped Others Just Like You' ),
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'repeater', 'sub_images', 'Sub Images', array(
					dd_f( 'image', 'image', 'Image' ),
					dd_f( 'attr', 'css_class', 'Css Class', 'quote-marks' ),
				) ),
				dd_f( 'wysiwyg', 'text', 'Text' ),
				dd_f( 'text', 'text_2', 'Text 2', '- Client Name' ),
			) ),
			dd_f( 'text', 'link_url', 'Link Url' ),
			dd_f( 'textarea', 'text', 'Text', 'SCHEDULE A CONSULTATION' ),
		) ),
		'guide_2' => array( 'label' => 'Guide 2', 'fields' => array(
			dd_f( 'text', 'heading', 'Heading', 'We Guide You Through Every Step' ),
			dd_f( 'image', 'image', 'Image' ),
			dd_f( 'textarea', 'text', 'Text', 'We’ve successfully navigated more than 500 client…' ),
			dd_f( 'textarea', 'text_2', 'Text 2', 'You can rest assured that every detail will be ha…' ),
			dd_f( 'image', 'image_2', 'Image 2' ),
			dd_f( 'textarea', 'text_3', 'Text 3', 'LAURA DEPAZ CABRERA, FOUNDING PARTNER' ),
			dd_f( 'text', 'link_url', 'Link Url' ),
			dd_f( 'textarea', 'text_4', 'Text 4', 'SCHEDULE A CONSULTATION' ),
		) ),
		'answers_to_q_s' => array( 'label' => 'Answers To Q S', 'fields' => array(
			dd_f( 'text', 'heading', 'Heading', 'Answers to Your Questions' ),
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'text', 'heading', 'Heading', 'How long does the immigration process take?' ),
				dd_f( 'textarea', 'text', 'Text', 'The time it takes to complete the immigration pro…' ),
			) ),
			dd_f( 'text', 'link_url', 'Link Url' ),
			dd_f( 'textarea', 'text', 'Text', 'SCHEDULE A CONSULTATION' ),
		) ),
		'desktop_2' => array( 'label' => 'Desktop 2', 'fields' => array(
			dd_f( 'text', 'text', 'Text', 'Immigration Attorney in Gainesville, Florida' ),
			dd_f( 'textarea', 'heading', 'Heading', 'Family-Based Immigration Legal Support' ),
			dd_f( 'textarea', 'text_2', 'Text 2', 'You want your loved ones with you always—without …' ),
			dd_f( 'text', 'link_url', 'Link Url' ),
			dd_f( 'textarea', 'text_3', 'Text 3', 'SCHEDULE A CONSULTATION' ),
			dd_f( 'image', 'image', 'Image' ),
		) ),
		'tablet_2' => array( 'label' => 'Tablet 2', 'fields' => array(
			dd_f( 'text', 'text', 'Text', 'Immigration Attorney in Gainesville, Florida' ),
			dd_f( 'textarea', 'heading', 'Heading', 'Family-Based Immigration Legal Support' ),
			dd_f( 'textarea', 'text_2', 'Text 2', 'You want your loved ones with you always—without …' ),
			dd_f( 'text', 'link_url', 'Link Url' ),
			dd_f( 'textarea', 'text_3', 'Text 3', 'SCHEDULE A CONSULTATION' ),
			dd_f( 'image', 'image', 'Image' ),
		) ),
		'grid_icons_3' => array( 'label' => 'Grid Icons 3', 'fields' => array(
			dd_f( 'repeater', 'cards', 'Cards', array(
				dd_f( 'image', 'image', 'Image' ),
				dd_f( 'text', 'text', 'Text', 'Personalized Legal Guidance' ),
			) ),
		) ),
		'navigate_the_immigration_process' => array( 'label' => 'Navigate The Immigration Process', 'fields' => array(
			dd_f( 'image', 'background_image', 'Background Image' ),
			dd_f( 'text', 'heading', 'Heading', 'Navigate the Immigration Process with Ease' ),
			dd_f( 'textarea', 'text', 'Text', 'Family-based U.S. immigration law can feel overwh…' ),
			dd_f( 'textarea', 'text_2', 'Text 2', 'The dePaz & Cabrera team will guide you every ste…' ),
		) ),
		'download_2' => array( 'label' => 'Download 2', 'fields' => array(
			dd_f( 'image', 'image', 'Image' ),
			dd_f( 'text', 'heading', 'Heading', 'Download the Free Guide' ),
			dd_f( 'textarea', 'text', 'Text', 'Are you prepared to take the next step toward ach…' ),
			dd_f( 'text', 'link_url', 'Link Url' ),
			dd_f( 'textarea', 'text_2', 'Text 2', 'DOWNLOAD THE GUIDE' ),
		) ),
		'combined_header_and_hero_section' => array( 'label' => 'Combined Header And Hero Section', 'fields' => array(
			dd_f( 'text', 'link_url', 'Link Url' ),
			dd_f( 'image', 'image', 'Image' ),
			dd_f( 'text', 'link_url_2', 'Link Url 2' ),
			dd_f( 'textarea', 'text', 'Text', 'SCHEDULE A CONSULTATION' ),
			dd_f( 'text', 'heading', 'Heading', 'We Can Help You Get Ready to Work in the U.S.' ),
			dd_f( 'textarea', 'text_2', 'Text 2', 'Job Offer Secured. Now, Let’s Obtain Work Clearan…' ),
			dd_f( 'textarea', 'text_3', 'Text 3', 'The paperwork, the wait times, the confusion—it c…' ),
			dd_f( 'link', 'link', 'Link', 'Learn More' ),
		) ),
		'grid_icons_4' => array( 'label' => 'Grid Icons 4', 'fields' => array(
			dd_f( 'image', 'image', 'Image' ),
			dd_f( 'textarea', 'text', 'Text', 'Save Time, Reduce Stress' ),
			dd_f( 'text', 'text_2', 'Text 2', 'The immigration process is time intensive, you’ll…' ),
			dd_f( 'repeater', 'cards', 'Cards', array(
				dd_f( 'image', 'image', 'Image' ),
				dd_f( 'text', 'text', 'Text', 'Clear Guidance Through Rapid Policy Change' ),
				dd_f( 'text', 'text_2', 'Text 2', 'We take a hands-on, personal approach to guide yo…' ),
			) ),
		) ),
		'overwhelmed_by_the_changes_to_2' => array( 'label' => 'Overwhelmed By The Changes To 2', 'fields' => array(
			dd_f( 'image', 'background_image', 'Background Image' ),
			dd_f( 'text', 'heading', 'Heading', 'Overwhelmed By The Changes To Immigration Law?' ),
			dd_f( 'textarea', 'text', 'Text', 'Immigration policies can change rapidly and the p…' ),
		) ),
		'grid_cards_iii_2' => array( 'label' => 'Grid Cards Iii 2', 'fields' => array(
			dd_f( 'attr', 'css_class', 'Css Class', 'uk-section uk-section-primary' ),
			dd_f( 'text', 'heading', 'Heading', 'Our Process' ),
			dd_f( 'repeater', 'cards', 'Cards', array(
				dd_f( 'attr', 'css_class', 'Css Class', 'uk-card muted uk-card-body' ),
				dd_f( 'image', 'image', 'Image' ),
				dd_f( 'attr', 'style', 'Style', 'color:#0af;' ),
				dd_f( 'textarea', 'text', 'Text', 'Schedule a Consultation' ),
				dd_f( 'text', 'text_2', 'Text 2', 'The immigration process is time intensive, you’ll…' ),
			) ),
			dd_f( 'text', 'link_url', 'Link Url' ),
			dd_f( 'attr', 'css_class_2', 'Css Class 2', 'uk-button uk-button-primary uk-margin-top' ),
			dd_f( 'textarea', 'text', 'Text', 'SCHEDULE A CONSULTATION' ),
		) ),
		'section_list_support_3' => array( 'label' => 'Section List Support 3', 'fields' => array(
			dd_f( 'text', 'heading', 'Heading', 'The Support You Need To Navigate The Immigration …' ),
			dd_f( 'textarea', 'text', 'Text', 'Don’t get lost in the process. We work one-on-one…' ),
			dd_f( 'link', 'link', 'Link', 'SCHEDULE A CONSULTATION' ),
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'image', 'image', 'Image' ),
				dd_f( 'text', 'text', 'Text', 'Successfully Obtained Work Clearance For Employee…' ),
			) ),
		) ),
		'reviews_3' => array( 'label' => 'Reviews 3', 'fields' => array(
			dd_f( 'text', 'heading', 'Heading', 'How We’ve Helped Others Just Like You' ),
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'repeater', 'sub_images', 'Sub Images', array(
					dd_f( 'image', 'image', 'Image' ),
					dd_f( 'attr', 'css_class', 'Css Class', 'quote-marks' ),
				) ),
				dd_f( 'wysiwyg', 'text', 'Text' ),
				dd_f( 'text', 'text_2', 'Text 2', '- Client Name' ),
			) ),
			dd_f( 'link', 'link', 'Link', 'SCHEDULE A CONSULTATION' ),
		) ),
		'guide_3' => array( 'label' => 'Guide 3', 'fields' => array(
			dd_f( 'text', 'heading', 'Heading', 'We Guide You Through Every Step' ),
			dd_f( 'image', 'image', 'Image' ),
			dd_f( 'textarea', 'text', 'Text', 'We’ve successfully navigated more than 500 client…' ),
			dd_f( 'textarea', 'text_2', 'Text 2', 'You can rest assured that every detail will be ha…' ),
			dd_f( 'link', 'link', 'Link', 'SCHEDULE A CONSULTATION' ),
		) ),
		'download_3' => array( 'label' => 'Download 3', 'fields' => array(
			dd_f( 'image', 'image', 'Image' ),
			dd_f( 'text', 'heading', 'Heading', 'Download “5 Things That Will Derail Your Immigrat…' ),
			dd_f( 'textarea', 'text', 'Text', 'Download our free guide, “The 5 Things That Will …' ),
			dd_f( 'link', 'link', 'Link', 'Download Now' ),
		) ),
		'answers_to_q_s_2' => array( 'label' => 'Answers To Q S 2', 'fields' => array(
			dd_f( 'text', 'heading', 'Heading', 'Answers to Your Questions' ),
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'text', 'heading', 'Heading', 'How long does the immigration process take?' ),
				dd_f( 'textarea', 'text', 'Text', 'The time it takes to complete the immigration pro…' ),
			) ),
			dd_f( 'link', 'link', 'Link', 'SCHEDULE A CONSULTATION' ),
		) ),
		'desktop_3' => array( 'label' => 'Desktop 3', 'fields' => array(
			dd_f( 'textarea', 'heading', 'Heading', 'Keep Your Family Together' ),
			dd_f( 'text', 'text', 'Text', 'Immigration Attorney in Gainesville, Florida' ),
			dd_f( 'textarea', 'text_2', 'Text 2', 'You want your loved ones with you always—without …' ),
			dd_f( 'text', 'link_url', 'Link Url' ),
			dd_f( 'textarea', 'text_3', 'Text 3', 'SCHEDULE A CONSULTATION' ),
			dd_f( 'image', 'image', 'Image' ),
		) ),
		'tablet_3' => array( 'label' => 'Tablet 3', 'fields' => array(
			dd_f( 'textarea', 'heading', 'Heading', 'Keep Your Family Together' ),
			dd_f( 'text', 'text', 'Text', 'Immigration Attorney in Gainesville, Florida' ),
			dd_f( 'textarea', 'text_2', 'Text 2', 'You want your loved ones with you always—without …' ),
			dd_f( 'text', 'link_url', 'Link Url' ),
			dd_f( 'textarea', 'text_3', 'Text 3', 'SCHEDULE A CONSULTATION' ),
			dd_f( 'image', 'image', 'Image' ),
		) ),
		'mobile_2' => array( 'label' => 'Mobile 2', 'fields' => array(
			dd_f( 'textarea', 'heading', 'Heading', 'Keep Your Family Together' ),
			dd_f( 'text', 'text', 'Text', 'Immigration Attorney in Gainesville, Florida' ),
			dd_f( 'textarea', 'text_2', 'Text 2', 'You want your loved ones with you always—without …' ),
			dd_f( 'text', 'link_url', 'Link Url' ),
			dd_f( 'textarea', 'text_3', 'Text 3', 'SCHEDULE A CONSULTATION' ),
			dd_f( 'image', 'image', 'Image' ),
		) ),
		'download_4' => array( 'label' => 'Download 4', 'fields' => array(
			dd_f( 'image', 'image', 'Image' ),
			dd_f( 'text', 'heading', 'Heading', 'Download the Free Guide' ),
			dd_f( 'textarea', 'text', 'Text', 'Are you prepared to take the next step toward ach…' ),
			dd_f( 'text', 'link_url', 'Link Url' ),
			dd_f( 'textarea', 'text_2', 'Text 2', 'DOWNLOAD THE GUIDE' ),
		) ),
	);
}

function dd_header_fields() {
	return array(
		dd_f( 'text', 'link_url', 'Link Url' ),
		dd_f( 'image', 'image', 'Image' ),
		dd_f( 'repeater', 'links', 'Links', array(
			dd_f( 'link', 'link', 'Link', 'English' ),
			dd_f( 'attr', 'css_class', 'Css Class', 'lang-link is-current' ),
			dd_f( 'attr', 'lang', 'Lang', 'en' ),
		) ),
		dd_f( 'text', 'link_url_2', 'Link Url 2' ),
		dd_f( 'textarea', 'text', 'Text', 'SCHEDULE A CONSULTATION' ),
	);
}

function dd_footer_fields() {
	return array(
		dd_f( 'text', 'link_url', 'Link Url' ),
		dd_f( 'image', 'image', 'Image' ),
		dd_f( 'textarea', 'text', 'Text', '4400 NW 23rd Avenue, Suite D, Gainesville, FL 326…' ),
		dd_f( 'repeater', 'items', 'Items', array(
			dd_f( 'link', 'link', 'Link', 'Family Immigration' ),
		) ),
		dd_f( 'repeater', 'items_2', 'Items 2', array(
			dd_f( 'link', 'link', 'Link', 'Free Guide' ),
		) ),
		dd_f( 'repeater', 'items_3', 'Items 3', array(
			dd_f( 'link', 'link', 'Link', 'Schedule a Consultation' ),
		) ),
		dd_f( 'repeater', 'items_4', 'Items 4', array(
			dd_f( 'link', 'link', 'Link', 'Español' ),
		) ),
		dd_f( 'textarea', 'text_2', 'Text 2', 'The information on this website is for general in…' ),
		dd_f( 'text', 'text_3', 'Text 3', 'Copyright ©' ),
		dd_f( 'text', 'text_4', 'Text 4', '2025' ),
		dd_f( 'textarea', 'text_5', 'Text 5', '. dePaz Cabrera Immigration Law, formerly George …' ),
	);
}
