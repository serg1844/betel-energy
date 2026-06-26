<?php
/**
 * Betel — What We Offer page slot spec (single source: read by betel/offer.php AND
 * the generic seeder seed-page.php). Order = Elementor navigator order.
 *
 * Each row: 'type'(heading|text-editor), 'label', 'hsize'(heading only), 'text'.
 * heading slots hold plain text; text-editor slots hold full <p> block(s).
 */
if ( ! defined( 'ABSPATH' ) ) exit;

return array(

	'offer_h1' => array(
		'type' => 'heading', 'hsize' => 'h1', 'label' => 'Offer · H1 заголовок',
		'text' => 'What We Offer to Investors',
	),
	'offer_lead' => array(
		'type' => 'heading', 'hsize' => 'p', 'label' => 'Offer · лид (hero)',
		'text' => "No-risk financing of fully turnkey fuel transactions, with guaranteed protection of invested capital — a disciplined, income-producing opportunity inside one of the world's largest and most liquid markets.",
	),
	'offer_reliable_h2' => array(
		'type' => 'heading', 'hsize' => 'h2', 'label' => 'Offer · «Reliable» — заголовок',
		'text' => 'Investors Are Looking for Reliable Opportunities',
	),
	'offer_reliable_body' => array(
		'type' => 'text-editor', 'label' => 'Offer · «Reliable» — текст',
		'text' => "<p>In today's environment of continuously evolving and often unstable international commodity markets, investors increasingly prioritize long-term opportunities that deliver tangible, measurable value. The focus has shifted toward sustainable, mutually beneficial solutions — investments that introduce resilient asset classes into portfolios, strengthen diversification, and preserve disciplined capital management over time.</p>",
	),
	'offer_earning_h2' => array(
		'type' => 'heading', 'hsize' => 'h2', 'label' => 'Offer · «Earning» — заголовок',
		'text' => 'Continually Earning Opportunities',
	),
	'offer_earning_body' => array(
		'type' => 'text-editor', 'label' => 'Offer · «Earning» — текст',
		'text' =>
			"<p>Despite periodic price volatility, the oil and petroleum products market remains one of the world's most significant and consistently active global markets. Its scale and liquidity provide near-continuous opportunities to generate substantial returns for business professionals with available capital seeking reliable avenues for investment and diversification.</p>\n" .
			"<p>Betel Energy LLC offers a compelling proposition for investors seeking dependable, income-producing opportunities built on long-term professional relationships.</p>\n" .
			"<p>The company is strategically positioned to conduct profitable operations within the international wholesale oil products market on a regular basis. Acting as a reliable and disciplined partner, Betel Energy generates stable income streams for investors. By operating within one of the world's largest oil markets, we deliver the intrinsic advantages of fuel trading directly to our investment partners.</p>",
	),
	'offer_turnkey_h2' => array(
		'type' => 'heading', 'hsize' => 'h2', 'label' => 'Offer · «Turnkey» — заголовок',
		'text' => 'Turnkey Fuel Deals',
	),
	'offer_turnkey_body' => array(
		'type' => 'text-editor', 'label' => 'Offer · «Turnkey» — текст',
		'text' =>
			"<p>Fuel trading remains a highly profitable segment of global commerce, capable of delivering relatively fast and predictable income. Betel Energy provides investors and capital providers seeking to expand and diversify their business activities with a secure and profitable placement of funds through no-risk financing of fully turnkey fuel transactions, with guaranteed protection of invested capital. The discipline behind this assurance is detailed in our <a href='/careful-trader/'>\"Careful Trader\" approach</a>.</p>\n" .
			"<p>We manage the entire transaction cycle end to end — from fuel supply to the final buyer, logistics coordination, banking operations, and all associated operational processes. Investors and financial partners retain full flexibility in defining their level of involvement, ranging from high-level oversight and monitoring to comprehensive participation throughout the complete trading cycle.</p>",
	),
	'offer_margin_h2' => array(
		'type' => 'heading', 'hsize' => 'h2', 'label' => 'Offer · «Profit Margin» — заголовок',
		'text' => 'Profit Margin',
	),
	'offer_margin_body' => array(
		'type' => 'text-editor', 'label' => 'Offer · «Profit Margin» — текст',
		'text' =>
			"<p>Through partnership with Betel Energy, investors gain access to better-than-market returns without the need to engage in every operational aspect of the buying and selling process.</p>\n" .
			"<p>The opportunities available to us enable the generation of returns that exceed typical market benchmarks while fully ensuring transaction security and comprehensive capital protection. This approach aligns precisely with investor expectations.</p>\n" .
			"<p>The transactions we execute allow investors and capital providers to achieve superior returns with the assurance that their funds remain fully secured at all times, effectively eliminating capital risk within the transaction structure. Once investors engage with Betel Energy, each proposed transaction is evaluated to meet their standards for both security and profitability.</p>",
	),
	'offer_variable_h2' => array(
		'type' => 'heading', 'hsize' => 'h2', 'label' => 'Offer · «Variable ROI» — заголовок',
		'text' => 'Variable ROI / Profit Margin',
	),
	'offer_variable_body' => array(
		'type' => 'text-editor', 'label' => 'Offer · «Variable ROI» — текст',
		'text' =>
			"<p>Betel Energy operates through multiple execution models, offering investors varying levels of income based on their financial capacity and preferences regarding the selected approach. Exact return on investment (ROI) figures depend on the chosen business strategy or financing model applied to a specific transaction, as well as on the selected method of <a href='/operate/#escrow'>transaction security</a>.</p>\n" .
			"<p>Income levels are influenced by a range of variable factors inherent to the trading process. By leveraging diverse strategies, operational approaches, and execution methods, we are able to generate substantial income for investors while delivering secure, above-average solutions and above-market returns on invested capital.</p>",
	),
	'offer_cross_h2' => array(
		'type' => 'heading', 'hsize' => 'h2', 'label' => 'Offer · кросс-линки — заголовок',
		'text' => 'From the offer to the mechanics behind it.',
	),
	'offer_teaser1_title' => array(
		'type' => 'heading', 'hsize' => 'h3', 'label' => 'Offer · тизер 1 — заголовок',
		'text' => 'How We Operate',
	),
	'offer_teaser1_body' => array(
		'type' => 'text-editor', 'label' => 'Offer · тизер 1 — текст',
		'text' => "<p>The lawful, transparent procedures and security arrangements that protect invested capital at every stage.</p>",
	),
	'offer_teaser2_title' => array(
		'type' => 'heading', 'hsize' => 'h3', 'label' => 'Offer · тизер 2 — заголовок',
		'text' => '"Careful Trader" Approach',
	),
	'offer_teaser2_body' => array(
		'type' => 'text-editor', 'label' => 'Offer · тизер 2 — текст',
		'text' => "<p>Our no-surprises method for risk mitigation and reliable trade execution across volatile markets.</p>",
	),
	'offer_teaser3_title' => array(
		'type' => 'heading', 'hsize' => 'h3', 'label' => 'Offer · тизер 3 — заголовок',
		'text' => 'Products',
	),
	'offer_teaser3_body' => array(
		'type' => 'text-editor', 'label' => 'Offer · тизер 3 — текст',
		'text' => "<p>The crude grades and refined products we trade, sourced from verified, refinery-level Title Holders.</p>",
	),
	'offer_invite_h2' => array(
		'type' => 'heading', 'hsize' => 'h2', 'label' => 'Offer · приглашение — заголовок',
		'text' => 'An unhurried conversation, when you are ready.',
	),
	'offer_invite_body' => array(
		'type' => 'text-editor', 'label' => 'Offer · приглашение — текст',
		'text' => "<p>We work on a long-term basis with a small number of aligned partners. If a dependable, capital-protected opportunity in fuel trading resonates with you, we would welcome a direct conversation — at your pace, with no pressure.</p>",
	),
);
