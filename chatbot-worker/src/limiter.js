import { DurableObject } from 'cloudflare:workers';

/**
 * One instance counts every chat message.
 *
 * - Global daily cap: one row per UTC day in SQLite, so the free Neurons never run out.
 * - Per-visitor limits: kept in memory only, keyed by a hash of the visitor's IP and the day.
 *   Nothing about visitors is written to storage. If the object restarts the counts reset,
 *   which only makes the limit more lenient.
 */
export class Limiter extends DurableObject {
	constructor(ctx, env) {
		super(ctx, env);
		this.visitors = new Map();
		ctx.storage.sql.exec('CREATE TABLE IF NOT EXISTS daily (day TEXT PRIMARY KEY, count INTEGER NOT NULL)');
	}

	/**
	 * Check and record one message.
	 *
	 * @param {string} visitor Hashed visitor key.
	 * @param {{dailyCap:number, perWindow:number, windowSeconds:number, perDay:number}} limits
	 * @returns {{ok: boolean, reason?: 'daily'|'visitor'}}
	 */
	check(visitor, limits) {
		const now = Date.now();
		const day = new Date(now).toISOString().slice(0, 10);
		const sql = this.ctx.storage.sql;

		const row = sql.exec('SELECT count FROM daily WHERE day = ?', day).toArray()[0];
		const used = row ? row.count : 0;
		if (limits.usesAI && used >= limits.dailyCap) {
			return { ok: false, reason: 'daily' };
		}

		let entry = this.visitors.get(visitor);
		if (!entry || entry.day !== day) {
			entry = { day, total: 0, recent: [] };
		}
		const windowStart = now - limits.windowSeconds * 1000;
		entry.recent = entry.recent.filter((time) => time > windowStart);
		if (entry.recent.length >= limits.perWindow || entry.total >= limits.perDay) {
			this.visitors.set(visitor, entry);
			return { ok: false, reason: 'visitor' };
		}

		entry.recent.push(now);
		entry.total += 1;
		this.visitors.set(visitor, entry);

		// Only model replies use Neurons, so only they count towards the daily cap.
		if (limits.usesAI) {
			sql.exec(
				'INSERT INTO daily (day, count) VALUES (?, 1) ON CONFLICT(day) DO UPDATE SET count = count + 1',
				day
			);
			sql.exec('DELETE FROM daily WHERE day < ?', day);
		}

		// Drop yesterday's visitors so the map cannot grow without limit.
		if (this.visitors.size > 2000) {
			for (const [key, value] of this.visitors) {
				if (value.day !== day) {
					this.visitors.delete(key);
				}
			}
		}

		return { ok: true };
	}
}
