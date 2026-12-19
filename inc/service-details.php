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
			'title'          => 'Social Media Marketing Agency in Chennai',
			'intro'          => 'We take care of your brand’s social media journey from idea to execution. As a social media marketing agency in Chennai, Loopin Marketing handles everything from trend research and engaging reel scripts to professional camera shoots, high-quality editing and consistent publishing. We create strategic content that captures attention, connects with your audience and builds a stronger brand presence.',
			'offer_intro'    => 'Our social media marketing services cover every stage of content creation and account management.',
			'offerings'      => array(
				'Social media strategy and content planning',
				'Trend research, topic research and creative ideation',
				'Reel concepts, scripting and content direction',
				'Professional camera setup and video production',
				'High-quality video editing and post-production',
				'Creative posts, carousels and visual content',
				'Captions, keywords, hashtags and content optimisation',
				'Content scheduling, publishing and account management',
				'Performance tracking and monthly reports',
			),
			'plans'          => array(
				array(
					'tag'    => 'Starter Plan',
					'name'   => 'Foundation',
					'price'  => '₹2,999',
					'period' => '/month',
					'text'   => 'Establish a consistent and professional brand presence across Facebook and Instagram.',
					'items'  => array(
						'Facebook Page Management',
						'Instagram Profile Management',
						'Engaging Captions & Researched Hashtags',
						'Profile & Bio Optimization',
						'Basic Content Planning',
						'Monthly Performance Overview',
						'Dedicated Customer Support',
						'Official Commercial Invoice',
					),
				),
				array(
					'tag'      => 'Most Popular',
					'name'     => 'Advanced',
					'price'    => '₹5,999',
					'period'   => '/month',
					'featured' => true,
					'text'     => 'Accelerate your brand with strategic content, premium creatives and consistent audience engagement.',
					'items'    => array(
						'Facebook + Instagram End-to-End Management',
						'7 Professional Image Posts / Month',
						'High-Quality Graphic Designs & Carousels',
						'Engaging Captions & Researched Keywords',
						'Monthly Content Calendar',
						'Profile Optimization',
						'Comment & Community Management',
						'Monthly Insights & Performance Report',
						'Dedicated Customer Support',
						'Official Commercial Invoice',
					),
				),
				array(
					'tag'    => 'Premium Plan',
					'name'   => 'Signature',
					'price'  => '₹9,999',
					'period' => '/month',
					'text'   => 'Build a powerful digital identity with advanced content strategies, creative storytelling and audience growth campaigns.',
					'items'  => array(
						'Facebook + Instagram Complete Management',
						'15 Premium Creative Posts / Month',
						'Premium Graphic Designs & Carousels',
						'Strategic Monthly Content Calendar',
						'Creative Captions & Keyword Research',
						'Stories & Audience Engagement',
						'Community & Comment Management',
						'Competitor & Trend Analysis',
						'Monthly Performance Analytics',
						'Priority Customer Support',
						'Official Commercial Invoice',
					),
				),
			),
			'approach_title' => array( 'Three Steps, From ', 'Idea to Impact' ),
			'approach'       => array(
				array( 'Research & Strategise', 'We understand your business, research your industry, identify content opportunities and develop a social media strategy with relevant topics, reel ideas and scripts. Every plan is shaped around your brand, audience and business goals.' ),
				array( 'Shoot, Create & Publish', 'Our team handles professional video shoots, creative production, high-quality editing and content publishing to maintain a consistent brand presence across your social media platforms.' ),
				array( 'Analyse & Grow', 'We track content performance, study audience responses and continuously improve our content strategy to increase reach, engagement and brand visibility.' ),
			),
			'benefits'       => array(
				array( 'Professional Content Quality', 'Stand out with professionally shot reels, quality editing and creative storytelling that gives your brand a polished and consistent look.' ),
				array( 'Consistent Brand Presence', 'Stay active and relevant with planned, researched and regularly published content that keeps your audience connected with your brand.' ),
				array( 'Content With Direction', 'Every piece of content is created with a purpose, from attracting attention to building brand recognition and supporting your business goals.' ),
			),
			'why'            => array(
				'Why Choose Loopin as Your Social Media Marketing Agency in Chennai?',
				'We bring strategy, creative production and consistent execution together under one roof. From the first content idea to the final published post, we help businesses build a social media presence with clear direction and purpose.',
			),
			'cta'            => array(
				'heading' => array( 'Ready to Elevate Your ', 'Social Presence', '?' ),
				'lead'    => 'Let’s turn your brand’s ideas into engaging content and build a social presence that gets noticed.',
				'text'    => 'Whether you’re looking to improve your Instagram presence, create professional reels or manage your social media consistently, Loopin Marketing is ready to help.',
			),
		),
		'meta-ads'                  => array(
			'title'       => 'Meta Ads Agency in Chennai',
			'intro'       => 'Turn Facebook and Instagram into powerful channels for business growth. At Loopin Marketing, we create and manage Meta advertising campaigns that turn audience attention into quality enquiries and sales. As a Meta Ads agency in Chennai, we combine strategic audience targeting, creative testing and conversion tracking to make your advertising budget work towards measurable business goals.',
			'offer_intro' => 'Our Meta Ads services cover everything from campaign planning and setup to ongoing optimisation and performance tracking.',
			'offerings'   => array(
				'Full-funnel campaign strategy: awareness, consideration and conversion',
				'Audience planning, retargeting and lookalike audiences',
				'Ad creative and copy built for testing',
				'Meta Pixel and Conversions API setup',
				'Budget management and daily optimisation',
				'Campaign monitoring and performance analysis',
				'Weekly performance reporting',
			),
			'plans'       => array(
				array(
					'tag'    => 'Starter Plan',
					'name'   => 'Foundation',
					'price'  => '₹4,999',
					'period' => '/month',
					'note'   => 'Ad spend separate',
					'text'   => 'Build your digital advertising foundation with targeted Facebook and Instagram campaigns designed to generate local awareness and enquiries.',
					'items'  => array(
						'Facebook & Instagram Ads Management',
						'1 Campaign Setup & Management',
						'Local Audience & Location Targeting',
						'2 Custom Ad Creatives',
						'Ad Copywriting & CTA Optimization',
						'WhatsApp & Call Lead Generation Setup',
						'Basic Audience Research',
						'Weekly Campaign Monitoring',
						'Monthly Performance Report',
						'Official Commercial Invoice',
					),
				),
				array(
					'tag'      => 'Most Popular',
					'name'     => 'Advanced',
					'price'    => '₹7,999',
					'period'   => '/month',
					'note'     => 'Ad spend separate',
					'featured' => true,
					'text'     => 'Scale your advertising performance through strategic targeting, creative testing and optimized lead generation funnels.',
					'items'    => array(
						'Complete Facebook & Instagram Ads Management',
						'Up to 2 Campaigns Management',
						'Advanced Audience Research & Segmentation',
						'4 Custom Ad Creatives',
						'Strategic Ad Copywriting',
						'A/B Testing for Creatives & Ad Copies',
						'Custom & Lookalike Audience Setup (where eligible)',
						'WhatsApp & Instant Lead Form Integration',
						'Retargeting Campaign Setup',
						'Weekly Campaign Optimization',
						'Cost-Per-Lead Performance Tracking',
						'Detailed Monthly Insights Report',
						'Official Commercial Invoice',
					),
				),
				array(
					'tag'    => 'Premium Plan',
					'name'   => 'Signature',
					'price'  => '₹14,999',
					'period' => '/month',
					'note'   => 'Ad spend separate',
					'text'   => 'Experience a comprehensive advertising strategy with full-funnel campaign management, advanced retargeting and performance-focused optimization.',
					'items'  => array(
						'Complete Meta Ads Strategy & Management',
						'Up to 3 Campaigns Management',
						'Multi-Audience & Multi-Location Targeting',
						'6 Premium Ad Creatives',
						'Advanced Ad Copywriting & Creative Strategy',
						'Continuous A/B Testing & Optimization',
						'Custom & Lookalike Audience Segmentation',
						'Full-Funnel Retargeting Campaigns',
						'WhatsApp & Lead Form Funnel Optimization',
						'Meta Pixel & Conversion Tracking Setup',
						'Landing Page Conversion Recommendations',
						'Weekly Performance & Lead Quality Analysis',
						'Priority Campaign Support',
						'Comprehensive Monthly Performance Report',
						'Official Commercial Invoice',
					),
				),
				array(
					'tag'     => 'Custom Pricing',
					'name'    => 'Customized Meta Advertising Strategy',
					'note'    => 'Pricing based on business requirements and campaign scope',
					'wide'    => true,
					'button'  => 'Request Custom Quote',
					'enquiry' => 'Custom Pricing',
					'text'    => 'Tailored advertising solutions designed around your business goals, target audience, industry and growth ambitions.',
					'items'   => array(
						'Facebook & Instagram Ads Management',
						'Tailored Campaign Architecture',
						'Advanced Audience Research & Targeting',
						'Custom Ad Creatives & Copywriting',
						'A/B Testing & Performance Optimization',
						'Lead Generation & Conversion Funnels',
						'WhatsApp & Landing Page Integration',
						'Advanced Retargeting Strategies',
						'Meta Pixel & Conversion Tracking',
						'Multi-Location & Multi-Industry Campaigns',
						'Detailed Performance Analytics & Reporting',
						'Dedicated Account Management',
						'Flexible Advertising Budget Planning',
						'Official Commercial Invoice',
					),
				),
			),
			'approach'    => array(
				array( 'Set Up & Track', 'We audit your existing ad account, review tracking and establish the numbers that matter to your business, including cost per lead, cost per purchase and return on ad spend. As a Meta Ads agency in Chennai, we build the campaign foundation around your business objectives.' ),
				array( 'Launch & Test', 'We launch a structured campaign setup and test different creative angles, audiences and ad formats to understand what your potential customers respond to.' ),
				array( 'Scale What Works', 'We allocate more budget to winning ads and audiences while reviewing and improving underperforming campaigns. Our focus is on making informed decisions that improve campaign efficiency over time.' ),
			),
			'benefits'    => array(
				array( 'Spend With Purpose', 'Every rupee is allocated towards a clear advertising objective, with campaign performance tracked against your business goals.' ),
				array( 'Faster Learning', 'Structured creative and audience testing helps identify effective advertising approaches and uncover new opportunities.' ),
				array( 'Clear Reporting', 'Stay informed about your advertising spend, leads, conversions and campaign performance with transparent reporting.' ),
			),
			'why'         => array(
				'Why Choose Loopin as Your Meta Ads Agency in Chennai?',
				'We combine advertising strategy, creative thinking and performance tracking to build campaigns around your business goals. From campaign setup to continuous optimisation, we focus on reaching the right audience and turning advertising opportunities into meaningful business results.',
			),
			'cta'         => array(
				'heading' => array( 'Ready to Get More From Your ', 'Meta Ads', '?' ),
				'lead'    => '',
				'text'    => 'Let’s build advertising campaigns that reach the right people, generate quality enquiries and support your business growth.',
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
