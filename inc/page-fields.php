<?php
/**
 * Editable page copy: field definitions plus the seed value for each field.
 * Values are copied from /content. Used by inc/acf-fields.php and inc/seed.php.
 *
 * Each page: slug => [ 'title' => page title, 'tabs' => [ tab label => [ field, ... ] ] ].
 * Each field: [ name, label, type (text|textarea), seed value ].
 *
 * @package Affinity_Talent
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function affinity_recruitment_page_fields() {
	return array(
		'home'          => array(
			'title' => 'Home',
			'tabs'  => array(
				'Hero'              => array(
					array( 'hero_chip', 'Chip', 'text', 'Marketing, creative and digital recruitment' ),
					array( 'hero_headline', 'Headline', 'text', 'Marketing, creative and digital people, placed properly.' ),
					array( 'hero_highlight', 'Highlighted word', 'text', 'properly' ),
					array( 'hero_subline', 'Subline', 'textarea', "We're a London recruitment agency that fills marketing, creative, content, digital and data roles across the UK. We take fewer briefs and see them through." ),
					array( 'hero_primary_button', 'Primary button', 'text', 'Browse jobs' ),
					array( 'hero_secondary_button', 'Secondary button', 'text', 'Hire with us' ),
					array( 'search_keyword_label', 'Search keyword label (screen readers)', 'text', 'Keyword' ),
					array( 'search_keyword_placeholder', 'Search keyword placeholder', 'text', 'Job title, skill or keyword' ),
					array( 'search_location_label', 'Search location label (screen readers)', 'text', 'Location' ),
					array( 'search_location_placeholder', 'Search location placeholder', 'text', 'Town, city or remote' ),
					array( 'search_button', 'Search button', 'text', 'Find jobs' ),
					array( 'quick_remote_label', 'Remote quick link', 'text', 'Remote only' ),
				),
				'Intro'             => array(
					array( 'intro', 'Intro', 'textarea', 'Affinity Talent started in 2016 with a simple idea: recruiters who understand the work make better matches. Our consultants have run campaigns, built brands, written copy and shipped products, so they know what a good portfolio looks like and what a role needs. We work with in-house teams, agencies and start-ups from Edinburgh to Bristol, and with the people who make their work happen.' ),
				),
				'Stats'             => array(
					array( 'stat_1_figure', 'Stat 1 figure', 'text', '1,400+' ),
					array( 'stat_1_label', 'Stat 1 label', 'text', 'Placements made since 2016' ),
					array( 'stat_2_figure', 'Stat 2 figure', 'text', '19 days' ),
					array( 'stat_2_label', 'Stat 2 label', 'text', 'Average time from brief to accepted offer' ),
					array( 'stat_3_figure', 'Stat 3 figure', 'text', '92%' ),
					array( 'stat_3_label', 'Stat 3 label', 'text', 'Permanent hires still in post after 12 months' ),
					array( 'stat_4_figure', 'Stat 4 figure', 'text', '340' ),
					array( 'stat_4_label', 'Stat 4 label', 'text', "Employers we've recruited for across the UK" ),
				),
				'Why work with us'  => array(
					array( 'reasons_heading', 'Heading', 'text', 'Why work with us' ),
					array( 'reason_1_title', 'Reason 1 title', 'text', 'We know the work' ),
					array( 'reason_1_text', 'Reason 1 text', 'textarea', 'Every consultant specialises in one area, such as performance marketing, design or data. They can talk through your portfolio or your brief in detail on the first call.' ),
					array( 'reason_2_title', 'Reason 2 title', 'text', "Shortlists you'll actually read" ),
					array( 'reason_2_text', 'Reason 2 text', 'textarea', 'Employers get three to five candidates within five working days, each with a written note on why they fit. No CV dumps.' ),
					array( 'reason_3_title', 'Reason 3 title', 'text', 'Straight answers, both ways' ),
					array( 'reason_3_text', 'Reason 3 text', 'textarea', "Candidates hear back after every stage, including when it's a no. Employers get honest advice on salary, timing and what the market will bear." ),
				),
				'Latest jobs'       => array(
					array( 'jobs_tagline', 'Tagline', 'text', 'Latest jobs' ),
					array( 'jobs_heading', 'Heading', 'text', 'New this week' ),
					array( 'jobs_subline', 'Subline', 'textarea', "A selection of roles we're recruiting for right now." ),
					array( 'jobs_link', 'Link text', 'text', 'See all jobs' ),
					array( 'results_text', 'Results text ({shown} and {total} are replaced)', 'text', 'Showing {shown} of {total} live roles' ),
					array( 'sort_label', 'Sort label (screen readers)', 'text', 'Sort by' ),
					array( 'sort_newest', 'Sort option: newest', 'text', 'Newest first' ),
					array( 'sort_salary', 'Sort option: salary', 'text', 'Highest salary' ),
					array( 'salary_year_label', 'Salary period: per year', 'text', 'a year' ),
					array( 'salary_day_label', 'Salary period: per day', 'text', 'a day' ),
				),
				'Job filters'       => array(
					array( 'filters_title', 'Panel title', 'text', 'Filters' ),
					array( 'filters_count', 'Count ({count} is replaced)', 'text', '{count} jobs' ),
					array( 'filters_count_one', 'Count for one job', 'text', '{count} job' ),
					array( 'filters_keyword_label', 'Keyword label', 'text', 'Keyword' ),
					array( 'filters_keyword_placeholder', 'Keyword placeholder', 'text', 'Search these jobs' ),
					array( 'filters_sector_label', 'Sector label', 'text', 'Sector' ),
					array( 'filters_location_label', 'Location label', 'text', 'Location' ),
					array( 'filters_location_any', 'Location: any', 'text', 'Anywhere in the UK' ),
					array( 'filters_contract_label', 'Contract type label', 'text', 'Contract type' ),
					array( 'filters_work_style_label', 'Work style label', 'text', 'Work style' ),
					array( 'filters_salary_label', 'Salary label', 'text', 'Salary per year' ),
					array( 'filters_salary_min_label', 'Minimum salary label (screen readers)', 'text', 'Minimum salary' ),
					array( 'filters_salary_max_label', 'Maximum salary label (screen readers)', 'text', 'Maximum salary' ),
					array( 'filters_button', 'Button ({count} is replaced)', 'text', 'Show {count} jobs' ),
					array( 'filters_button_one', 'Button for one job', 'text', 'Show {count} job' ),
					array( 'filters_clear', 'Clear link', 'text', 'Clear all' ),
				),
				'Candidate panel'   => array(
					array( 'candidate_heading', 'Heading', 'text', 'Looking for your next role?' ),
					array( 'candidate_text', 'Text', 'textarea', "Apply for a live job or register with us so we can bring you roles before they're advertised. It never costs you anything." ),
					array( 'candidate_point_1', 'Point 1', 'text', 'Consultants who know the work' ),
					array( 'candidate_point_2', 'Point 2', 'text', 'Feedback after every stage, even a no' ),
					array( 'candidate_button', 'Button', 'text', 'Register with us' ),
				),
				'Employer panel'    => array(
					array( 'employer_heading', 'Heading', 'text', 'Got a role to fill?' ),
					array( 'employer_text', 'Text', 'textarea', 'Tell us what you need and a specialist consultant will call you within one working day. You only pay if you hire.' ),
					array( 'employer_point_1', 'Point 1', 'text', 'Three to five candidates in five working days' ),
					array( 'employer_point_2', 'Point 2', 'text', 'Honest advice on salary and timing' ),
					array( 'employer_button', 'Button', 'text', 'Start a brief' ),
				),
				'Closing CTA'       => array(
					array( 'closing_heading', 'Heading', 'text', "Hiring or looking? Let's talk." ),
					array( 'closing_text', 'Text', 'textarea', 'Call +44 20 0000 0000 or send us a message. A specialist consultant will get back to you within one working day.' ),
					array( 'closing_primary_button', 'Primary button', 'text', 'Register with us' ),
					array( 'closing_secondary_button', 'Secondary button', 'text', 'Get in touch' ),
				),
			),
		),

		'for-employers' => array(
			'title' => 'For Employers',
			'tabs'  => array(
				'Hero'                => array(
					array( 'hero_headline', 'Headline', 'text', 'Hire the people who make your brand work.' ),
					array( 'hero_subline', 'Subline', 'textarea', 'Permanent, contract and freelance recruitment for marketing, creative, content, digital and data teams across the UK.' ),
				),
				'Who we recruit for'  => array(
					array( 'who_heading', 'Heading', 'text', 'Who we recruit for' ),
					array( 'who_intro', 'Intro', 'textarea', 'We work with in-house marketing teams, creative and digital agencies, and start-ups and scale-ups that need specialist skills quickly. Our clients range from 10-person studios to national retailers and financial services groups.' ),
					array( 'who_levels', 'Levels', 'textarea', 'We recruit at every level, from executives to heads of department, across five areas:' ),
					array( 'area_1_name', 'Area 1 name', 'text', 'Marketing' ),
					array( 'area_1_roles', 'Area 1 roles', 'textarea', 'performance, brand, CRM and lifecycle, product marketing, partnerships' ),
					array( 'area_2_name', 'Area 2 name', 'text', 'Creative' ),
					array( 'area_2_roles', 'Area 2 roles', 'textarea', 'design, art direction, motion, creative leadership' ),
					array( 'area_3_name', 'Area 3 name', 'text', 'Content' ),
					array( 'area_3_roles', 'Area 3 roles', 'textarea', 'copywriting, editorial, content strategy, SEO content, social' ),
					array( 'area_4_name', 'Area 4 name', 'text', 'Digital' ),
					array( 'area_4_roles', 'Area 4 roles', 'textarea', 'UX and product design, product management, digital project management' ),
					array( 'area_5_name', 'Area 5 name', 'text', 'Data' ),
					array( 'area_5_roles', 'Area 5 roles', 'textarea', 'marketing analytics, analytics engineering, insight and measurement' ),
				),
				'Process'             => array(
					array( 'process_heading', 'Heading', 'text', 'Our process' ),
					array( 'step_1_title', 'Step 1 title', 'text', 'Brief' ),
					array( 'step_1_text', 'Step 1 text', 'textarea', 'A specialist consultant calls you within one working day. We spend 30 minutes on the role, the team and what good looks like, then send back a written brief and honest advice on salary or day rate.' ),
					array( 'step_2_title', 'Step 2 title', 'text', 'Search' ),
					array( 'step_2_text', 'Step 2 text', 'textarea', "We go to our own network first, then search and approach people who aren't actively looking. You get a shortlist of three to five candidates within five working days, each with a short note on why they fit." ),
					array( 'step_3_title', 'Step 3 title', 'text', 'Interview' ),
					array( 'step_3_text', 'Step 3 text', 'textarea', "We arrange interviews, prepare candidates and collect feedback from both sides within 24 hours. If the shortlist isn't right, we adjust the brief and go again at no extra cost." ),
					array( 'step_4_title', 'Step 4 title', 'text', 'Offer and onboarding' ),
					array( 'step_4_text', 'Step 4 text', 'textarea', 'We manage the offer, handle any negotiation and keep in touch with your new hire before they start. After they join, we check in at one week, one month and three months.' ),
				),
				'What makes us different' => array(
					array( 'different_heading', 'Heading', 'text', 'What makes us different' ),
					array( 'different_1_title', 'Point 1 title', 'text', 'Specialists, not generalists.' ),
					array( 'different_1_text', 'Point 1 text', 'textarea', 'Each consultant covers one area and knows the work, the tools and the going rates.' ),
					array( 'different_2_title', 'Point 2 title', 'text', 'Small shortlists.' ),
					array( 'different_2_text', 'Point 2 text', 'textarea', "Three to five people you'd want to meet, not a pile of CVs." ),
					array( 'different_3_title', 'Point 3 title', 'text', 'One point of contact.' ),
					array( 'different_3_text', 'Point 3 text', 'textarea', 'The consultant who takes your brief is the one who fills it.' ),
					array( 'different_4_title', 'Point 4 title', 'text', 'Honest advice.' ),
					array( 'different_4_text', 'Point 4 text', 'textarea', "If the salary is too low or the role is too broad, we'll tell you on the first call." ),
					array( 'different_5_title', 'Point 5 title', 'text', 'We stay in touch.' ),
					array( 'different_5_text', 'Point 5 text', 'textarea', "92% of the permanent hires we've made are still in post after 12 months." ),
				),
				'Fees'                => array(
					array( 'fees_heading', 'Heading', 'text', 'Fees' ),
					array( 'fees_intro', 'Intro', 'textarea', 'We keep it simple and you never pay anything up front.' ),
					array( 'fee_1_title', 'Fee 1 title', 'text', 'Permanent roles:' ),
					array( 'fee_1_text', 'Fee 1 text', 'textarea', "a one-off fee of 15% of the first year's base salary, payable only when your new hire starts. Invoices are due within 30 days of the start date." ),
					array( 'fee_2_title', 'Fee 2 title', 'text', 'Our guarantee:' ),
					array( 'fee_2_text', 'Fee 2 text', 'textarea', "if a permanent hire leaves within the first 12 weeks, we'll find a replacement free of charge." ),
					array( 'fee_3_title', 'Fee 3 title', 'text', 'Contract and freelance roles:' ),
					array( 'fee_3_text', 'Fee 3 text', 'textarea', "no placement fee. You pay an agreed day rate that includes our margin, and we handle timesheets, invoicing and payment to the contractor. We'll tell you the margin before you commit." ),
					array( 'fee_4_title', 'Fee 4 title', 'text', 'Senior and exclusive searches:' ),
					array( 'fee_4_text', 'Fee 4 text', 'textarea', 'for roles above £80,000, we can run a retained search. The fee is the same 15%, split into three stages: on starting the search, on shortlist and on placement.' ),
					array( 'fees_note', 'Note', 'text', 'Candidates never pay us anything.' ),
				),
				'Call to action'      => array(
					array( 'cta_heading', 'Heading', 'text', 'Tell us about your role' ),
					array( 'cta_text', 'Text', 'textarea', 'Share a few details and a specialist consultant will call you within one working day.' ),
					array( 'cta_button', 'Button', 'text', 'Start a brief' ),
					array( 'cta_secondary', 'Secondary text', 'textarea', 'Prefer to talk? Call +44 20 0000 0000 or email hiring@affinitytalent.example' ),
				),
			),
		),

		'contact'       => array(
			'title' => 'Contact',
			'tabs'  => array(
				'Hero'                => array(
					array( 'hero_headline', 'Headline', 'text', 'Get in touch.' ),
					array( 'hero_subline', 'Subline', 'textarea', 'Hiring, job hunting or just have a question? Pick the form that suits you, or call us during opening hours.' ),
				),
				'Details'             => array(
					array( 'office_heading', 'Office heading', 'text', 'Office' ),
					array( 'office_address', 'Office address', 'textarea', "Affinity Talent\nStudio 4, 18 Fennimore Yard\nShoreditch\nLondon EC2A 4TQ" ),
					array( 'office_directions', 'Directions', 'text', "Five minutes' walk from Old Street station." ),
					array( 'phone_heading', 'Phone heading', 'text', 'Phone' ),
					array( 'phone', 'Phone', 'text', '+44 20 0000 0000' ),
					array( 'email_heading', 'Email heading', 'text', 'Email' ),
					array( 'email_general_label', 'General email label', 'text', 'General enquiries and candidates' ),
					array( 'email_general', 'General email', 'text', 'hello@affinitytalent.example' ),
					array( 'email_employers_label', 'Employer email label', 'text', 'Employers' ),
					array( 'email_employers', 'Employer email', 'text', 'hiring@affinitytalent.example' ),
					array( 'hours_heading', 'Opening hours heading', 'text', 'Opening hours' ),
					array( 'hours', 'Opening hours (one per line)', 'textarea', "Monday to Thursday: 8:30am to 6pm\nFriday: 8:30am to 5pm\nSaturday, Sunday and bank holidays: closed" ),
					array( 'hours_note', 'Opening hours note', 'text', 'Messages sent outside these hours are answered the next working day.' ),
				),
				'Employer form'       => array(
					array( 'employer_form_heading', 'Heading', 'text', 'Hiring? Tell us about the role' ),
					array( 'employer_form_intro', 'Intro', 'textarea', 'A specialist consultant will call you within one working day.' ),
					array( 'employer_form_name_label', 'Name label', 'text', 'Your name' ),
					array( 'employer_form_name_placeholder', 'Name placeholder', 'text', 'Jane Smith' ),
					array( 'employer_form_company_label', 'Company label', 'text', 'Company' ),
					array( 'employer_form_company_placeholder', 'Company placeholder', 'text', 'Company name' ),
					array( 'employer_form_email_label', 'Email label', 'text', 'Work email' ),
					array( 'employer_form_email_placeholder', 'Email placeholder', 'text', 'you@company.example' ),
					array( 'employer_form_role_label', 'Role label', 'text', 'Role to fill' ),
					array( 'employer_form_role_placeholder', 'Role placeholder', 'text', 'For example, Senior UX Designer' ),
					array( 'employer_form_message_label', 'Message label', 'text', 'Message' ),
					array( 'employer_form_message_placeholder', 'Message placeholder', 'textarea', 'Tell us about the team, the timing and the salary or day rate if you know it' ),
					array( 'employer_form_button', 'Button', 'text', 'Send enquiry' ),
				),
				'General form'        => array(
					array( 'general_form_heading', 'Heading', 'text', 'Everything else' ),
					array( 'general_form_intro', 'Intro', 'textarea', 'Questions about a job, registering with us or anything else. We reply within one working day.' ),
					array( 'general_form_name_label', 'Name label', 'text', 'Your name' ),
					array( 'general_form_name_placeholder', 'Name placeholder', 'text', 'Jane Smith' ),
					array( 'general_form_email_label', 'Email label', 'text', 'Email' ),
					array( 'general_form_email_placeholder', 'Email placeholder', 'text', 'you@email.example' ),
					array( 'general_form_topic_label', 'Topic label', 'text', "What's this about?" ),
					array( 'general_form_topic_options', 'Topic options (one per line)', 'textarea', "I'm looking for work\nA question about a job\nSomething else" ),
					array( 'general_form_message_label', 'Message label', 'text', 'Message' ),
					array( 'general_form_message_placeholder', 'Message placeholder', 'text', 'How can we help?' ),
					array( 'general_form_button', 'Button', 'text', 'Send message' ),
				),
				'Form messages'       => array(
					array( 'demo_notice', 'Demo notice (shown on submit)', 'textarea', 'Thanks for trying the form. This is a demo site, so nothing has been sent and no details have been stored.' ),
					array( 'validation_message', 'Required fields message', 'text', 'Please fill in the fields marked as required.' ),
					array( 'email_validation_message', 'Email message', 'text', 'Please enter a valid email address.' ),
				),
			),
		),
	);
}
