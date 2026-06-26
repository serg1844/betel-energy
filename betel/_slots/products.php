<?php
/**
 * Betel — Products page slot spec (single source: read by betel/products.php AND
 * the generic seeder seed-page.php). Order = Elementor navigator order.
 *
 * Each row: 'type'(heading|text-editor), 'label', 'hsize'(heading only), 'text'.
 * heading slots hold plain text; text-editor slots hold full <p> block(s).
 * The spec table (grades/origins) is structural data — NOT slotted.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

return array(

	'products_h1' => array(
		'type' => 'heading', 'hsize' => 'h1', 'label' => 'Products · H1 заголовок',
		'text' => 'Crude oils and refined products we trade.',
	),
	'products_lead' => array(
		'type' => 'heading', 'hsize' => 'p', 'label' => 'Products · лид (hero)',
		'text' => 'A broad range of crude oils and refined petroleum products is available through our network of verified partner Title Holders - sourced across the United States, Russia, the Middle East and Africa, and complemented by well-established global suppliers.',
	),
	'products_intro' => array(
		'type' => 'text-editor', 'label' => 'Products · вступительная проза',
		'text' =>
			"<p>Betel Energy does not hold inventory or speculate on price. We arrange and finance the wholesale movement of product between reliable refinery-level sellers and high-credit end buyers. Every grade below originates from a pre-screened seller - a petroleum-producing country, a refinery, or an Allocation (Title) Holder - verified through the same due-diligence discipline described in <a href='/operate/'>How We Operate</a>.</p>\n" .
			"<p>Because we work as a deal maker rather than a conventional broker, the products we can move depend on live allocation from these <a href='/partners/'>partner sellers</a> rather than on a fixed catalogue. The table is a representative view of the grades most frequently traded through our relationships, not an offer or a stock list.</p>",
	),
	'products_spec_h2' => array(
		'type' => 'heading', 'hsize' => 'h2', 'label' => 'Products · спецификация — заголовок',
		'text' => 'Grades by origin.',
	),
	'products_spec_lead' => array(
		'type' => 'heading', 'hsize' => 'p', 'label' => 'Products · спецификация — лид',
		'text' => 'Grouped by sourcing region. Each grade is available exclusively through a verified Title Holder seller.',
	),
	'products_sourcing_h2' => array(
		'type' => 'heading', 'hsize' => 'h2', 'label' => 'Products · sourcing — заголовок',
		'text' => 'Access most foreign entities do not have.',
	),
	'products_sourcing_lead' => array(
		'type' => 'heading', 'hsize' => 'p', 'label' => 'Products · sourcing — лид',
		'text' => 'One of our top sellers holds dual status as an Approved Supplier for the U.S. Department of Defense, with the legal capability to purchase directly from foreign refineries or at the wellhead - providing access to sources typically unavailable to most foreign entities, and a meaningful competitive advantage in pricing.',
	),
	'products_pillar1_title' => array(
		'type' => 'heading', 'hsize' => 'h3', 'label' => 'Products · колонка 1 — заголовок',
		'text' => 'Refinery-level sellers',
	),
	'products_pillar1_body' => array(
		'type' => 'text-editor', 'label' => 'Products · колонка 1 — текст',
		'text' => "<p>Direct relationships between our partner Title Holders and refiners associated with major international Oil &amp; Gas companies.</p>",
	),
	'products_pillar2_title' => array(
		'type' => 'heading', 'hsize' => 'h3', 'label' => 'Products · колонка 2 — заголовок',
		'text' => 'Verified counterparties only',
	),
	'products_pillar2_body' => array(
		'type' => 'text-editor', 'label' => 'Products · колонка 2 — текст',
		'text' => "<p>Every supplier and buyer is pre-screened through independent due diligence before any grade is moved.</p>",
	),
	'products_pillar3_title' => array(
		'type' => 'heading', 'hsize' => 'h3', 'label' => 'Products · колонка 3 — заголовок',
		'text' => 'Competitive, first-hand pricing',
	),
	'products_pillar3_body' => array(
		'type' => 'text-editor', 'label' => 'Products · колонка 3 — текст',
		'text' => "<p>First-hand market intelligence from long-term seller relationships keeps our quotations among the most competitive in the marketplace.</p>",
	),
	'products_invite_h2' => array(
		'type' => 'heading', 'hsize' => 'h2', 'label' => 'Products · приглашение — заголовок',
		'text' => 'Looking for a specific grade?',
	),
	'products_invite_body' => array(
		'type' => 'text-editor', 'label' => 'Products · приглашение — текст',
		'text' => "<p>Availability is confirmed per transaction. If you have a particular product, origin or delivery structure in mind, tell us what you need - and review <a href='/offer/'>what we offer</a> investors first if you are exploring participation.</p>",
	),
);
