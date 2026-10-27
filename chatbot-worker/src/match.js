/**
 * Match jobs to what a candidate asked for, in code, so the small model only has to write
 * the answer. Returns a ranked shortlist, or nothing when the message is not a job search.
 */

const WORK_STYLES = {
	remote: [/\bremote(ly)?\b/, /\bwork(ing)? from home\b/, /\bwfh\b/, /\bhome[- ]based\b/],
	hybrid: [/\bhybrid\b/, /\bflexible\b/],
	office: [/\b(in|from) (the )?office\b/, /\boffice[- ]based\b/, /\bon[- ]?site\b/, /\bin person\b/],
};

const CONTRACTS = {
	permanent: [/\bpermanent\b/, /\bperm\b/, /\bfull[- ]time\b/, /\bsalaried\b/],
	contract: [/\bcontract(or|s)?\b/, /\bday rate\b/, /\binterim\b/],
	freelance: [/\bfreelanc(e|er|ing)\b/, /\bself[- ]employed\b/],
};

const SECTORS = {
	marketing: [/\bmarketing\b/, /\bmarketer\b/, /\bbrand\b/, /\bcrm\b/, /\blifecycle\b/, /\bpaid (social|media|search)\b/, /\bperformance\b/],
	creative: [/\bcreative\b/, /\bdesign(er|ers)?\b/, /\bmotion\b/, /\banimat(ion|or)\b/, /\bart direct(or|ion)\b/, /\bbranding\b/, /\bgraphic\b/],
	content: [/\bcontent\b/, /\bcopy ?writ(er|ing)\b/, /\bwrit(er|ing)\b/, /\beditor(ial)?\b/, /\bseo\b/],
	digital: [/\bdigital\b/, /\bux\b/, /\bui\b/, /\bproduct\b/, /\buser research\b/],
	data: [/\bdata\b/, /\banalyst\b/, /\banalytics\b/, /\bsql\b/, /\bdbt\b/, /\binsight\b/],
};

const LOCATIONS = ['london', 'manchester', 'leeds', 'bristol', 'edinburgh'];

// A job search needs search intent ("find", "any", "do you have") as well as something to search for.
const SEARCH_WORDS = /\b(find|show|search|looking for|look for|recommend|suggest|any|anything|something|available|have you got|do you have|got any|list|what (jobs|roles)|which (jobs|roles)|interested in)\b/;
const JOB_WORDS = /\b(job|jobs|role|roles|position|positions|vacanc(y|ies)|opening|openings|work|gig|gigs|career|opportunit(y|ies)|anything|something)\b/;
const EMPLOYER_WORDS = /\b(i'?m hiring|we'?re hiring|i am hiring|we are hiring|need to hire|looking to hire|recruit for|our team needs|fee|fees|charge|cost)\b/;
// Questions about the team ("who handles data roles?") go to the model, which knows the consultants.
const PEOPLE_WORDS = /\b(who|whom|consultants?|recruiters?|founder|founded|speak to|talk to)\b/;

const STOP = new Set(
	'a an and are any as at be can do for from have i im in is it looking me my of on or role roles job jobs the to want what with work would you your there something like'.split(' ')
);

const match = (text, patterns) => patterns.some((pattern) => pattern.test(text));
const picks = (text, groups) => Object.keys(groups).filter((key) => match(text, groups[key]));
const annual = (amount, period) => amount * (period === 'day' ? 220 : period === 'hour' ? 1650 : 1);

/**
 * @param {Array<{role:string, content:string}>} history
 * @param {Array} jobs Cleaned jobs.
 * @returns {{search: boolean, mode: 'exact'|'closest'|'general'|'none', jobs: Array}}
 */
