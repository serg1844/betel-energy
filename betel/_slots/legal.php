<?php
/**
 * Betel — Legal Disclaimer page slot spec (single source: read by betel/legal.php
 * AND the generic seeder seed-page.php). Order = Elementor navigator order.
 *
 * Each row: 'type'(heading|text-editor), 'label', 'hsize'(heading only), 'text'.
 * heading slots hold plain text; text-editor slots hold full block content.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

return array(

	'legal_h1' => array(
		'type' => 'heading', 'hsize' => 'h1', 'label' => 'Legal · H1 заголовок',
		'text' => 'Legal disclaimer.',
	),
	'legal_lead' => array(
		'type' => 'heading', 'hsize' => 'p', 'label' => 'Legal · лид (hero)',
		'text' => 'The information published on this website is provided for general informational purposes only. It describes our business in good faith and to the best of our knowledge at the time of writing - it is not a binding offer, a guarantee, or professional advice.',
	),

	'legal_callout' => array(
		'type' => 'text-editor', 'label' => 'Legal · выноска (callout)',
		'text' => "<b>Please note:</b> the data, figures, and business conditions described across this site may become outdated over time, and the real opportunities available at any given moment may differ from what is shown here. We do not always update every page immediately when circumstances change. Before relying on any statement on this website, please confirm the current position with us directly via the <a href='/contact/'>Contact</a> page.",
	),

	'legal_intro' => array(
		'type' => 'text-editor', 'label' => 'Legal · вступление',
		'text' => "<p>This page sets out, in plain language, the basis on which the content of this website is published. It is written to be clear rather than exhaustive, and it does not replace the formal terms that govern any specific engagement. Where this website references our wider business - for example <a href='/offer/'>What We Offer</a>, <a href='/operate/'>How We Operate</a>, or our <a href='/charity/'>charitable mission</a> - those pages are descriptive overviews, not contractual commitments.</p>",
	),

	'legal_c1_h2' => array(
		'type' => 'heading', 'hsize' => 'h2', 'label' => 'Legal · пункт 1 — заголовок',
		'text' => 'Informational nature',
	),
	'legal_c1_body' => array(
		'type' => 'text-editor', 'label' => 'Legal · пункт 1 — текст',
		'text' => "<p>All content on this website is intended to introduce Betel Energy LLC and the general character of its activity. It does not constitute legal, financial, tax, or investment advice, and it should not be treated as a recommendation to take, or refrain from taking, any particular course of action. Anyone considering a relationship with us should obtain their own independent professional advice and conduct their own due diligence before making a decision.</p>",
	),

	'legal_c2_h2' => array(
		'type' => 'heading', 'hsize' => 'h2', 'label' => 'Legal · пункт 2 — заголовок',
		'text' => 'No offer or solicitation',
	),
	'legal_c2_body' => array(
		'type' => 'text-editor', 'label' => 'Legal · пункт 2 — текст',
		'text' => "<p>Nothing on this website constitutes an offer, an invitation, or a solicitation to buy or sell any product, security, or financial instrument, nor an offer to enter into any transaction. Any actual engagement is established only through separate, written agreements signed by authorised representatives, and is subject to the procedures and safeguards described in <a href='/operate/'>How We Operate</a>. Descriptions of products, structures, returns, or partnership terms on this site are illustrative and are superseded in full by the documentation of any specific deal.</p>",
	),

	'legal_c3_h2' => array(
		'type' => 'heading', 'hsize' => 'h2', 'label' => 'Legal · пункт 3 — заголовок',
		'text' => 'Forward-looking statements',
	),
	'legal_c3_body' => array(
		'type' => 'text-editor', 'label' => 'Legal · пункт 3 — текст',
		'text' => "<p>Some statements on this website describe intentions, expectations, or anticipated outcomes rather than established facts. Such forward-looking statements are inherently uncertain. Markets, regulations, counterparties, and conditions can change, and actual results may differ materially from what is described. We give no assurance that any expected outcome will be achieved, and we accept no obligation to revise forward-looking statements to reflect later events except where required by law.</p>",
	),

	'legal_c4_h2' => array(
		'type' => 'heading', 'hsize' => 'h2', 'label' => 'Legal · пункт 4 — заголовок',
		'text' => 'Third-party references',
	),
	'legal_c4_body' => array(
		'type' => 'text-editor', 'label' => 'Legal · пункт 4 — текст',
		'text' => "<p>This website may refer to international standards, conventions, organisations, or external parties for context. Such references are made for informational purposes only and do not imply any endorsement, affiliation, partnership, or sponsorship unless explicitly stated. We are not responsible for the content, accuracy, or availability of any third-party material or external website to which we may link, and accessing such material is at the user's own discretion and risk.</p>",
	),

	'legal_c5_h2' => array(
		'type' => 'heading', 'hsize' => 'h2', 'label' => 'Legal · пункт 5 — заголовок',
		'text' => 'Changes without notice',
	),
	'legal_c5_body' => array(
		'type' => 'text-editor', 'label' => 'Legal · пункт 5 — текст',
		'text' => "<p>We may amend, update, supplement, or remove any part of this website at any time and without prior notice. Because we do not always reflect changes in our business immediately, the content here should be understood as current only as at the date you happen to view it, not as a continuously maintained record. The most reliable and up-to-date information is always the position we confirm to you in direct correspondence.</p>",
	),

	'legal_c6_h2' => array(
		'type' => 'heading', 'hsize' => 'h2', 'label' => 'Legal · пункт 6 — заголовок',
		'text' => 'Confirm before you rely',
	),
	'legal_c6_body' => array(
		'type' => 'text-editor', 'label' => 'Legal · пункт 6 — текст',
		'text' =>
			"<p>If any matter on this website is important to a decision you are considering, please do not rely on the page alone. We would rather you ask. A short, direct conversation will give you the current facts and the specific terms that apply to your situation.</p>\n" .
			"<p><a href='/contact/'>Contact Betel Energy</a> to confirm anything you have read here.</p>",
	),

	'legal_footnote' => array(
		'type' => 'text-editor', 'label' => 'Legal · подпись (footnote)',
		'text' => "Betel Energy LLC &middot; Registered June 2019 &middot; This disclaimer applies to the whole of this website.",
	),
);
