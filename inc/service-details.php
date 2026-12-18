<?php
/**
 * Starting text for the 10 service pages (draft for the client to review).
 * Only used once, when the pages are first created. After that every word is
 * edited in WordPress: Pages -> Services -> (service).
 *
 * @package Loopin
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Detailed text for each service: what is included, the 3-step approach and the benefits.
 *
 * @return array<string, array{intro: string, offerings: string[], approach: array<int, array{0: string, 1: string}>, benefits: array<int, array{0: string, 1: string}>}>
 */
function loopin_service_details() {
	return array(
		'social-media-marketing'    => array(
			'intro'     => 'We plan, create and manage social content that keeps your brand visible, consistent and worth following, so your audience grows because people genuinely want to hear from you.',
			'offerings' => array(
				'Platform strategy for Instagram, Facebook, LinkedIn and YouTube',
				'Monthly editorial calendars built around your goals',
				'Post, carousel and short-form video design',
				'Captions and copy written in your brand voice',
				'Community management: comments, messages and replies',
				'Monthly reports with clear next steps',
			),
			'approach'  => array(
				array( 'Audit & Plan', 'We review your current profiles, audience and competitors, then agree on the channels, themes and posting rhythm that suit your business.' ),
				array( 'Create & Publish', 'Our team produces each month’s content in advance, shares it for your approval and publishes on schedule.' ),
				array( 'Engage & Improve', 'We respond to your community, track what resonates and adjust the calendar every month.' ),
			),
			'benefits'  => array(
				array( 'Consistent presence', 'Your brand shows up regularly with a recognisable look and voice.' ),
				array( 'Time back for your team', 'Planning, design and posting are handled end to end.' ),
				array( 'Content that earns attention', 'Posts are planned around what your audience actually engages with.' ),
			),
		),
		'meta-ads'                  => array(
			'intro'     => 'We run Facebook and Instagram advertising that turns attention into enquiries and sales, with structured creative testing and tracking you can trust.',
			'offerings' => array(
				'Full-funnel campaign strategy: awareness, consideration and conversion',
				'Audience planning, retargeting and lookalike audiences',
				'Ad creative and copy built for testing',
				'Meta Pixel and Conversions API setup',
				'Budget management and daily optimisation',
				'Weekly performance reporting',
			),
			'approach'  => array(
				array( 'Set Up & Track', 'We audit your account, fix tracking and agree on the numbers that matter: cost per lead, cost per purchase and return on ad spend.' ),
				array( 'Launch & Test', 'We launch a clean campaign structure and test distinct creative angles to learn what your customers respond to.' ),
				array( 'Scale What Works', 'Budget moves to the winning ads and audiences while weak performers are paused quickly.' ),
			),
			'benefits'  => array(
				array( 'Spend with purpose', 'Every rupee is tied to a clear goal and measured.' ),
				array( 'Faster learning', 'Structured creative tests show what works sooner.' ),
				array( 'Clear reporting', 'You always know what you spent and what it returned.' ),
			),
		),
		'google-ads'                => array(
			'intro'     => 'We build Google Ads campaigns that put your business in front of people who are already searching for what you sell, and we keep sharpening them so less of your budget is wasted.',
			'offerings' => array(
				'Search, Performance Max, Shopping, Display and YouTube campaigns',
				'Keyword research and negative keyword management',
				'Ad copy and asset writing',
				'Conversion tracking with Google Tag Manager and GA4',
				'Landing page recommendations',
				'Bid strategy, budget pacing and weekly optimisation',
			),
			'approach'  => array(
				array( 'Research & Structure', 'We map the searches your buyers make and build tightly themed campaigns around them.' ),
				array( 'Launch & Measure', 'Ads go live with conversion tracking in place, so every click can be tied to a result.' ),
				array( 'Refine & Grow', 'We review search terms, cut wasted spend and expand into what converts.' ),
			),
			'benefits'  => array(
				array( 'High-intent visitors', 'Reach people at the moment they are looking for you.' ),
				array( 'Less wasted spend', 'Regular search-term reviews keep irrelevant clicks out.' ),
				array( 'Measurable results', 'Calls, forms and sales are tracked back to campaigns.' ),
			),
		),
		'seo'                       => array(
			'intro'     => 'We help your website earn more visits from Google over time by fixing technical issues, targeting the right keywords and publishing content that genuinely answers your customers’ questions.',
			'offerings' => array(
				'Technical SEO audit and fixes',
				'Keyword research and content planning',
				'On-page optimisation: titles, headings and internal links',
				'Local SEO and Google Business Profile management',
				'Blog and landing page content',
				'Monthly ranking and traffic reports',
			),
			'approach'  => array(
				array( 'Audit & Fix', 'We find and fix what holds your site back: speed, indexing, broken links and structure.' ),
				array( 'Target & Create', 'We choose keywords that match buyer intent and create pages and articles around them.' ),
				array( 'Measure & Build', 'Every month we track rankings and traffic, update what is working and add new content.' ),
			),
			'benefits'  => array(
				array( 'Traffic that compounds', 'Good rankings keep sending visitors without paying per click.' ),
				array( 'Trust and visibility', 'Showing up in search builds credibility with buyers.' ),
				array( 'A stronger website', 'Technical fixes improve the experience for every visitor.' ),
			),
		),
		'chatgpt-ads'               => array(
			'intro'     => 'People now ask ChatGPT for recommendations before they buy. We help your brand appear in those conversations with sponsored placements, and make sure your business is described accurately when people ask.',
			'offerings' => array(
				'ChatGPT ads strategy and account setup',
				'Topic and prompt research for your category',
				'Sponsored placement copy and creative',
				'Landing pages matched to conversational searches',
				'AI search visibility review: how ChatGPT describes your brand',
				'Performance tracking and reporting',
			),
			'approach'  => array(
				array( 'Research', 'We study the questions your customers ask AI assistants and where your brand can add value.' ),
				array( 'Launch', 'We set up sponsored placements with clear messaging and pages built to convert.' ),
				array( 'Optimise', 'We track results, refine messaging and expand into the topics that perform.' ),
			),
			'benefits'  => array(
				array( 'Reach early adopters', 'Be visible in a channel your competitors may not be using yet.' ),
				array( 'Meet buyers mid-decision', 'Appear while people are actively asking about what you offer.' ),
				array( 'Future-ready presence', 'Prepare your brand for search that happens in conversation.' ),
			),
		),
		'video-production'          => array(
			'intro'     => 'We plan, shoot and edit videos that show what your business does and why it matters, ready for Instagram, YouTube, LinkedIn, your website and ads.',
			'offerings' => array(
				'Brand and company films',
				'Reels, Shorts and other short-form social videos',
				'Product, demo and explainer videos',
				'Testimonial and interview videos',
				'Event and behind-the-scenes coverage',
				'Editing, colour, sound, motion graphics and subtitles',
			),
			'approach'  => array(
				array( 'Plan', 'We agree on the message, the audience, where the video will run and a simple shot list.' ),
				array( 'Shoot', 'Our crew films on location or in studio, with the right lighting and sound for your budget.' ),
				array( 'Edit & Deliver', 'We edit, add music, graphics and subtitles, then deliver every size each platform needs.' ),
			),
			'benefits'  => array(
				array( 'Stop the scroll', 'Video holds attention longer than any other format on social media.' ),
				array( 'Explain more, faster', 'Show your product or service in seconds instead of paragraphs.' ),
				array( 'One shoot, many uses', 'Cut a single shoot into reels, ads and website videos.' ),
			),
		),
		'linkedin-marketing'        => array(
			'intro'     => 'We build the visibility of your founders and company on LinkedIn and turn it into conversations with the decision-makers you want to reach.',
			'offerings' => array(
				'Founder and leadership profile optimisation',
				'Company page strategy and content',
				'Thought-leadership posts and ghostwriting',
				'LinkedIn Ads for B2B lead generation',
				'Lead Gen Forms and audience targeting',
				'Monthly reporting on reach and leads',
			),
			'approach'  => array(
				array( 'Position', 'We define what your founders and company should be known for and who needs to hear it.' ),
				array( 'Publish', 'We write and schedule posts in your voice, and run ads where they help.' ),
				array( 'Convert', 'We track engagement and leads, and refine the message every month.' ),
			),
			'benefits'  => array(
				array( 'Credibility with buyers', 'Consistent, useful posts build trust before the first call.' ),
				array( 'Direct reach', 'Get in front of decision-makers by role, industry and company size.' ),
				array( 'A steady pipeline', 'Content and ads work together to generate qualified leads.' ),
			),
		),
		'website-development'       => array(
			'intro'     => 'We design and build fast, modern websites that explain your business clearly, turn visitors into enquiries and are easy for your own team to update.',
			'offerings' => array(
				'Website strategy, structure and page planning',
				'Custom design that matches your brand',
				'WordPress development your team can edit',
				'Mobile-first, fast and accessible pages',
				'SEO-ready setup and analytics',
				'Hosting, security and maintenance support',
			),
			'approach'  => array(
				array( 'Plan', 'We agree on your goals, pages and content before any design starts.' ),
				array( 'Design & Build', 'You review the design, then we build, test and refine on every screen size.' ),
				array( 'Launch & Support', 'We launch safely, train your team and stay on hand for updates.' ),
			),
			'benefits'  => array(
				array( 'More enquiries', 'Clear pages and calls to action guide visitors to contact you.' ),
				array( 'Fast on every device', 'Pages load quickly on phones, tablets and laptops.' ),
				array( 'Easy to update', 'Edit text, images and blog posts yourself, without code.' ),
			),
		),
		'influencer-marketing'      => array(
			'intro'     => 'We connect your brand with the right creators and influencers, plan the campaign and manage it from start to finish, so your products reach real audiences through voices they already follow.',
			'offerings' => array(
				'Influencer strategy and campaign planning',
				'Creator search, vetting and shortlisting',
				'Outreach, negotiation and creator briefs',
				'Content review and approvals before posting',
				'Campaign tracking with links and codes',
				'Reporting on reach, engagement and enquiries',
			),
			'approach'  => array(
				array( 'Plan', 'We set the goal, budget and audience, and choose the platforms and creator sizes that fit.' ),
				array( 'Partner', 'We find and vet creators, agree the terms and brief them on your message.' ),
				array( 'Launch & Measure', 'We manage posting, track results and report what worked for the next campaign.' ),
			),
			'benefits'  => array(
				array( 'Trusted recommendations', 'People act on advice from creators they already follow.' ),
				array( 'Reach the right niche', 'Local and niche creators connect you with exactly the audience you want.' ),
				array( 'Content you can reuse', 'With the right permissions, creator videos can also power your ads and social pages.' ),
			),
		),
		'spotify-ads'               => array(
			'intro'     => 'We create and run audio and podcast advertising on Spotify that reaches listeners during their daily routines and builds lasting recall for your brand.',
			'offerings' => array(
				'Spotify Ads campaign strategy and setup',
				'Audio ad scripts and voice-over production',
				'Podcast and music listener targeting',
				'Video takeover and companion banner creative',
				'Budget management and optimisation',
				'Reach, frequency and listen-through reporting',
			),
			'approach'  => array(
				array( 'Plan', 'We choose the audiences, moments and formats that fit your goals.' ),
				array( 'Produce', 'We write and record ads that sound natural and get your message across in seconds.' ),
				array( 'Run & Report', 'We launch, monitor delivery and report on reach and response.' ),
			),
			'benefits'  => array(
				array( 'Attentive listeners', 'Reach people with their headphones on and attention high.' ),
				array( 'Strong brand recall', 'Audio repetition helps your name stay top of mind.' ),
				array( 'Precise targeting', 'Choose listeners by age, location, interests and genre.' ),
			),
		),
	);
}
