<?php
/**
 * Betel — How We Operate page slot spec (single source: read by betel/operate.php
 * AND the generic seeder seed-page.php). Order = Elementor navigator order.
 *
 * Each row: 'type'(heading|text-editor), 'label', 'hsize'(heading only), 'text'.
 * heading slots hold plain text; text-editor slots hold full <p> block(s).
 * Tab buttons, compliance tags (UCP600 etc.) and disclaimers are structural — NOT slotted.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

return array(

	'operate_h1' => array(
		'type' => 'heading', 'hsize' => 'h1', 'label' => 'Operate · H1 заголовок',
		'text' => 'How We Operate',
	),
	'operate_lead' => array(
		'type' => 'heading', 'hsize' => 'p', 'label' => 'Operate · лид (hero)',
		'text' => "A disciplined operating model built on lawful conduct and transparent, contractually defined procedures, engineered to protect a partner's capital at every stage of the trade.",
	),
	'operate_core_h2' => array(
		'type' => 'heading', 'hsize' => 'h2', 'label' => 'Operate · core priorities — заголовок',
		'text' => 'Three priorities anchor everything we undertake.',
	),
	'operate_core_body' => array(
		'type' => 'text-editor', 'label' => 'Operate · core priorities — текст',
		'text' =>
			"<p>Betel Energy's overall business strategy is anchored on three core priorities: supplying high-quality products from reliable sources, creating sustainable value for our customers and partners, and fostering a safe, secure, and disciplined trading environment. We understand the work we undertake, we understand the risks inherent to the market, and we are committed to delivering optimal value through sound judgment, precision, and accountability.</p>\n" .
			"<p>At every stage of creating value in the supply chain, we consistently strive to ensure safe and reliable operations, uphold transaction security, and apply effective risk mitigation measures. Our approach is designed to minimize — and where possible entirely eliminate — the possibility of fraud and financial loss.</p>\n" .
			"<p>These objectives are achieved through close collaboration with trusted, established trading partners and through strict adherence to commonly accepted standards of business practice. Transparent procedures, combined with proven methods, strategies, and operational approaches, form the foundation of how we conduct our business.</p>",
	),
	'operate_pillar1_title' => array(
		'type' => 'heading', 'hsize' => 'h3', 'label' => 'Operate · приоритет 1 — заголовок',
		'text' => 'Reliable sourcing',
	),
	'operate_pillar1_body' => array(
		'type' => 'text-editor', 'label' => 'Operate · приоритет 1 — текст',
		'text' => "<p>High-quality petroleum products drawn from verified, refinery-level <a href='/partners/'>sellers and Title Holders</a>.</p>",
	),
	'operate_pillar2_title' => array(
		'type' => 'heading', 'hsize' => 'h3', 'label' => 'Operate · приоритет 2 — заголовок',
		'text' => 'Sustainable value',
	),
	'operate_pillar2_body' => array(
		'type' => 'text-editor', 'label' => 'Operate · приоритет 2 — текст',
		'text' => "<p>Lasting commercial value for customers and financial partners, not one-off gains.</p>",
	),
	'operate_pillar3_title' => array(
		'type' => 'heading', 'hsize' => 'h3', 'label' => 'Operate · приоритет 3 — заголовок',
		'text' => 'A secure environment',
	),
	'operate_pillar3_body' => array(
		'type' => 'text-editor', 'label' => 'Operate · приоритет 3 — текст',
		'text' => "<p>A safe, disciplined trading process built to mitigate risk and eliminate fraud.</p>",
	),
	'operate_proc_h2' => array(
		'type' => 'heading', 'hsize' => 'h2', 'label' => 'Operate · процедуры — заголовок',
		'text' => 'Lawful conduct and transparent frameworks, kept distinct and deliberate.',
	),
	'operate_proc_lead' => array(
		'type' => 'heading', 'hsize' => 'p', 'label' => 'Operate · процедуры — лид',
		'text' => "How we operate rests on two inseparable disciplines: the standards we hold ourselves to, and the contractual frameworks that protect a partner's capital.",
	),
	'operate_lawful_h3' => array(
		'type' => 'heading', 'hsize' => 'h3', 'label' => 'Operate · вкладка «Lawful» — заголовок',
		'text' => 'Held to the highest standards of conduct.',
	),
	'operate_lawful_body' => array(
		'type' => 'text-editor', 'label' => 'Operate · вкладка «Lawful» — текст',
		'text' =>
			"<p>In carrying out its activities, Betel Energy adheres to the highest standards of business conduct and a rigorous code of ethics grounded in integrity, transparency, and mutual trust.</p>\n" .
			"<p>We operate legally and ethically in every jurisdiction and across all aspects of our operations, in full compliance with applicable laws, rules, and regulations, and in alignment with both the letter and the spirit of those laws. At all times and in all circumstances, our conduct is guided by principles that protect, reinforce, and enhance the reputation of our company.</p>\n" .
			"<p><a href='/mission/'>Read our mission &amp; values <iconify-icon icon='ph:arrow-right'></iconify-icon></a></p>",
	),
	'operate_transparent_h3' => array(
		'type' => 'heading', 'hsize' => 'h3', 'label' => 'Operate · вкладка «Transparent» — заголовок',
		'text' => 'Internationally recognized rules, applied without compromise.',
	),
	'operate_transparent_body' => array(
		'type' => 'text-editor', 'label' => 'Operate · вкладка «Transparent» — текст',
		'text' =>
			"<p>We strictly follow internationally recognized rules and procedures, including UCP600, UCR522, and INCOTERMS&reg; 2010, and apply clear, practical guidelines derived from the URPIB rules of trade, while maintaining uncompromising accounting standards.</p>\n" .
			"<p id='escrow'>All business strategies, operational approaches, and trading methods employed by Betel Energy are built upon rigorous, clearly defined, and transparent procedures and contractual frameworks. These structures are designed to ensure the full protection of a business partner's (investor's) capital, safeguarding it from inappropriate use or loss throughout the entire trading process.</p>\n" .
			"<p>We also adhere to internationally accepted standards of customer due diligence, enabling us to identify and exclude unreliable counterparties. This disciplined approach helps prevent fraudulent activity and money laundering and ensures that our client base remains free from companies or individuals whose activities could pose potential risks to our reputation.</p>\n" .
			"<p>Betel Energy negotiates and delivers products and services exclusively with pre-screened and approved sellers and buyers. Every supplier and customer undergoes a comprehensive and independent due diligence process. This appraisal is instrumental in identifying genuine professionals within the Oil &amp; Gas industry and in building long-term relationships with reliable, well-qualified partners engaged in petroleum products trading and related services.</p>",
	),
	'operate_leads_h2' => array(
		'type' => 'heading', 'hsize' => 'h2', 'label' => 'Operate · «Where this leads» — заголовок',
		'text' => 'From principle to execution.',
	),
	'operate_leads_lead' => array(
		'type' => 'heading', 'hsize' => 'p', 'label' => 'Operate · «Where this leads» — лид',
		'text' => "These procedures are not abstract. They underpin a deliberate, security-oriented trading style, and they define exactly how a partner's capital is held throughout each deal.",
	),
	'operate_invite_h2' => array(
		'type' => 'heading', 'hsize' => 'h2', 'label' => 'Operate · приглашение — заголовок',
		'text' => 'Questions about how we work are always welcome.',
	),
	'operate_invite_body' => array(
		'type' => 'text-editor', 'label' => 'Operate · приглашение — текст',
		'text' => "<p>We are glad to walk an aligned partner through our procedures in detail, at your pace, with no pressure and no obligation.</p>",
	),
);
