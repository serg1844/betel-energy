<?php
/**
 * Betel — The Story page slot spec (single source: read by betel/story.php AND
 * the generic seeder seed-page.php). Order = Elementor navigator order.
 *
 * Each row: 'type'(heading|text-editor), 'label', 'hsize'(heading only), 'text'.
 * heading slots hold plain text; text-editor slots hold full <p> block(s).
 */
if ( ! defined( 'ABSPATH' ) ) exit;

return array(

	'story_h1' => array(
		'type' => 'heading', 'hsize' => 'h1', 'label' => 'Story · H1 заголовок',
		'text' => 'A business formed for a purpose larger than itself.',
	),
	'story_lead' => array(
		'type' => 'heading', 'hsize' => 'p', 'label' => 'Story · лид (hero)',
		'text' => 'Every enterprise has an origin. Ours is less the story of a person than the story of a conviction: that capital, patiently and honestly built, should serve more than its owners. This is how Betel Energy and its charitable mission came to be.',
	),

	'story_s1_h2' => array(
		'type' => 'heading', 'hsize' => 'h2', 'label' => 'Story · раздел 1 — заголовок',
		'text' => 'A decade in the trade before a single deal of our own',
	),
	'story_s1_body' => array(
		'type' => 'text-editor', 'label' => 'Story · раздел 1 — текст',
		'text' =>
			"<p>Betel Energy did not begin as a trading house. It began as years of close, careful work alongside the people who move the world's fuel: sellers and buyers, refiners and allocation holders, the specialists who quietly make large transactions possible. From 2011 onward, the founder spent more than a decade learning this market not from the outside, but from within: how genuine counterparties behave, where risk truly lives, and what separates a reliable partner from a confident-sounding one.</p>\n" .
			"<p>That long apprenticeship was never the goal. It was the groundwork. Relationships built across the United States, Europe and the CIS, relationships that today remain our most valuable asset, were not assembled to launch a company. They were earned over time, through conduct, and only later proved to be the foundation on which a company could stand. You can read more about that foundation on our <a href='/about/'>About Us</a> page.</p>",
	),

	'story_s2_h2' => array(
		'type' => 'heading', 'hsize' => 'h2', 'label' => 'Story · раздел 2 — заголовок',
		'text' => 'A conviction that came before the company',
	),
	'story_s2_body' => array(
		'type' => 'text-editor', 'label' => 'Story · раздел 2 — текст',
		'text' =>
			"<p>The decision to formalise Betel Energy in June 2019 was preceded by a simpler and more demanding question: not <em>how much can be earned</em>, but <em>what the earning is for</em>. The answer that shaped everything afterward was a conviction, held quietly and then deliberately, that a profitable business need not exist only to enrich those who own it. It can be structured, from the outset, to direct the larger part of its returns toward the relief of real human need.</p>\n" .
			"<p>This was not a marketing position arrived at after the fact. It was the premise. The commercial model and the charitable mission were designed together, as one undertaking, so that the act of trading would itself fund the act of giving, without requiring any separate donation from those who partner with us.</p>",
	),

	'story_pull' => array(
		'type' => 'text-editor', 'label' => 'Story · pull-цитата',
		'text' => "The aim was never to build something large for its own sake, but to build something honest enough to be trusted with a purpose beyond profit.",
	),

	'story_s3_h2' => array(
		'type' => 'heading', 'hsize' => 'h2', 'label' => 'Story · раздел 3 — заголовок',
		'text' => 'A path the founder did not engineer alone',
	),
	'story_s3_body' => array(
		'type' => 'text-editor', 'label' => 'Story · раздел 3 — текст',
		'text' =>
			"<p>Those close to the company would describe its formation as a path that opened gradually rather than one that was forced: a sequence of relationships, lessons and opportunities that, taken together, pointed plainly toward a single design. We hold, in faith, that this direction was given rather than merely chosen, and we say so without spectacle. The conviction is real; the work that follows from it is ordinary, daily and disciplined.</p>\n" .
			"<p>For that reason this page resists the temptation to make a personality of the founder. Betel Energy is led by its founder and CEO, Mr. Sergey Butsenko, but the company is not built around a name. It is built around a commitment that can outlast any individual: the same commitment we set out in our <a href='/mission/'>Mission &amp; Values</a>, and that we put into practice through the way we <a href='/operate/'>operate</a>.</p>",
	),

	'story_s4_h2' => array(
		'type' => 'heading', 'hsize' => 'h2', 'label' => 'Story · раздел 4 — заголовок',
		'text' => 'From a personal conviction to a structured promise',
	),
	'story_s4_body' => array(
		'type' => 'text-editor', 'label' => 'Story · раздел 4 — текст',
		'text' =>
			"<p>What began as a private resolution is now an institutional one. The proportion of net profit Betel Energy directs to charitable work, between 50% and 80%, is not a gesture made when convenient; it is a standing feature of the business. Through established, accountable partners engaged in humanitarian work across more than 130 countries, those returns reach people in genuine need, with a particular and continuing commitment to Ukraine.</p>\n" .
			"<p>The structure matters as much as the sentiment. Good intentions are easily declared and easily abandoned; a well-built business that channels its profit by design is far harder to walk away from. That is the path we set out on, and it is the path we intend to keep. How that profit becomes lasting good is described in full on our <a href='/charity/'>Charity</a> page.</p>",
	),

	'story_s5_h2' => array(
		'type' => 'heading', 'hsize' => 'h2', 'label' => 'Story · раздел 5 — заголовок',
		'text' => 'The story is still being written',
	),
	'story_s5_body' => array(
		'type' => 'text-editor', 'label' => 'Story · раздел 5 — текст',
		'text' =>
			"<p>Betel Energy remains a young company with a long horizon. The decade that preceded it gave us judgement; the mission that defines it gives us a reason to keep that judgement sharp. We are not interested in growth measured only in volume. We measure it in trust kept, transactions closed cleanly, and need met somewhere in the world because a deal was done well.</p>\n" .
			"<p>If that purpose resonates with you, the most natural next step is a conversation. We work patiently, with a small number of aligned partners, and we would welcome the chance to <a href='/contact/'>speak with you</a> when you are ready.</p>",
	),
);