export function shortlist(history, jobs) {
	const users = history.filter((m) => m.role === 'user').slice(-2).map((m) => m.content.toLowerCase());
	const latest = users[users.length - 1] || '';
	const text = users.join(' ');

	const styles = picks(text, WORK_STYLES);
	const contracts = picks(text, CONTRACTS);
	const sectors = picks(latest, SECTORS).length ? picks(latest, SECTORS) : picks(text, SECTORS);
	const places = LOCATIONS.filter((place) => text.includes(place));
	const salary = minSalary(text);

	// Whole-word title matching, so "write" does not match "Copywriter". Plurals count ("designers").
	const titleWords = (latest.match(/[a-z]{4,}/g) || []).filter((word) => !STOP.has(word));
	const wordsOf = (job) => job.title.toLowerCase().match(/[a-z]+/g) || [];
	const titleHit = (job) => titleWords.some((word) => wordsOf(job).some((w) => w === word || w + 's' === word));
	const mentionsTitle = jobs.some(titleHit);
	// The detail view is only for a job named in full, for example "the Analytics Engineer job".
	const named = jobs.find((job) => latest.includes(job.title.toLowerCase()));

	// Only the latest message decides whether this is a job search, so follow-ups such as
	// "tell me more about the first one" go to the model. Filters then use both messages, so
	// refinements such as "what about London?" keep the earlier criteria.
	const employerOnly = EMPLOYER_WORDS.test(latest) && !SEARCH_WORDS.test(latest.replace(/hiring|hire/g, ''));
	const aboutPeople = PEOPLE_WORDS.test(latest) && !SEARCH_WORDS.test(latest);
	const latestSignals =
		picks(latest, WORK_STYLES).length || picks(latest, CONTRACTS).length || LOCATIONS.some((place) => latest.includes(place)) || minSalary(latest);
	const asking = SEARCH_WORDS.test(latest);
	const search =
		!employerOnly &&
		!aboutPeople &&
		(latestSignals ||
			named ||
			(asking && (JOB_WORDS.test(latest) || picks(latest, SECTORS).length || mentionsTitle)) ||
			(mentionsTitle && /\b(job|jobs|role|roles|position|positions|vacanc(y|ies)|opening|openings|gig|gigs)\b/.test(latest)));
	if (!search) {
		return { search: false, mode: 'none', jobs: [] };
	}

	const hard = (job) =>
		(!styles.length || styles.some((style) => job.work_style.toLowerCase() === style || (style === 'remote' && job.location.toLowerCase() === 'remote'))) &&
		(!contracts.length || contracts.includes(job.contract_type.toLowerCase())) &&
		(!places.length || places.includes(job.location.toLowerCase()) || job.location.toLowerCase() === 'remote') &&
		(!salary || annual(job.salary.max || job.salary.min, job.salary.period) >= salary);

	const score = (job) => {
		const haystack = `${job.title} ${job.summary} ${job.company}`.toLowerCase();
		let points = 0;
		if (sectors.includes(job.sector.toLowerCase())) {
			points += 4;
		}
		sectors.forEach((sector) => {
			if (match(job.title.toLowerCase(), SECTORS[sector])) {
				points += 3;
			}
		});
		titleWords.forEach((word) => {
			if (wordsOf(job).some((w) => w === word || w + 's' === word)) {
				points += 3;
			} else if (new RegExp(`\\b${word}\\b`).test(haystack)) {
				points += 1;
			}
		});
		if (places.includes(job.location.toLowerCase())) {
			points += 2;
		}
		return points;
	};

	const ranked = jobs
		.map((job, index) => ({ job, index, score: score(job), fits: hard(job) }))
		.sort((a, b) => b.fits - a.fits || b.score - a.score || a.index - b.index);

	const sectorHit = (job) => sectors.includes(job.sector.toLowerCase()) || sectors.some((sector) => match(job.title.toLowerCase(), SECTORS[sector]));
	const criteria = styles.length + contracts.length + places.length + (salary ? 1 : 0) + sectors.length + (mentionsTitle ? 1 : 0);

	// No criteria we can check (for example only a town we do not cover): show the newest roles.
	if (!criteria) {
		return { search: true, mode: 'general', jobs: jobs.slice(0, 3) };
	}

	const exact = ranked.filter((item) => item.fits && (sectors.length ? sectorHit(item.job) : !mentionsTitle || titleHit(item.job)));
	if (exact.length) {
		return { search: true, mode: 'exact', jobs: exact.slice(0, 3).map((item) => item.job), detail: named || null };
	}
	// Nothing fits everything they asked for: offer the closest roles and say so.
	return { search: true, mode: 'closest', jobs: ranked.slice(0, 3).map((item) => item.job) };
}

function minSalary(text) {
	const match = text.match(/£?\s?(\d{2,3})(?:,000|k)\b/) || text.match(/£\s?(\d{2,3}),?(\d{3})\b/);
	if (!match) {
		return 0;
	}
	const value = Number(match[1]) * 1000;
	return value >= 15000 && value <= 300000 ? value : 0;
}
