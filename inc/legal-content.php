<?php
/**
 * Starting text for the Privacy Policy and Terms of Use pages.
 * DRAFT for the client to review (ideally with a lawyer) before launch.
 * Only used once, when the pages are created; after that they are edited in
 * WordPress: Pages -> Privacy Policy / Terms of Use.
 *
 * Lines starting with "## " become headings, "- " become list items,
 * everything else becomes a paragraph.
 *
 * @package LoopIn
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Privacy Policy text.
 *
 * @return string[]
 */
function loopin_privacy_lines() {
	$email = loopin_contact( 'email' );
	$phone = loopin_contact( 'phone' );

	return array(
		'Last updated: 17 December 2026',
		'This Privacy Policy explains how LoopIn Marketing ("we", "us", "our") collects, uses and protects personal information when you visit loopinmarketing.com or contact us. We follow India’s Digital Personal Data Protection Act, 2023 and the Information Technology Act, 2000.',
		'## 1. Who we are',
		'LoopIn Marketing is a digital marketing agency based in Chennai, Tamil Nadu, India. You can reach us at ' . $email . ' or ' . $phone . '.',
		'## 2. Information we collect',
		'When you fill in our contact form, we collect:',
		'- Your name, email address and phone number',
		'- Your company name and budget range, if you choose to share them',
		'- The service you are interested in and your message',
		'When you visit the website, our hosting provider automatically records basic technical information, such as your IP address, browser type and the pages you visit. This is used only to keep the website secure and working.',
		'## 3. How we use your information',
		'- To reply to your enquiry and discuss our services',
		'- To provide services you have agreed to buy from us',
		'- To protect the website from spam and misuse',
		'We do not sell, rent or trade your personal information.',
		'## 4. Your consent',
		'We process your details because you agree to it when you tick the Privacy Policy box on our contact form. You can withdraw your consent at any time by emailing us. Withdrawing consent does not affect anything we did before you withdrew it.',
		'## 5. Where your information is stored',
		'- Contact form messages are stored in our website’s database, hosted by Hostinger',
		'- A copy of each message is emailed to our inbox, provided by Google (Gmail)',
		'Only authorised LoopIn Marketing team members can access them.',
		'## 6. Third-party services',
		'- Hostinger hosts this website',
		'- Google provides our email and the fonts used on this website; your browser loads these fonts from Google’s servers, which receive your IP address',
		'- Links to Instagram and LinkedIn take you to those platforms, which have their own privacy policies',
		'## 7. Cookies',
		'This website does not use advertising or tracking cookies. WordPress may set small, essential cookies when our team logs in to manage the site. If we add analytics or advertising tools in future, we will update this policy and ask for your consent where required.',
		'## 8. How long we keep your information',
		'We keep enquiries for up to 24 months so we can follow up on conversations, unless you become a client or ask us to delete them sooner. After that, we delete them.',
		'## 9. Your rights',
		'Under the Digital Personal Data Protection Act, 2023, you can:',
		'- Ask for a summary of the personal information we hold about you',
		'- Ask us to correct, complete or update it',
		'- Ask us to delete it',
		'- Withdraw your consent',
		'- Raise a complaint with us, and if you are not satisfied, with the Data Protection Board of India',
		'To use any of these rights, email us at ' . $email . '. We will reply as soon as possible.',
		'## 10. Security',
		'We use secure (HTTPS) connections, restricted access and regular updates to protect your information. No website is completely secure, but we take reasonable steps to keep your data safe.',
		'## 11. Children',
		'This website is meant for businesses and is not directed at anyone under 18. We do not knowingly collect information from children.',
		'## 12. Changes to this policy',
		'We may update this policy from time to time. The latest version will always be on this page, with the date it was last updated.',
		'## 13. Contact us',
		'For any question or complaint about your personal information, contact LoopIn Marketing at ' . $email . ' or ' . $phone . '.',
	);
}

/**
 * Terms of Use text.
 *
 * @return string[]
 */
function loopin_terms_lines() {
	$email = loopin_contact( 'email' );
	$phone = loopin_contact( 'phone' );

	return array(
		'Last updated: 17 December 2026',
		'These Terms of Use apply to your use of loopinmarketing.com, run by LoopIn Marketing, Chennai, India. By using this website, you agree to these terms. If you do not agree, please do not use the website.',
		'## 1. About this website',
		'This website gives general information about LoopIn Marketing and our digital marketing services. Any work we do for you is covered by a separate proposal or agreement, which takes priority over these terms.',
		'## 2. No guaranteed results',
		'Marketing results depend on many factors outside our control, such as platform changes, competition and budgets. Information on this website, including our blog, is for general guidance only and is not a promise of specific results.',
		'## 3. Using this website',
		'You agree not to:',
		'- Use the website for anything unlawful or harmful',
		'- Try to break, overload or gain unauthorised access to the website',
		'- Send spam, false information or harmful content through our contact form',
		'## 4. Our content',
		'The text, design, logo, images and other content on this website belong to LoopIn Marketing or are used with permission. You may share links to our pages, but you may not copy or reuse our content for commercial purposes without our written permission.',
		'## 5. Blog articles',
		'Our blog articles share general ideas and experience. They are not professional, legal or financial advice. Please get advice that fits your own situation before making decisions.',
		'## 6. Links to other websites',
		'Our website may link to other websites, such as Instagram and LinkedIn. We are not responsible for their content or how they handle your information.',
		'## 7. Limitation of liability',
		'We work hard to keep this website accurate and available, but we cannot promise it will always be error-free or uninterrupted. To the extent allowed by law, LoopIn Marketing is not liable for any loss arising from your use of this website.',
		'## 8. Privacy',
		'How we handle your personal information is explained in our Privacy Policy.',
		'## 9. Changes to these terms',
		'We may update these terms from time to time. The latest version will always be on this page.',
		'## 10. Governing law',
		'These terms are governed by the laws of India. Any dispute will be handled by the courts in Chennai, Tamil Nadu.',
		'## 11. Contact us',
		'Questions about these terms? Contact LoopIn Marketing at ' . $email . ' or ' . $phone . '.',
	);
}

/**
 * Turn text lines into blocks (headings, lists and paragraphs).
 *
 * @param string[] $lines Lines of text.
 * @return string
 */
function loopin_lines_to_blocks( $lines ) {
	$out  = array();
	$list = array();

	$flush = static function () use ( &$list, &$out ) {
		if ( ! $list ) {
			return;
		}
		$items = '';
		foreach ( $list as $item ) {
			$items .= "<!-- wp:list-item -->\n<li>" . esc_html( $item ) . "</li>\n<!-- /wp:list-item -->";
		}
		$out[] = "<!-- wp:list -->\n<ul class=\"wp-block-list\">" . $items . "</ul>\n<!-- /wp:list -->";
		$list  = array();
	};

	foreach ( $lines as $line ) {
		if ( 0 === strpos( $line, '- ' ) ) {
			$list[] = substr( $line, 2 );
			continue;
		}
		$flush();
		if ( 0 === strpos( $line, '## ' ) ) {
			$out[] = "<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">" . esc_html( substr( $line, 3 ) ) . "</h2>\n<!-- /wp:heading -->";
		} else {
			$out[] = "<!-- wp:paragraph -->\n<p>" . esc_html( $line ) . "</p>\n<!-- /wp:paragraph -->";
		}
	}
	$flush();

	return implode( "\n\n", $out );
}
