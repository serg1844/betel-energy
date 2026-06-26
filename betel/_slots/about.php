<?php
/**
 * Betel — About Us page slot spec (single source: read by betel/about.php AND
 * the generic seeder seed-page.php). Order = Elementor navigator order.
 *
 * Each row: 'type'(heading|text-editor), 'label', 'hsize'(heading only), 'text'.
 * heading slots hold plain text; text-editor slots hold full <p> block(s).
 */
if ( ! defined( 'ABSPATH' ) ) exit;

return array(

	'about_h1' => array(
		'type' => 'heading', 'hsize' => 'h1', 'label' => 'About · H1 заголовок',
		'text' => 'About Betel Energy',
	),
	'about_lead' => array(
		'type' => 'heading', 'hsize' => 'p', 'label' => 'About · лид (hero)',
		'text' => 'A young company with deep relationships across the United States, Europe and the CIS, and more than a decade of insight into how international petroleum-products trading truly works.',
	),

	'about_s1_h2' => array(
		'type' => 'heading', 'hsize' => 'h2', 'label' => 'About · раздел 1 — заголовок',
		'text' => 'International Oil Products Trading Business',
	),
	'about_s1_body' => array(
		'type' => 'text-editor', 'label' => 'About · раздел 1 — текст',
		'text' =>
			"<p>Betel Energy LLC is a young company with an ambition for growth, established to operate in international petroleum product wholesale trading.</p>\n" .
			"<p>Since 2011, we have been engaged in delivering marketing services for participants across the global Oil &amp; Gas sector — facilitating communication between sellers and buyers (or their authorized representatives) to, on the one hand, help sellers expand their market presence and strengthen their offering, and, on the other hand, enable buyers to capitalize on compelling trading opportunities, including economies of scale. Our focus has always been to support end buyers and direct suppliers in successfully closing bulk transaction deals.</p>",
	),

	'about_s2_h2' => array(
		'type' => 'heading', 'hsize' => 'h2', 'label' => 'About · раздел 2 — заголовок',
		'text' => 'Considerable Business Contacts Provide the Best Opportunities',
	),
	'about_s2_body' => array(
		'type' => 'text-editor', 'label' => 'About · раздел 2 — текст',
		'text' =>
			"<p>Over the years of providing marketing services to stakeholders across the hydrocarbons industry worldwide — and gaining deep insight into how oil and fuel trading operates — we have learned not only to identify opportunities and evaluate counterparties, but also to establish enduring relationships that create exceptional conditions for business growth.</p>\n" .
			"<p>The founder and CEO of Betel Energy, Mr. Sergey Butsenko, has built and cultivated extensive business relationships with partners across the United States, Europe, and the CIS countries for more than a decade, creating a strong foundation for continued growth and the company&rsquo;s transition to the next level.</p>\n" .
			"<p>To bring the business forward, we draw on our experience, opportunity assessment, analytics, and robust strategic partnerships, enabling us to take the role of deal makers — active parties to transactions — rather than that of a conventional commodity broker.</p>\n" .
			"<p>Having begun in the commodities and services sector in early 2011, we have learned to recognize true professionals within the Oil &amp; Gas business and have formed strong relationships with reliable <a href='/partners/'>strategic partners and trade specialists</a> — relationships that today represent our most valuable asset.</p>",
	),

	'about_s3_h2' => array(
		'type' => 'heading', 'hsize' => 'h2', 'label' => 'About · раздел 3 — заголовок',
		'text' => 'Reliable Sources of Fuel. Unprecedented Access to Petroleum Products and Pricing',
	),
	'about_s3_body' => array(
		'type' => 'text-editor', 'label' => 'About · раздел 3 — текст',
		'text' =>
			"<p>Since March 2012, we have maintained an excellent rapport with one of our major U.S. partners, a company whose presence in the oil industry dates back to the mid-1970s. Through this relationship, we enjoy access to some of the world&rsquo;s strongest fuel providers, offering highly competitive pricing within the marketplace.</p>\n" .
			"<p>We work with several reliable partner sellers who source fuel globally and who, with longstanding expertise in trading, have developed deep relationships with numerous crude-oil-producing companies around the world. Our suppliers include petroleum-producing countries, refineries, and Allocation (Title) Holders — ensuring consistency and reliability in supply.</p>\n" .
			"<p>A broad range of fuels, crude oils, and <a href='/products/'>refined products</a> is available from our partner Title Holder sellers in the United States (WTI crude oil, ULSD, A1 jet fuel); Russia (aviation kerosene JP54 or A1, Gasoil EN590/0.02/AGO and others, fuel oils, REBCO and ESPO crude); the Middle East (various light crude grades); Africa (including BLCO); and other well-established suppliers such as Petronas, BP, Total, and more.</p>\n" .
			"<p>Direct relationships between our partner sellers (Allocation Holders) and refiners associated with major international Oil &amp; Gas companies grant Betel Energy unprecedented access to petroleum products and the most competitive prices.</p>\n" .
			"<p>One of our top sellers, enjoying dual status as an Approved Supplier for the U.S. Department of Defense, has the legal capability to purchase products directly from foreign refineries or at the wellhead. This unique position provides access to sources typically unavailable to most foreign entities — a meaningful competitive advantage.</p>\n" .
			"<p>All our partner sellers and buyers are respected market participants with established reputations in the supply and consumption of petroleum products. They represent reliable refinery-level suppliers and trustworthy end buyers, including end users, end burners, and experienced trading firms.</p>",
	),

	'about_s4_h2' => array(
		'type' => 'heading', 'hsize' => 'h2', 'label' => 'About · раздел 4 — заголовок',
		'text' => 'Full Analytics and the Capability to Rapidly Adapt to Market Fluidity',
	),
	'about_s4_body' => array(
		'type' => 'text-editor', 'label' => 'About · раздел 4 — текст',
		'text' =>
			"<p>Long-term, stable relationships between our sellers (Title Holders) and refineries allow us to obtain first-hand market information, enabling rapid responses to market changes and minimizing exposure to oil and fuel price volatility.</p>\n" .
			"<p>With access to comprehensive market intelligence, we develop strategies designed to ensure the profitability of our potential deals, even under conditions where the market environment may be unstable.</p>",
	),

	'about_s5_h2' => array(
		'type' => 'heading', 'hsize' => 'h2', 'label' => 'About · раздел 5 — заголовок',
		'text' => 'Flexible Approaches',
	),
	'about_s5_body' => array(
		'type' => 'text-editor', 'label' => 'About · раздел 5 — текст',
		'text' =>
			"<p>Our existing relationships with partners allow us to apply flexible business strategies suited to the specifics of each trading opportunity. Betel Energy can execute purchases independently, through a Joint Venture, or via participation in a Bank&rsquo;s Oil and Fuel Trading Platform.</p>\n" .
			"<p>Leveraging a wide range of strategies and approaches — including various models of transaction financing and banking tailored to each deal — we are able to operate through multiple mechanisms to secure consistent and maximized returns.</p>",
	),

	'about_s6_h2' => array(
		'type' => 'heading', 'hsize' => 'h2', 'label' => 'About · раздел 6 — заголовок',
		'text' => 'Foothold for Business Development',
	),
	'about_s6_body' => array(
		'type' => 'text-editor', 'label' => 'About · раздел 6 — текст',
		'text' =>
			"<p>Our four core strengths —</p>\n" .
			"<ul>\n" .
			"<li>unprecedented access to competitively priced petroleum products from reliable refinery-level providers;</li>\n" .
			"<li>working exclusively with established suppliers (sellers) and high-credit buyers;</li>\n" .
			"<li>strong market insight, comprehensive analytics, and rapid adaptability to market dynamics;</li>\n" .
			"<li>flexibility in business models and operating strategies —</li>\n" .
			"</ul>\n" .
			"<p>form a solid platform for conducting a safe and profitable petroleum product trading business on an ongoing basis.</p>\n" .
			"<p>These cornerstones provide us with a strong foothold for further development and business transformation, grounded in a long-term, integrated, and committed approach to petroleum product trading.</p>\n" .
			"<p>With these capabilities, Betel Energy LLC — registered in June 2019 and focused exclusively on international wholesale petroleum product trading — is pursuing partnerships with lenders, investors, and financial institutions for mutually beneficial cooperation and the realization of promising opportunities.</p>",
	),

	'about_s7_h2' => array(
		'type' => 'heading', 'hsize' => 'h2', 'label' => 'About · раздел 7 — заголовок',
		'text' => 'Betel Energy Takes Great Pride in Delivering the Results Partners Expect',
	),
	'about_s7_body' => array(
		'type' => 'text-editor', 'label' => 'About · раздел 7 — текст',
		'text' =>
			"<p>Presenting our capabilities to potential financial partners, we are confident in the prospects for successful collaboration. The opportunities available allow us to generate returns on investment materially higher than those typically available in the broader market, while fully ensuring transaction security and capital protection — an approach fully aligned with investor expectations.</p>\n" .
			"<p>As a company in its start-up phase, Betel Energy places exceptional emphasis on establishing long-term, mutually beneficial, and trust-based relationships with financial partners — investors seeking to grow their capital through our capabilities.</p>\n" .
			"<p>Having worked diligently over the years and established relationships that open significant opportunities in the fuel sector, Betel Energy takes great pride in its ability to deliver the strong, tangible results that partners and investors expect and deserve.</p>",
	),

	'about_found_h2' => array(
		'type' => 'heading', 'hsize' => 'h2', 'label' => 'About · «Foundation» — заголовок',
		'text' => 'A decade of relationships, distilled into four working strengths.',
	),

	'about_p1_title' => array(
		'type' => 'heading', 'hsize' => 'h3', 'label' => 'About · сила 1 — заголовок',
		'text' => 'Unprecedented access',
	),
	'about_p1_body' => array(
		'type' => 'text-editor', 'label' => 'About · сила 1 — текст',
		'text' => "<p>Direct ties to refinery-level Title Holders and Allocation Holders give us competitively priced petroleum products that most foreign entities cannot reach.</p>",
	),
	'about_p2_title' => array(
		'type' => 'heading', 'hsize' => 'h3', 'label' => 'About · сила 2 — заголовок',
		'text' => 'Established counterparties',
	),
	'about_p2_body' => array(
		'type' => 'text-editor', 'label' => 'About · сила 2 — текст',
		'text' => "<p>We transact exclusively with verified suppliers and high-credit buyers — every seller and buyer a respected participant with a proven market reputation.</p>",
	),
	'about_p3_title' => array(
		'type' => 'heading', 'hsize' => 'h3', 'label' => 'About · сила 3 — заголовок',
		'text' => 'Market insight &amp; analytics',
	),
	'about_p3_body' => array(
		'type' => 'text-editor', 'label' => 'About · сила 3 — текст',
		'text' => "<p>First-hand information from our sellers and refineries lets us read the market accurately and adapt rapidly, minimizing exposure to price volatility.</p>",
	),
	'about_p4_title' => array(
		'type' => 'heading', 'hsize' => 'h3', 'label' => 'About · сила 4 — заголовок',
		'text' => 'Flexible business models',
	),
	'about_p4_body' => array(
		'type' => 'text-editor', 'label' => 'About · сила 4 — текст',
		'text' => "<p>Independent purchases, joint ventures, or a bank trading platform — we structure each deal through the mechanism that secures consistent, maximized returns.</p>",
	),

	'about_cont_h2' => array(
		'type' => 'heading', 'hsize' => 'h2', 'label' => 'About · «Continue» — заголовок',
		'text' => 'Where this foundation leads.',
	),

	'about_t1_title' => array(
		'type' => 'heading', 'hsize' => 'h3', 'label' => 'About · карточка 1 — заголовок',
		'text' => 'What We Offer',
	),
	'about_t1_body' => array(
		'type' => 'text-editor', 'label' => 'About · карточка 1 — текст',
		'text' => "<p>No-risk financing of fully turnkey fuel transactions, with guaranteed protection of invested capital.</p>",
	),
	'about_t2_title' => array(
		'type' => 'heading', 'hsize' => 'h3', 'label' => 'About · карточка 2 — заголовок',
		'text' => 'How We Operate',
	),
	'about_t2_body' => array(
		'type' => 'text-editor', 'label' => 'About · карточка 2 — текст',
		'text' => "<p>Lawful, transparent procedures and a \"careful trader\" approach engineered to eliminate surprises.</p>",
	),
	'about_t3_title' => array(
		'type' => 'heading', 'hsize' => 'h3', 'label' => 'About · карточка 3 — заголовок',
		'text' => 'Charity',
	),
	'about_t3_body' => array(
		'type' => 'text-editor', 'label' => 'About · карточка 3 — текст',
		'text' => "<p>How 50–80% of profit reaches charitable projects in more than 130 countries through trusted partners.</p>",
	),

	'about_cta_h2' => array(
		'type' => 'heading', 'hsize' => 'h2', 'label' => 'About · CTA — заголовок',
		'text' => 'An unhurried conversation, when you are ready.',
	),
	'about_cta_lead' => array(
		'type' => 'heading', 'hsize' => 'p', 'label' => 'About · CTA — лид',
		'text' => 'We work on a long-term basis with a small number of aligned partners. If our approach resonates with you, we would welcome a direct conversation — at your pace, with no pressure.',
	),
);
