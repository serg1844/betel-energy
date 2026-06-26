<?php
/**
 * Betel — Mission page slot spec (single source: read by betel/mission.php AND
 * the generic seeder seed-page.php). Order = Elementor navigator order.
 *
 * Each row: 'type'(heading|text-editor), 'label', 'hsize'(heading only), 'text'.
 * heading slots hold plain text; text-editor slots hold full <p> block(s).
 */
if ( ! defined( 'ABSPATH' ) ) exit;

return array(

	'mission_h1' => array(
		'type' => 'heading', 'hsize' => 'h1', 'label' => 'Mission · H1 заголовок',
		'text' => 'The principles a profit answers to.',
	),
	'mission_lead' => array(
		'type' => 'heading', 'hsize' => 'p', 'label' => 'Mission · лид (hero)',
		'text' => 'Betel Energy was not built to maximise return for its own sake. It was built so that the return would serve a purpose beyond itself. The values on this page are not decoration around the business — they are the conditions under which we agree to do it at all.',
	),
	'mission_intro' => array(
		'type' => 'text-editor', 'label' => 'Mission · вступительная проза',
		'text' =>
			"<p>Three commitments hold this company together: <strong>integrity</strong> in how we deal, <strong>transparency</strong> in how we operate, and a set of <strong>faith-based principles</strong> that govern why we trade in the first place. They are inseparable. Remove any one and the others lose their meaning.</p>\n" .
			"<p>For a financial partner, this matters in practical terms, not sentimental ones. Values that are merely stated can be abandoned the moment they become inconvenient. Values that are structural — woven into how deals are screened, documented and executed — are what make a long-term relationship predictable. We treat the principles below as the second of those kinds. Our <a href='/operate/'>operating procedures</a> and our <a href='/careful-trader/'>careful-trader approach</a> exist precisely to keep them from drifting into mere words.</p>",
	),
	'mission_found_h2' => array(
		'type' => 'heading', 'hsize' => 'h2', 'label' => 'Mission · подзаголовок «3 ценности»',
		'text' => 'Three values, embedded in the ethic of the firm.',
	),
	'mission_p1_title' => array(
		'type' => 'heading', 'hsize' => 'h3', 'label' => 'Mission · ценность 1 — заголовок',
		'text' => 'Integrity',
	),
	'mission_p1_body' => array(
		'type' => 'text-editor', 'label' => 'Mission · ценность 1 — текст',
		'text' => "<p>We honour our word before, during and after a transaction. Terms are agreed once and kept; we do not renegotiate under pressure, conceal costs, or move the goalposts when conditions shift in our favour. A partner should never have to wonder whether the version of events they were given is the real one. For us, integrity is the cheapest form of risk management there is — and the one we refuse to economise on.</p>",
	),
	'mission_p2_title' => array(
		'type' => 'heading', 'hsize' => 'h3', 'label' => 'Mission · ценность 2 — заголовок',
		'text' => 'Transparency',
	),
	'mission_p2_body' => array(
		'type' => 'text-editor', 'label' => 'Mission · ценность 2 — текст',
		'text' => "<p>Every step of a deal is visible to the people whose capital is involved. We work within recognised international frameworks, document each stage, and explain the mechanics in plain terms rather than hiding behind complexity. Where there is a risk, we name it; where capital is protected, we show how. This is not openness for its own sake — it is the operational discipline described in <a href='/operate/'>How We Operate</a>, applied so that nothing material is left for a partner to discover later.</p>",
	),
	'mission_p3_title' => array(
		'type' => 'heading', 'hsize' => 'h3', 'label' => 'Mission · ценность 3 — заголовок',
		'text' => 'Faith-Based Principles',
	),
	'mission_p3_body' => array(
		'type' => 'text-editor', 'label' => 'Mission · ценность 3 — текст',
		'text' => "<p>The business is conducted on biblical principles, and that conviction sets the boundaries of what we will and will not do. It rules out deception, exploitation and the pursuit of gain at another's expense, and it answers the deeper question of why the company exists at all. We do not require partners to share our faith. We do hold ourselves to the standard it asks of us — in how we treat people, how we keep agreements, and where the profit is ultimately meant to go.</p>",
	),
	'mission_core_h2' => array(
		'type' => 'heading', 'hsize' => 'h2', 'label' => 'Mission · соц-миссия — заголовок',
		'text' => 'The social mission is not a programme. It is the reason.',
	),
	'mission_core_body' => array(
		'type' => 'text-editor', 'label' => 'Mission · соц-миссия — текст',
		'text' =>
			"<p>Many companies trade first and give afterward, treating philanthropy as something the business funds once its own appetite is satisfied. Betel Energy is structured the other way around. The charitable purpose came first; the trading exists to serve it. That ordering is what we mean when we call the social mission the core of the business rather than an extension of it.</p>\n" .
			"<p>This is why a financial partner can participate in commercial returns and, by the same act, help sustain charitable work — without making a separate donation. The profit is already committed. The structure does the giving.</p>",
	),
	'mission_phil_h2' => array(
		'type' => 'heading', 'hsize' => 'h2', 'label' => 'Mission · философия — заголовок',
		'text' => 'Why a majority of profit, and why a range.',
	),
	'mission_phil_body' => array(
		'type' => 'text-editor', 'label' => 'Mission · философия — текст',
		'text' =>
			"<p>Directing between <strong>half and four-fifths of net profit</strong> to charity is a deliberate commitment, not a year-end gesture. The range exists because responsible giving has to leave room for the business to remain sound: enough capital is retained to honour obligations, manage risk and keep the firm capable of generating returns again next year. A business that gives itself into fragility helps no one for long.</p>\n" .
			"<p>Within that discipline, the bias is toward generosity. The point of the company is the giving; the trading is the means. Keeping the floor high — never less than half — is how we ensure the mission is real rather than rhetorical, and how we keep faith with the principles set out above.</p>",
	),
);
