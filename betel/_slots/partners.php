<?php
/**
 * Betel — Our Partners page slot spec.
 * Each row: 'type'(heading|text-editor), 'label', 'hsize'(heading only), 'text'.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

return array(

	'partners_h1' => array(
		'type' => 'heading', 'hsize' => 'h1', 'label' => 'Partners · H1 заголовок',
		'text' => 'Our Partners',
	),
	'partners_lead' => array(
		'type' => 'heading', 'hsize' => 'p', 'label' => 'Partners · лид (hero)',
		'text' => 'The reliability of our sellers and buyers is the key to the security of every business transaction. We align ourselves only with established, verifiable counterparties whose integrity and performance we know, trust, and respect.',
	),

	'partners_rel_h2' => array(
		'type' => 'heading', 'hsize' => 'h2', 'label' => 'Partners · надёжность — заголовок',
		'text' => 'The reliability of sellers and buyers is the key to the security of business transactions',
	),
	'partners_rel_body' => array(
		'type' => 'text-editor', 'label' => 'Partners · надёжность — текст',
		'text' =>
			"<p>At Betel Energy, we firmly believe that strong, reliable partnerships and professional working relationships form the true foundation of sustainable and successful business collaboration. Clear, disciplined, and transparent communication lies at the core of our approach, enabling long-term cooperation and consistently profitable relationships built on trust, accountability, and shared standards of excellence.</p>\n" .
			"<p>The oil industry is widely recognized as an environment where fraudulent structures and companies with unlawful or deceptive intent are not uncommon. Having been actively involved in the fuel business and related services since 2011, we have developed the experience, judgment, and discernment required to distinguish genuine professionals within the Oil &amp; Gas trade industry. Across every dimension of our operations, we deliberately align ourselves with partners whose expertise, integrity, and performance we know, trust, and respect.</p>\n" .
			"<p>Over the years, we have cultivated strong relationships with reliable strategic partners and seasoned trade professionals—relationships that represent one of Betel Energy's most valuable assets. Among our most significant strategic alliances is a long-standing professional and personal relationship with a founding principal of a United States–based oil products trading company, whose career in the industry began in the mid-1970s. Since March 2012, we have maintained an exceptionally strong and consistent rapport with one of our major U.S. partners, granting us access to some of the world's most established fuel providers and highly competitive market pricing.</p>\n" .
			"<p>All of our fuel Providers are legitimate Title Holders of the <a href='/products/'>products</a> they offer. They transact exclusively in real crude oil and refined products, and each supplier is fully verifiable, comprehensively validated, and recognized as a high-performing counterparty operating at the highest professional and compliance standards.</p>",
	),

	'partners_seller_h2' => array(
		'type' => 'heading', 'hsize' => 'h2', 'label' => 'Partners · топ-продавец — заголовок',
		'text' => 'Our Top Seller',
	),
	'partners_seller_body' => array(
		'type' => 'text-editor', 'label' => 'Partners · топ-продавец — текст',
		'text' =>
			"<p>One of our top Sellers is a United States–based company with exceptional access to fuel products, supported by its dual operational status. As an Approved Supplier to the U.S. Department of Defense, this partner delivers an exceptionally reliable and secure supply of oil products. The company holds the legal right to purchase products directly from foreign refineries or at the wellhead, ensuring access not only to refineries but also to strategic sources that remain inaccessible to most foreign market participants.</p>\n" .
			"<p>When buyers require fuels that meet U.S. Department of Defense specifications, this Seller is fully capable of supplying such specialized products both within the United States and internationally to approved buyers. In parallel, its proprietary <a href='/careful-trader/'>Risk Management Strategy</a> ensures the timely delivery of purchased products while providing comprehensive protection of the buyer's capital throughout every stage of the transaction.</p>\n" .
			"<p>Engaging with this Seller guarantees absolute transactional security, consistently reliable and secure product delivery, and uninterrupted access to a broad range of fuel products offered at more than competitive market pricing.</p>",
	),

	'partners_buyers_h2' => array(
		'type' => 'heading', 'hsize' => 'h2', 'label' => 'Partners · покупатели — заголовок',
		'text' => 'Our Buyers',
	),
	'partners_buyers_body' => array(
		'type' => 'text-editor', 'label' => 'Partners · покупатели — текст',
		'text' =>
			"<p>We primarily serve end buyers and are positioned to sell our products directly to commercial, industrial, and wholesale customers. In cooperation with our strategic partners, we also engage with international organizations and non-governmental institutions, including the United Nations.</p>\n" .
			"<p>Our purchasers include large corporate buyers and end users, as well as independent fuel resellers operating within the secondary marketplace, each meeting our standards of credibility, transparency, and financial reliability.</p>",
	),

	'partners_pro_h2' => array(
		'type' => 'heading', 'hsize' => 'h2', 'label' => 'Partners · специалисты — заголовок',
		'text' => 'Our reliable partners and trade professionals',
	),
	'partners_pro_body' => array(
		'type' => 'text-editor', 'label' => 'Partners · специалисты — текст',
		'text' =>
			"<p>In relation to both our Sellers and Buyers, our position remains unequivocal: we operate with confidence, never uncertainty. Every counterparty we engage with is an established and reliable refinery-level supplier, or a reputable, high-credit consumer, end buyer, or experienced trader with a proven market track record.</p>\n" .
			"<p>Working exclusively with high-quality, fully validated fuel suppliers and buyers who operate under transparent procedures and clearly defined contractual frameworks eliminates the risk of compromising transaction security or overall business integrity through fraudulent actions.</p>\n" .
			"<p>Collaboration with professional, competent, and knowledgeable trading partners—whose experience spans oil product contract origination, tax structuring, risk management, and logistics—ensures that every transaction is not only secure, but operationally efficient, controlled, and professionally executed.</p>\n" .
			"<p>Conducting business responsibly, while actively engaging our strategic partners and stakeholders, is fundamental to the long-term sustainability, credibility, and resilience of Betel Energy.</p>",
	),

	'partners_continue_h2' => array(
		'type' => 'heading', 'hsize' => 'h2', 'label' => 'Partners · «Continue» заголовок',
		'text' => 'How partnership translates into secure, profitable trade.',
	),
);
