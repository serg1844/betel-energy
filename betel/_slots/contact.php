<?php
/**
 * Betel — Contact page slot spec (single source: read by betel/contact.php AND
 * the generic seeder seed-page.php). Order = Elementor navigator order.
 *
 * Each row: 'type'(heading|text-editor), 'label', 'hsize'(heading only), 'text'.
 * heading slots hold plain text; text-editor slots hold full <p> block(s).
 * NOTE: the contact <form>, contact-detail lines and prototype disclaimer are
 * reproduced verbatim in the template and are intentionally NOT slotted.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

return array(

	'contact_h1' => array(
		'type' => 'heading', 'hsize' => 'h1', 'label' => 'Contact · H1 заголовок',
		'text' => 'Get in touch',
	),
	'contact_lead' => array(
		'type' => 'heading', 'hsize' => 'p', 'label' => 'Contact · лид (hero)',
		'text' => 'We work on a long-term basis with a small, aligned group of financial partners. If our approach resonates with you, we would welcome a direct, unhurried conversation — at your pace, with no pressure and no obligation.',
	),

	'contact_intro_h2' => array(
		'type' => 'heading', 'hsize' => 'h2', 'label' => 'Contact · левая колонка — заголовок',
		'text' => 'Tell us where you stand, and we will respond in kind.',
	),
	'contact_intro_body' => array(
		'type' => 'text-editor', 'label' => 'Contact · левая колонка — текст',
		'text' =>
			"<p>A first conversation is simply that — an exchange. You are welcome to ask how we trade, how capital is protected, and how the charitable mission is funded before any commitment is discussed. We would rather take the time to establish mutual understanding than rush toward a transaction.</p>\n" .
			"<p>If you would like context before reaching out, the <a href='/offer/'>What We Offer</a>, <a href='/operate/'>How We Operate</a> and <a href='/charity/'>Charity</a> sections set out the opportunity, the safeguards, and the purpose behind the business.</p>",
	),

	'contact_form_h3' => array(
		'type' => 'heading', 'hsize' => 'h3', 'label' => 'Contact · форма — заголовок',
		'text' => 'Start the conversation',
	),
);
