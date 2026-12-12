<?php
/**
 * Hero scene: two cartoon characters (an EasyKitas advisor and a client) chatting
 * about a KITAS. Pure inline SVG + CSS animation, no JS, no external assets.
 * Sits behind the KITAS card in the home hero.
 */
defined( 'ABSPATH' ) || exit;
?>
<svg class="ek-scene" viewBox="0 0 520 300" role="presentation" focusable="false" aria-hidden="true">
	<!-- backdrop -->
	<ellipse class="ek-sc-blob" cx="262" cy="262" rx="250" ry="46"/>
	<circle class="ek-sc-spark ek-sp1" cx="36" cy="120" r="4"/>
	<circle class="ek-sc-spark ek-sp2" cx="492" cy="150" r="5"/>
	<path class="ek-sc-spark ek-sp3" d="M466 70 l4 10 10 4 -10 4 -4 10 -4 -10 -10 -4 10 -4z"/>
	<path class="ek-sc-spark ek-sp4" d="M60 40 l3 8 8 3 -8 3 -3 8 -3 -8 -8 -3 8 -3z"/>

	<!-- ===== client (right) ===== -->
	<g class="ek-sc-client">
		<ellipse cx="340" cy="284" rx="52" ry="7" fill="rgba(15,27,45,.14)"/>
		<!-- backpack -->
		<rect x="366" y="124" width="28" height="76" rx="13" fill="#C93A1E"/>
		<rect x="372" y="138" width="16" height="22" rx="6" fill="#EE4B2B"/>
		<!-- legs + shoes -->
		<rect x="323" y="205" width="16" height="70" rx="7" fill="#3b4a63"/>
		<rect x="343" y="205" width="16" height="70" rx="7" fill="#3b4a63"/>
		<ellipse cx="330" cy="277" rx="14" ry="6.5" fill="#fff" stroke="#0F1B2D" stroke-width="1.6"/>
		<ellipse cx="352" cy="277" rx="14" ry="6.5" fill="#fff" stroke="#0F1B2D" stroke-width="1.6"/>
		<!-- torso -->
		<path d="M304 140 q0-26 26-26 h20 q26 0 26 26 v74 q0 8 -8 8 h-56 q-8 0 -8 -8z" fill="#7fb0ea"/>
		<path d="M331 114 L340 130 L349 114z" fill="#fff"/>
		<!-- resting arm -->
		<path d="M374 132 q9 20 6 44" fill="none" stroke="#7fb0ea" stroke-width="15" stroke-linecap="round"/>
		<circle cx="380" cy="178" r="6.5" fill="#dba673"/>
		<!-- arm holding passport -->
		<g class="ek-sc-pass">
			<path d="M306 134 q-26 6 -40 26" fill="none" stroke="#7fb0ea" stroke-width="15" stroke-linecap="round"/>
			<circle cx="264" cy="162" r="6.5" fill="#dba673"/>
			<g transform="rotate(-10 255 160)">
				<rect x="243" y="142" width="23" height="31" rx="3" fill="#0F2A55"/>
				<circle cx="254.500" cy="156" r="5.500" fill="none" stroke="#d4a63a" stroke-width="1.600"/>
				<rect x="248" y="165" width="13" height="2" rx="1" fill="#d4a63a"/>
			</g>
		</g>
		<!-- neck + head -->
		<rect x="334" y="104" width="12" height="14" fill="#d49a68"/>
		<g class="ek-sc-nod">
			<circle cx="340" cy="88" r="25" fill="#dba673"/>
			<path d="M315 86 q0-34 25-34 q25 0 25 34 q-6-16 -25-16 q-19 0 -25 16z" fill="#1b1412"/>
			<circle cx="331" cy="91" r="2.500" fill="#1b1412"/><circle cx="349" cy="91" r="2.500" fill="#1b1412"/>
			<path d="M333 100 q7 7 14 0" fill="none" stroke="#8a4a22" stroke-width="2" stroke-linecap="round"/>
			<circle cx="326" cy="98" r="4" fill="#ee8f72" opacity=".5"/><circle cx="354" cy="98" r="4" fill="#ee8f72" opacity=".5"/>
		</g>
	</g>

	<!-- ===== advisor (left) ===== -->
	<g class="ek-sc-advisor">
		<ellipse cx="150" cy="284" rx="52" ry="7" fill="rgba(15,27,45,.14)"/>
		<rect x="133" y="205" width="16" height="70" rx="7" fill="#24365a"/>
		<rect x="153" y="205" width="16" height="70" rx="7" fill="#24365a"/>
		<ellipse cx="141" cy="277" rx="14" ry="6.500" fill="#0F1B2D"/>
		<ellipse cx="162" cy="277" rx="14" ry="6.500" fill="#0F1B2D"/>
		<path d="M114 140 q0-26 26-26 h20 q26 0 26 26 v74 q0 8 -8 8 h-56 q-8 0 -8 -8z" fill="#1a2a44"/>
		<path d="M140 114 L150 150 L160 114z" fill="#fff"/>
		<path d="M142 115 L150 160 M158 115 L150 160" fill="none" stroke="#EE4B2B" stroke-width="3" stroke-linecap="round"/>
		<rect x="143" y="158" width="14" height="18" rx="3" fill="#fff" stroke="#EE4B2B" stroke-width="1.600"/>
		<rect x="146" y="163" width="8" height="3" rx="1.500" fill="#EE4B2B"/>
		<!-- arm with tablet -->
		<path d="M118 132 q-14 22 -8 42" fill="none" stroke="#1a2a44" stroke-width="15" stroke-linecap="round"/>
		<g transform="rotate(-8 106 164)">
			<rect x="86" y="148" width="40" height="30" rx="5" fill="#fff" stroke="#0F1B2D" stroke-width="2"/>
			<path d="M97 163 l6 6 l12 -12" fill="none" stroke="#EE4B2B" stroke-width="3.500" stroke-linecap="round" stroke-linejoin="round"/>
		</g>
		<circle cx="112" cy="176" r="6.500" fill="#f6cfab"/>
		<!-- gesturing arm -->
		<g class="ek-sc-wave">
			<path d="M182 132 q22 4 34 24" fill="none" stroke="#1a2a44" stroke-width="15" stroke-linecap="round"/>
			<circle cx="218" cy="160" r="7" fill="#f6cfab"/>
		</g>
		<rect x="144" y="104" width="12" height="14" fill="#f0c19a"/>
		<g class="ek-sc-bob">
			<circle cx="150" cy="88" r="25" fill="#f6cfab"/>
			<path d="M124 86 q0-34 26-34 q26 0 26 34 q-8-18 -26-18 q-18 0 -26 18z" fill="#2b1d1a"/>
			<circle cx="150" cy="53" r="11" fill="#2b1d1a"/>
			<circle class="ek-sc-eye" cx="141" cy="91" r="2.500" fill="#2b1d1a"/><circle class="ek-sc-eye" cx="159" cy="91" r="2.500" fill="#2b1d1a"/>
			<path d="M142 100 q8 8 16 0" fill="none" stroke="#b4572f" stroke-width="2" stroke-linecap="round"/>
			<circle cx="135" cy="98" r="4" fill="#f4a58b" opacity=".55"/><circle cx="165" cy="98" r="4" fill="#f4a58b" opacity=".55"/>
		</g>
	</g>

	<!-- approved stamp between them -->
	<g class="ek-sc-stamp">
		<circle cx="250" cy="150" r="17" fill="#EE4B2B"/>
		<path d="M241 150 l7 7 l12 -14" fill="none" stroke="#fff" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
	</g>

	<!-- speech bubbles -->
	<g class="ek-sc-bub ek-bub-a">
		<rect x="8" y="14" width="152" height="34" rx="17" fill="#fff" stroke="#E8E2DA"/>
		<path d="M104 48 l8 14 l9 -14z" fill="#fff" stroke="#E8E2DA"/><path d="M105 47 h15" stroke="#fff" stroke-width="3"/>
		<text x="84" y="36" text-anchor="middle"><?php ek_e( 'Need a KITAS?', 'Butuh KITAS?' ); ?></text>
	</g>
	<g class="ek-sc-bub ek-bub-b">
		<rect x="368" y="58" width="146" height="34" rx="17" fill="#fff" stroke="#E8E2DA"/>
		<path d="M370 70 l-15 9 l15 6z" fill="#fff" stroke="#E8E2DA"/><path d="M370 71 v12" stroke="#fff" stroke-width="3"/>
		<text x="441" y="80" text-anchor="middle"><?php ek_e( 'Yes, please help!', 'Ya, tolong bantu!' ); ?></text>
	</g>
	<g class="ek-sc-bub ek-bub-c">
		<rect x="8" y="14" width="190" height="34" rx="17" fill="#fff" stroke="#E8E2DA"/>
		<path d="M104 48 l8 14 l9 -14z" fill="#fff" stroke="#E8E2DA"/><path d="M105 47 h15" stroke="#fff" stroke-width="3"/>
		<text x="103" y="36" text-anchor="middle"><?php ek_e( 'We handle it all', 'Kami yang urus semua' ); ?></text>
	</g>
</svg>
