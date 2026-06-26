<?php
/**
 * Betel — Charity page slot spec (single source: read by betel/charity.php AND
 * the generic seeder seed-page.php). Order = Elementor navigator order.
 *
 * Each row: 'type'(heading|text-editor), 'label', 'hsize'(heading only), 'text'.
 * heading slots hold plain text; text-editor slots hold full <p> block(s).
 */
if ( ! defined( 'ABSPATH' ) ) exit;

return array(

	'charity_h1' => array(
		'type' => 'heading', 'hsize' => 'h1', 'label' => 'Charity · H1 заголовок',
		'text' => 'The reason the trading exists.',
	),
	'charity_lead' => array(
		'type' => 'heading', 'hsize' => 'p', 'label' => 'Charity · лид (hero)',
		'text' => 'Betel Energy was established so that the returns of a disciplined commercial enterprise could be turned into tangible help for people in need. We direct the majority of our net profit to charitable projects worldwide — and by participating in the business, you help change lives.',
	),

	'charity_intro' => array(
		'type' => 'text-editor', 'label' => 'Charity · вступительная проза',
		'text' =>
			"<p>Most enterprises trade in order to grow. Ours grows in order to give. The petroleum-products market is simply the engine — one of the world's largest and most liquid — and the profit it generates is the means to an end that sits far beyond the trading desk.</p>\n" .
			"<p>That end is people. Every transaction we execute is a step toward financing and sustaining charitable work in communities across many nations, with a particular and lasting commitment to <strong>Ukraine</strong>. We do not treat philanthropy as a department or a year-end gesture; it is the purpose written into the company's foundation.</p>\n" .
			"<p>This page describes the <strong>impact</strong> — how the value created in trade reaches the people it is meant to serve. For the principles and beliefs that compel us to operate this way, see <a href='/mission/'>Our Mission &amp; Values</a>.</p>",
	),

	'charity_impact_h2' => array(
		'type' => 'heading', 'hsize' => 'h2', 'label' => 'Charity · «Where the profit goes» — заголовок',
		'text' => 'Where the profit goes.',
	),
	'charity_impact_lead' => array(
		'type' => 'heading', 'hsize' => 'p', 'label' => 'Charity · impact-band — подзаголовок (lead dim)',
		'text' => 'The figures below are not a target to aspire to — they are the operating standard the business was built around.',
	),
	'charity_stat1_label' => array(
		'type' => 'heading', 'hsize' => 'p', 'label' => 'Charity · стат 1 — подпись (50–80%)',
		'text' => 'Of net profit directed to charity',
	),
	'charity_stat2_label' => array(
		'type' => 'heading', 'hsize' => 'p', 'label' => 'Charity · стат 2 — подпись (130+)',
		'text' => 'Countries reached through partners',
	),
	'charity_stat3_label' => array(
		'type' => 'heading', 'hsize' => 'p', 'label' => 'Charity · стат 3 — подпись (UN-level)',
		'text' => 'Charitable initiatives supported',
	),
	'charity_stat4_label' => array(
		'type' => 'heading', 'hsize' => 'p', 'label' => 'Charity · стат 4 — подпись (Ukraine)',
		'text' => 'Our foremost commitment',
	),

	'charity_mech_h2' => array(
		'type' => 'heading', 'hsize' => 'h2', 'label' => 'Charity · механизм — заголовок',
		'text' => 'Turning a business opportunity into help that reaches the ground.',
	),
	'charity_mech_lead' => array(
		'type' => 'heading', 'hsize' => 'p', 'label' => 'Charity · механизм — подзаголовок (lead dim)',
		'text' => 'A commercial transaction is only as good as what it ultimately makes possible. We have built ours so that the answer is people fed, sheltered, healed, and given hope.',
	),
	'charity_mech_body' => array(
		'type' => 'text-editor', 'label' => 'Charity · механизм — текст',
		'text' =>
			"<p>We do not run charitable programs ourselves. Instead, we channel the profit of our trade through established, accountable partner organizations that already carry out aid and development work on the ground — including initiatives operating at the level of the United Nations and its agencies.</p>\n" .
			"<p>This is a deliberate choice. Those partners hold the field presence, the local trust, and the operational record to deliver help where it is genuinely needed, across more than 130 countries. Our role is to keep the engine running and to direct its output where it matters most.</p>",
	),

	'charity_flow_h2' => array(
		'type' => 'heading', 'hsize' => 'h2', 'label' => 'Charity · «How it flows» — заголовок',
		'text' => 'How value travels from a deal to a doorstep.',
	),
	'charity_step1_title' => array(
		'type' => 'heading', 'hsize' => 'h3', 'label' => 'Charity · шаг 01 — заголовок',
		'text' => 'The trade generates profit',
	),
	'charity_step1_body' => array(
		'type' => 'text-editor', 'label' => 'Charity · шаг 01 — текст',
		'text' => "<p>Wholesale petroleum-products transactions are executed with the same discipline and security focus we apply to everything else — see <a href='/careful-trader/'>our careful-trader approach</a>. Sound trading is what makes everything that follows possible.</p>",
	),
	'charity_step2_title' => array(
		'type' => 'heading', 'hsize' => 'h3', 'label' => 'Charity · шаг 02 — заголовок',
		'text' => 'The majority of net profit is set aside',
	),
	'charity_step2_body' => array(
		'type' => 'text-editor', 'label' => 'Charity · шаг 02 — текст',
		'text' => "<p>Between 50% and 80% of net profit is committed to charitable purposes rather than retained or distributed for its own sake. This is the proportion the company was designed to give, not a residual left over after other priorities.</p>",
	),
	'charity_step3_title' => array(
		'type' => 'heading', 'hsize' => 'h3', 'label' => 'Charity · шаг 03 — заголовок',
		'text' => 'Funds flow through solid partners',
	),
	'charity_step3_body' => array(
		'type' => 'text-editor', 'label' => 'Charity · шаг 03 — текст',
		'text' => "<p>Allocated funds reach the field through trusted charitable organizations with the reach and accountability to use them well — across more than 130 countries, and at UN-level scale where appropriate.</p>",
	),
	'charity_step4_title' => array(
		'type' => 'heading', 'hsize' => 'h3', 'label' => 'Charity · шаг 04 — заголовок',
		'text' => 'People receive real help',
	),
	'charity_step4_body' => array(
		'type' => 'text-editor', 'label' => 'Charity · шаг 04 — текст',
		'text' => "<p>The result is concrete: humanitarian relief, support for vulnerable communities, and a steady stream of aid to Ukraine. The chain begins at a trading desk and ends, quietly, in someone's life being changed.</p>",
	),

	'charity_call_body' => array(
		'type' => 'text-editor', 'label' => 'Charity · «quiet call» — текст под цитатой',
		'text' =>
			"<p>This is the part we hold most dear, and the part we state most plainly. A financial partner who grows capital alongside us is, by the simple fact of that partnership, co-financing humanitarian work in regions around the world. The commercial return is real. So is the help it sets in motion.</p>\n" .
			"<p>There is no separate appeal here, no urgency to manufacture. The invitation is quieter than that: to take part in a profitable undertaking whose success is, by design, the success of people you will likely never meet.</p>",
	),

	'charity_mission_h2' => array(
		'type' => 'heading', 'hsize' => 'h2', 'label' => 'Charity · указатель на Mission — заголовок',
		'text' => 'Charity is what we do. Our values are why.',
	),
	'charity_mission_lead' => array(
		'type' => 'heading', 'hsize' => 'p', 'label' => 'Charity · указатель на Mission — текст (lead dim)',
		'text' => 'This page has explained the impact — how profit becomes help. The conviction that obliges us to operate this way, and the principles that govern the business itself, belong on a page of their own.',
	),
	'charity_mission_card_h3' => array(
		'type' => 'heading', 'hsize' => 'h3', 'label' => 'Charity · карточка Mission — заголовок',
		'text' => 'Our Mission &amp; Values',
	),
	'charity_mission_card_body' => array(
		'type' => 'text-editor', 'label' => 'Charity · карточка Mission — текст',
		'text' => "<p>Integrity, transparency, and faith-based principles — the foundation beneath both the trade and the giving.</p>",
	),

	'charity_invite_h2' => array(
		'type' => 'heading', 'hsize' => 'h2', 'label' => 'Charity · приглашение — заголовок',
		'text' => 'If this is a purpose you would want to be part of.',
	),
	'charity_invite_lead' => array(
		'type' => 'heading', 'hsize' => 'p', 'label' => 'Charity · приглашение — текст',
		'text' => 'We work on a long-term basis with a small number of aligned partners. If the idea of growing capital and changing lives in the same act resonates with you, we would welcome a direct, unhurried conversation.',
	),
);
