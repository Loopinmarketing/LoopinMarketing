<?php
/**
 * Home page FAQ: the questions and answers (one place), used by the
 * "FAQ" pattern and by the FAQ data Google reads (FAQPage schema).
 *
 * @package Loopin
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Questions and answers shown on the Home page.
 *
 * @return array<int, array{q: string, a: string}>
 */
function loopin_home_faqs() {
	return array(
		array(
			'q' => 'How can digital marketing help my business?',
			'a' => 'Digital marketing helps your business reach potential customers, build brand awareness, generate enquiries and create more opportunities to grow. The right strategy can help you connect with your audience and turn online visibility into business results.',
		),
		array(
			'q' => 'Which social media platforms are best for my business?',
			'a' => 'It depends on your industry, target audience and business goals. We help identify the right platforms and create a strategy that connects your brand with the right people.',
		),
		array(
			'q' => 'How much should I invest in digital marketing?',
			'a' => 'Your investment depends on your business goals, chosen services and advertising requirements. We understand your needs and suggest a suitable marketing plan based on your budget.',
		),
		array(
			'q' => 'How long does it take to see results?',
			'a' => 'The timeline depends on the marketing channel and your business objectives. Paid advertising can generate initial enquiries relatively quickly, while SEO and organic growth generally require consistent long-term effort.',
		),
		array(
			'q' => 'Can I choose only one service instead of a complete package?',
			'a' => 'Absolutely. You can work with us for individual services such as social media management, Meta Ads, Google Ads, SEO or content creation, depending on your business requirements.',
		),
		array(
			'q' => 'How do we get started with Loopin Marketing?',
			'a' => 'Simply contact us through our website or call us at +91 93617 35234. We’ll understand your business, discuss your goals and recommend a marketing approach that suits your requirements.',
		),
		array(
			'q' => 'Do I need a website for digital marketing?',
			'a' => 'Not necessarily. Some marketing campaigns can work through social media pages or dedicated landing pages. However, a professional website can strengthen your brand credibility and create more opportunities to convert visitors into customers.',
		),
		array(
			'q' => 'Can you help my business rank higher on Google?',
			'a' => 'Yes. Through SEO strategies such as keyword research, technical optimisation and content improvements, we help improve your website’s search visibility and attract relevant organic traffic. As a digital marketing agency in Chennai, we also consider local SEO opportunities to help businesses reach customers searching for relevant services in their area. Rankings depend on several factors and cannot be guaranteed.',
		),
		array(
			'q' => 'Why should I choose Loopin Marketing?',
			'a' => 'At Loopin Marketing, we combine strategy, creativity and performance to build marketing solutions around your business goals. As a digital marketing agency in Chennai, we focus on understanding your business, reaching the right audience and creating meaningful opportunities for growth.',
		),
		array(
			'q' => 'What industries does Loopin Marketing work with?',
			'a' => 'We help businesses across industries, including real estate, interior design, clothing and textiles, and other growing businesses. Our marketing approach is shaped around each business’s audience, goals and requirements.',
		),
	);
}

/**
 * FAQPage structured data on the Home page, so Google can understand the questions.
 */
function loopin_home_faq_schema() {
	if ( ! is_front_page() ) {
		return;
	}
	$items = array();
	foreach ( loopin_home_faqs() as $faq ) {
		$items[] = array(
			'@type'          => 'Question',
			'name'           => $faq['q'],
			'acceptedAnswer' => array(
				'@type' => 'Answer',
				'text'  => $faq['a'],
			),
		);
	}
	$data = array(
		'@context'   => 'https://schema.org',
		'@type'      => 'FAQPage',
		'mainEntity' => $items,
	);
	echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
}
add_action( 'wp_head', 'loopin_home_faq_schema' );
