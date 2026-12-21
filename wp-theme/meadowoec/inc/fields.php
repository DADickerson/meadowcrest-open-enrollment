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
			dd_f( 'textarea', 'heading', 'Heading', 'THE BENEFIT OF SWITCHINGTO MEDICARE ADVANTAGE?' ),
			dd_f( 'textarea', 'heading_2', 'Heading 2', 'great benefits.' ),
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'text', 'item', 'Item', 'Lower Monthly Premiums' ),
			) ),
			dd_f( 'textarea', 'text', 'Text', 'Our insurance rep will explain your options and m…' ),
			dd_f( 'link', 'link', 'Link', 'Patient Enrollment Form' ),
		) ),
		'don_t_wait_medicare_advantage_op' => array( 'label' => 'Don T Wait Medicare Advantage Op', 'fields' => array(
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'attr', 'css_class', 'Css Class', 'uk-text-center uk-text-left@m uk-visible@m' ),
				dd_f( 'textarea', 'heading', 'Heading', 'Don’t wait. Medicare advantage Open Enrollment en…' ),
			) ),
			dd_f( 'text', 'text', 'Text', 'Days' ),
			dd_f( 'text', 'text_2', 'Text 2', 'Left to Enroll' ),
		) ),
		'meadowcrest_makes_it_easy_steps' => array( 'label' => 'Meadowcrest Makes It Easy Steps', 'fields' => array(
			dd_f( 'text', 'heading', 'Heading', 'Meadowcrest' ),
			dd_f( 'text', 'text', 'Text', 'Makes it easy' ),
			dd_f( 'textarea', 'text_2', 'Text 2', 'Finding a plan that’s right for you shouldn’t tak…' ),
			dd_f( 'textarea', 'heading_2', 'Heading 2', 'Follow These Simple Steps' ),
			dd_f( 'repeater', 'cards', 'Cards', array(
				dd_f( 'textarea', 'heading', 'Heading', '1Schedule' ),
				dd_f( 'wysiwyg', 'text', 'Text' ),
			) ),
			dd_f( 'link', 'link', 'Link', 'Schedule Your Appointment!' ),
		) ),
		'benefits' => array( 'label' => 'Benefits', 'fields' => array(
			dd_f( 'text', 'heading', 'Heading', 'Hundreds of Our Patients Have Switched to Medicar…' ),
			dd_f( 'text', 'text', 'Text', 'Why You Should Too:' ),
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'text', 'text', 'Text', '$0' ),
				dd_f( 'wysiwyg', 'text_2', 'Text 2' ),
			) ),
			dd_f( 'wysiwyg', 'text_2', 'Text 2' ),
			dd_f( 'repeater', 'items_2', 'Items 2', array(
				dd_f( 'image', 'image', 'Image' ),
				dd_f( 'wysiwyg', 'text', 'Text' ),
			) ),
			dd_f( 'wysiwyg', 'text_3', 'Text 3' ),
			dd_f( 'link', 'link', 'Link', 'Schedule Your Appointment!' ),
		) ),
		'video' => array( 'label' => 'Video', 'fields' => array(
			dd_f( 'text', 'heading', 'Heading', 'A Message from Dr. Dickert' ),
			dd_f( 'textarea', 'text', 'Text', 'How Different Plans Can Save You Money' ),
			dd_f( 'text', 'video_url', 'Video Url' ),
			dd_f( 'text', 'text_2', 'Text 2', 'Your browser does not play this video.' ),
			dd_f( 'link', 'link', 'Link', 'Download it here' ),
			dd_f( 'link', 'link_2', 'Link 2', 'Schedule Your Appointment!' ),
		) ),
		'testimonials' => array( 'label' => 'Testimonials', 'fields' => array(
			dd_f( 'textarea', 'text', 'Text', 'Hundreds of patients have switched.Here’s what th…' ),
			dd_f( 'repeater', 'items', 'Items', array(
				dd_f( 'text', 'text', 'Text', '“I’ve saved so much on prescriptions since making…' ),
				dd_f( 'text', 'text_2', 'Text 2', '– Patient' ),
			) ),
			dd_f( 'text', 'link_url', 'Link Url' ),
			dd_f( 'text', 'link_url_2', 'Link Url 2' ),
			dd_f( 'link', 'link', 'Link', 'Schedule Your Appointment Today!' ),
		) ),
		'call_our_team' => array( 'label' => 'Call Our Team', 'fields' => array(
			dd_f( 'text', 'heading', 'Heading', 'Call our team' ),
			dd_f( 'link', 'link', 'Link', '352-795-0644' ),
			dd_f( 'wysiwyg', 'text', 'Text' ),
			dd_f( 'link', 'link_2', 'Link 2', 'Schedule Your Appointment!' ),
		) ),
		'appointment_form' => array( 'label' => 'Appointment Form', 'fields' => array(
			dd_f( 'text', 'heading', 'Heading', 'Begin the Process' ),
			dd_f( 'text', 'text', 'Text', 'Talk With a Medicare Rep Today' ),
			dd_f( 'text', 'text_2', 'Text 2', '*Required for submission' ),
		) ),
	);
}

function dd_header_fields() {
	return array(
		dd_f( 'text', 'link_url', 'Link Url' ),
		dd_f( 'image', 'image', 'Image' ),
		dd_f( 'repeater', 'items', 'Items', array(
			dd_f( 'link', 'link', 'Link', 'Home' ),
		) ),
		dd_f( 'text', 'link_url_2', 'Link Url 2' ),
		dd_f( 'text', 'text', 'Text', '352-795-0644' ),
	);
}

function dd_footer_fields() {
	return array(
		dd_f( 'text', 'link_url', 'Link Url' ),
		dd_f( 'image', 'image', 'Image' ),
		dd_f( 'text', 'text', 'Text', 'Call our team' ),
		dd_f( 'link', 'link', 'Link', '352-795-0644' ),
		dd_f( 'link', 'link_2', 'Link 2', 'xxxxx@meadowcrestfp.com' ),
		dd_f( 'wysiwyg', 'text_2', 'Text 2' ),
		dd_f( 'text', 'text_3', 'Text 3', '© Copyright' ),
		dd_f( 'text', 'text_4', 'Text 4', '2022' ),
		dd_f( 'textarea', 'text_5', 'Text 5', '| Meadowcrest Family Physicians | All Rights Rese…' ),
		dd_f( 'link', 'link_3', 'Link 3', 'D-Zignz' ),
		dd_f( 'image', 'image_2', 'Image 2' ),
		dd_f( 'repeater', 'items', 'Items', array(
			dd_f( 'link', 'link', 'Link', 'Home' ),
		) ),
		dd_f( 'link', 'link_4', 'Link 4', 'Schedule Your Appointment' ),
		dd_f( 'text', 'link_url_2', 'Link Url 2' ),
		dd_f( 'text', 'text_6', 'Text 6', '352-795-0644' ),
		dd_f( 'text', 'text_7', 'Text 7', 'Mon–Fri, 8 a.m. – 5 p.m.' ),
	);
}
