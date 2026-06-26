<?php
/**
 * Betel — Synergic Partnerships page slot spec (single source: read by
 * betel/synergy.php AND the generic seeder seed-page.php).
 * Order = Elementor navigator order.
 *
 * Each row: 'type'(heading|text-editor), 'label', 'hsize'(heading only), 'text'.
 * heading slots hold plain text; text-editor slots hold full <p> block(s).
 */
if ( ! defined( 'ABSPATH' ) ) exit;

return array(

	'synergy_h1' => array(
		'type' => 'heading', 'hsize' => 'h1', 'label' => 'Synergy · H1 заголовок',
		'text' => 'Strong Synergic Partnerships',
	),
	'synergy_lead' => array(
		'type' => 'heading', 'hsize' => 'p', 'label' => 'Synergy · лид (hero)',
		'text' => 'Genuine alliances are not assembled by transaction alone. They are cultivated — through openness, trust, and the deliberate combining of strengths that makes the whole more capable than any single party could be.',
	),

	'synergy_found_h2' => array(
		'type' => 'heading', 'hsize' => 'h2', 'label' => 'Synergy · I — заголовок «Partnership for success»',
		'text' => 'Partnership for success.',
	),
	'synergy_found_body' => array(
		'type' => 'text-editor', 'label' => 'Synergy · I — текст',
		'text' =>
			"<p>Betel Energy firmly believes that strong and reliable partnerships are essential to the long-term viability and sustainability of any business.</p>\n" .
			"<p>We build relationships grounded in long-term collaboration, ethical business practices, commitment, trust, and the creation of value throughout the supply chain.</p>\n" .
			"<p>Genuine partnerships do not arise automatically. We actively cultivate openness, trust, mutual respect, and continuous learning, valuing the unique strengths of our partners and seeking areas of shared understanding.</p>\n" .
			"<p>We are convinced that solid working relationships form the foundation for successful business collaboration. Clear and transparent communication fosters durable, profitable partnerships that endure over time.</p>",
	),

	'synergy_practice_h2' => array(
		'type' => 'heading', 'hsize' => 'h2', 'label' => 'Synergy · II — заголовок «Synergy with our partners»',
		'text' => 'Synergy with our partners.',
	),
	'synergy_practice_lead' => array(
		'type' => 'heading', 'hsize' => 'p', 'label' => 'Synergy · II — подзаголовок (lead dim)',
		'text' => 'A model built on collective responsibility — buyer, seller, distributor, and producer working as one to serve a diverse global client base.',
	),
	'synergy_practice_body' => array(
		'type' => 'text-editor', 'label' => 'Synergy · II — текст',
		'text' =>
			"<p>Our relationships and effective engagement with our partners are fundamental to how we deliver value to our clients. Dependable strategic partners and seasoned trade professionals—especially those experienced in Oil &amp; Gas transactions—are indispensable. Their expertise repeatedly proves crucial when we combine our strengths to best serve our customers and achieve optimal results.</p>\n" .
			"<p>Our model is built on collective responsibility. Together with our partners and stakeholders, we unite our ideas, resources, and capabilities, enabling us to serve a broad and diverse global client base. We firmly believe that successful projects and satisfied clients result from the collective effort of the buyer, seller, distributor, and producer.</p>\n" .
			"<p>By operating in an integrated and synergetic manner, we leverage significant strategic partnerships to ensure both highly reliable sourcing of finished petroleum products and complete supply-chain continuity, from &ldquo;source to port.&rdquo; This allows us to procure products directly from global refining and mining origins while securing efficient logistics, ensuring precise, tailored, and timely delivery.</p>\n" .
			"<p>Through effective engagement with our partners, we draw on combined experience, resources, global supply capacity, shared client networks, and powerful synergistic relationships.</p>\n" .
			"<p>Our commitment to collaborative working enables us to deliver the best possible outcomes: sustainable trading solutions, high-quality comprehensive services, optimal product delivery, and strong mitigation of operational risks across the value chain.</p>\n" .
			"<p>We have developed strong, enduring partnerships with key business associates who provide access to leading producers, refiners, and distributors of crude and refined products. These relationships allow us to efficiently supply highly sought-after commodities at competitive prices, with exceptional reliability and punctuality for established buyers and traders.</p>\n" .
			"<p>Betel Energy is able to provide competitively priced petroleum products for the global market under CIF ASWP, major buyer CI Dip &amp; Pay, and FOB Rotterdam procedures.</p>\n" .
			"<p>Our dedication to teamwork with partners drives shared objectives and sustained growth. As we firmly believe:</p>",
	),

	'synergy_continue_h2' => array(
		'type' => 'heading', 'hsize' => 'h2', 'label' => 'Synergy · cross-links — заголовок',
		'text' => 'The people, and the principle, behind the synergy.',
	),

	'synergy_invite_h2' => array(
		'type' => 'heading', 'hsize' => 'h2', 'label' => 'Synergy · приглашение — заголовок',
		'text' => 'An unhurried conversation about working together.',
	),
	'synergy_invite_lead' => array(
		'type' => 'heading', 'hsize' => 'p', 'label' => 'Synergy · приглашение — текст',
		'text' => 'We work on a long-term basis with a small number of aligned partners. If our approach to partnership resonates with you, we would welcome a direct conversation — at your pace, with no pressure.',
	),
);
