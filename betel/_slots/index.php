<?php
/**
 * Betel — Home (index) slot spec. Conservative: the canvas hero lead + stat
 * band are kept verbatim in the partial (accent-span design), only the hero H1
 * and the section headings/leads/intro prose are slotted.
 */
if ( ! defined( 'ABSPATH' ) ) exit;

return array(

	'home_h1' => array(
		'type' => 'heading', 'hsize' => 'h1', 'label' => 'Home · hero заголовок (H1)',
		'text' => 'A trading business built to fund a greater purpose.',
	),
	'home_intro_h2' => array(
		'type' => 'heading', 'hsize' => 'h2', 'label' => 'Home · интро — заголовок',
		'text' => 'Two purposes, one undertaking — profit and philanthropy, inseparable.',
	),
	'home_intro_body' => array(
		'type' => 'text-editor', 'label' => 'Home · интро — текст',
		'text' =>
			"<p>Betel Energy operates within one of the world's largest and most liquid markets — petroleum products. Yet the business was not established merely to trade. It was established so that the returns it generates could finance and sustain charitable work across many nations, with a particular commitment to Ukraine.</p>\n" .
			"<p>For a financial partner, this is a rare alignment: a disciplined, security-oriented commercial opportunity that, by its very operation, contributes to the welfare of others — <strong>without any direct donation required</strong>.</p>",
	),
	'home_map_h2' => array(
		'type' => 'heading', 'hsize' => 'h2', 'label' => 'Home · карта разделов — заголовок',
		'text' => 'A clear path through the opportunity.',
	),
	'home_map_lead' => array(
		'type' => 'heading', 'hsize' => 'p', 'label' => 'Home · карта разделов — лид',
		'text' => 'Each section below opens a deeper layer — from who we are, to how we trade, to how partnership creates returns and funds change.',
	),
	'home_charity_h2' => array(
		'type' => 'heading', 'hsize' => 'h2', 'label' => 'Home · charity-band — заголовок',
		'text' => 'By doing business with us, an investor helps change lives — without donating funds.',
	),
	'home_charity_lead' => array(
		'type' => 'heading', 'hsize' => 'p', 'label' => 'Home · charity-band — лид',
		'text' => 'The Betel Energy business is socially oriented. Working with us means indirectly co-financing social and charitable programs in regions around the world — a partnership that delivers commercial benefit alongside an inner gratification money alone cannot buy.',
	),
	'home_invite_h2' => array(
		'type' => 'heading', 'hsize' => 'h2', 'label' => 'Home · приглашение — заголовок',
		'text' => 'An unhurried conversation, when you are ready.',
	),
	'home_invite_lead' => array(
		'type' => 'heading', 'hsize' => 'p', 'label' => 'Home · приглашение — лид',
		'text' => 'We work on a long-term basis with a small number of aligned partners. If our approach resonates with you, we would welcome a direct conversation — at your pace, with no pressure.',
	),
);
