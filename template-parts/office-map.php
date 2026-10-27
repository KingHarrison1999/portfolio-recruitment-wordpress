<?php
/**
 * Hand-drawn sketch of the streets around the office. Not a real map, and decorative:
 * the address is always written out next to it. Labels come from the "Office map" tab of the Home page fields.
 *
 * @package Affinity_Talent
 */

$c = 'affinity_recruitment_copy';
?>
<div class="map" aria-hidden="true">
	<svg viewBox="0 0 600 360" focusable="false">
		<rect width="600" height="360" fill="#E2F6EC"/>
		<path d="M-10 250C120 236 220 200 300 180S470 120 610 110" stroke="#fff" stroke-width="26" fill="none"/>
		<path d="M180 -10C196 90 214 170 240 370" stroke="#fff" stroke-width="20" fill="none"/>
		<path d="M420 -10c-10 120-6 240 10 380" stroke="#fff" stroke-width="16" fill="none"/>
		<path d="M-10 90c160 10 300 30 620 0" stroke="#fff" stroke-width="12" fill="none"/>
		<circle cx="214" cy="196" r="34" fill="none" stroke="#fff" stroke-width="18"/>
		<circle cx="214" cy="196" r="12" fill="#13665B"/>
		<text x="252" y="232" font-family="Nunito Sans, sans-serif" font-weight="800" font-size="15" fill="#0E4D45"><?php echo esc_html( $c( 'map_station' ) ); ?></text>
		<path d="M300 180c30-10 60-24 90-30" stroke="#FF7AB6" stroke-width="4" stroke-dasharray="2 10" stroke-linecap="round" fill="none"/>
		<path d="M404 92c-14 0-24 10-24 23 0 18 24 39 24 39s24-21 24-39c0-13-10-23-24-23z" fill="#FF7AB6" stroke="#062B26" stroke-width="3"/>
		<circle cx="404" cy="115" r="8" fill="#062B26"/>
		<text x="436" y="128" font-family="Fredoka, sans-serif" font-weight="600" font-size="18" fill="#062B26"><?php echo esc_html( $c( 'map_office' ) ); ?></text>
		<text x="300" y="166" font-family="Nunito Sans, sans-serif" font-weight="700" font-size="13" fill="#3F5B56" transform="rotate(-12 300 166)"><?php echo esc_html( $c( 'map_walk' ) ); ?></text>
	</svg>
</div>
