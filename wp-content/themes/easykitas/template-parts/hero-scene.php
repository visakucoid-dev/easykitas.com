<?php
/**
 * Hero scene: two stylised 3D-cartoon characters (an EasyKitas advisor pointing at the
 * KITAS card, and a client holding a passport) with the small KITAS card floating between them.
 * Pure inline SVG + CSS animation, no JS, no external assets.
 */
defined( 'ABSPATH' ) || exit;
?>
<svg class="ek-scene" viewBox="0 0 520 500" role="presentation" focusable="false" aria-hidden="true">
	<defs>
		<radialGradient id="ekSkinA" cx=".35" cy=".3" r=".9"><stop offset="0" stop-color="#ffe3c9"/><stop offset="1" stop-color="#eeb184"/></radialGradient>
		<radialGradient id="ekSkinB" cx=".35" cy=".3" r=".9"><stop offset="0" stop-color="#e9b685"/><stop offset="1" stop-color="#b9763f"/></radialGradient>
		<linearGradient id="ekShirt" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#6fb0f0"/><stop offset="1" stop-color="#2f6cba"/></linearGradient>
		<linearGradient id="ekTie" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#ea4a3e"/><stop offset="1" stop-color="#a3261f"/></linearGradient>
		<linearGradient id="ekPants" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#cfa272"/><stop offset="1" stop-color="#9c6e44"/></linearGradient>
		<linearGradient id="ekHairA" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#c0653a"/><stop offset="1" stop-color="#7a3a1b"/></linearGradient>
		<linearGradient id="ekHairB" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#4a3025"/><stop offset="1" stop-color="#1c110c"/></linearGradient>
		<linearGradient id="ekTop" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#ff9168"/><stop offset="1" stop-color="#e2461f"/></linearGradient>
		<linearGradient id="ekJeans" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#8aa9d6"/><stop offset="1" stop-color="#4f6fa3"/></linearGradient>
	</defs>

	<ellipse class="ek-sc-blob" cx="260" cy="470" rx="256" ry="40"/>
	<circle class="ek-sc-spark ek-sp1" cx="22" cy="250" r="4"/>
	<circle class="ek-sc-spark ek-sp2" cx="500" cy="270" r="5"/>
	<path class="ek-sc-spark ek-sp3" d="M262 70 l4 10 10 4 -10 4 -4 10 -4 -10 -10 -4 10 -4z"/>
	<path class="ek-sc-spark ek-sp4" d="M470 120 l3 8 8 3 -8 3 -3 8 -3 -8 -8 -3 8 -3z"/>

	<g transform="translate(0 36)">
		<!-- ===== client (right) ===== -->
		<g class="ek-sc-client">
			<ellipse cx="400" cy="456" rx="70" ry="8" fill="rgba(15,27,45,.16)"/>
			<!-- long hair (behind) -->
			<path d="M366 84 q0-52 34-52 q34 0 34 52 v66 q-10 14 -24 4 v-56 h-20 v56 q-14 10 -24 -4z" fill="url(#ekHairB)"/>
			<!-- legs + shoes -->
			<rect x="362" y="296" width="34" height="150" rx="14" fill="url(#ekJeans)"/>
			<rect x="404" y="296" width="34" height="150" rx="14" fill="url(#ekJeans)"/>
			<ellipse cx="378" cy="450" rx="24" ry="9" fill="#fff" stroke="#0F1B2D" stroke-width="1.800"/>
			<ellipse cx="422" cy="450" rx="24" ry="9" fill="#fff" stroke="#0F1B2D" stroke-width="1.800"/>
			<!-- top -->
			<path d="M346 162 q54-36 108 0 l-8 140 h-92z" fill="url(#ekTop)"/>
			<path d="M372 150 q-4 60 4 122 M428 150 q4 60 -4 122" fill="none" stroke="#8f2a12" stroke-width="8" stroke-linecap="round"/>
			<ellipse cx="368" cy="206" rx="9" ry="22" fill="#fff" opacity=".16"/>
			<rect x="388" y="118" width="24" height="26" rx="8" fill="#b9763f"/>
			<path d="M386 148 q14 12 28 0" fill="none" stroke="#ffd2bd" stroke-width="5" stroke-linecap="round"/>
			<!-- hanging arm -->
			<path d="M450 168 Q464 212 454 250" fill="none" stroke="#f0532b" stroke-width="22" stroke-linecap="round"/>
			<circle cx="454" cy="254" r="11" fill="url(#ekSkinB)"/>
			<!-- arm holding passport toward the card -->
			<g class="ek-sc-pass">
				<path d="M352 172 Q324 190 300 182" fill="none" stroke="#f0532b" stroke-width="24" stroke-linecap="round"/>
				<circle cx="294" cy="182" r="12" fill="url(#ekSkinB)"/>
				<g transform="rotate(-12 282 168)">
					<rect x="266" y="146" width="30" height="40" rx="4" fill="#0F2A55"/>
					<circle cx="281" cy="162" r="7" fill="none" stroke="#e0b64a" stroke-width="2"/>
					<rect x="272" y="174" width="18" height="3" rx="1.500" fill="#e0b64a"/>
				</g>
			</g>
			<!-- head -->
			<g class="ek-sc-nod">
				<ellipse cx="400" cy="92" rx="29" ry="34" fill="url(#ekSkinB)"/>
				<path d="M370 90 q2-40 30-40 q28 0 30 40 q-14-24 -30-24 q-16 0 -30 24z" fill="url(#ekHairB)"/>
				<ellipse class="ek-sc-eye" cx="389" cy="96" rx="3.600" ry="4.800" fill="#241410"/><circle cx="390.500" cy="94" r="1.500" fill="#fff"/>
				<ellipse class="ek-sc-eye" cx="411" cy="96" rx="3.600" ry="4.800" fill="#241410"/><circle cx="412.500" cy="94" r="1.500" fill="#fff"/>
				<path d="M381 86 q8-5 16 0 M403 86 q8-5 16 0" fill="none" stroke="#2b1a14" stroke-width="2.800" stroke-linecap="round"/>
				<path d="M400 100 q-3 8 2 10" fill="none" stroke="#a8683a" stroke-width="2" stroke-linecap="round"/>
				<path d="M389 112 q11 13 22 0z" fill="#7d2a25"/><path d="M391 112 h18 q-2 4 -9 4 q-7 0 -9 -4z" fill="#fff"/>
				<circle cx="380" cy="108" r="6" fill="#ee8f72" opacity=".4"/><circle cx="420" cy="108" r="6" fill="#ee8f72" opacity=".4"/>
				<ellipse cx="388" cy="74" rx="12" ry="6" fill="#fff" opacity=".22" transform="rotate(-25 388 74)"/>
			</g>
		</g>

		<!-- ===== advisor (left) ===== -->
		<g class="ek-sc-advisor">
			<ellipse cx="120" cy="456" rx="70" ry="8" fill="rgba(15,27,45,.16)"/>
			<!-- legs + shoes -->
			<rect x="82" y="296" width="34" height="150" rx="12" fill="url(#ekPants)"/>
			<rect x="124" y="296" width="34" height="150" rx="12" fill="url(#ekPants)"/>
			<ellipse cx="96" cy="450" rx="24" ry="9" fill="#4a2f22"/><ellipse cx="144" cy="450" rx="24" ry="9" fill="#4a2f22"/>
			<!-- belt -->
			<rect x="78" y="288" width="84" height="13" rx="4" fill="#2b2420"/>
			<rect x="112" y="289" width="16" height="11" rx="2" fill="#d4ad54" stroke="#8a6d25" stroke-width="1"/>
			<!-- shirt -->
			<path d="M64 164 q56-38 112 0 l-6 128 h-100z" fill="url(#ekShirt)"/>
			<ellipse cx="86" cy="206" rx="9" ry="26" fill="#fff" opacity=".16"/>
			<rect x="108" y="118" width="24" height="28" rx="8" fill="#e9a97c"/>
			<path d="M102 126 L120 160 L94 152z M138 126 L120 160 L146 152z" fill="#4a8fdb" stroke="#2f6cba" stroke-width="1.200"/>
			<!-- tie -->
			<path d="M113 154 h14 l-2 11 h-10z" fill="url(#ekTie)"/>
			<path d="M112 165 h16 l6 92 l-14 13 l-14 -13z" fill="url(#ekTie)"/>
			<!-- hand on hip -->
			<path d="M70 170 Q42 204 56 248 Q64 272 88 292" fill="none" stroke="#3f7fd0" stroke-width="24" stroke-linecap="round"/>
			<circle cx="90" cy="294" r="11" fill="url(#ekSkinA)"/>
			<!-- pointing arm -->
			<g class="ek-sc-wave">
				<path d="M166 172 Q204 182 234 160" fill="none" stroke="#3f7fd0" stroke-width="26" stroke-linecap="round"/>
				<circle cx="244" cy="154" r="14" fill="url(#ekSkinA)"/>
				<path d="M246 150 L274 132" fill="none" stroke="#f3c19b" stroke-width="11" stroke-linecap="round"/>
				<circle cx="240" cy="162" r="6" fill="#eeb184"/>
			</g>
			<!-- head -->
			<g class="ek-sc-bob">
				<ellipse cx="89" cy="97" rx="5" ry="8" fill="url(#ekSkinA)"/><ellipse cx="151" cy="97" rx="5" ry="8" fill="url(#ekSkinA)"/>
				<ellipse cx="120" cy="92" rx="30" ry="35" fill="url(#ekSkinA)"/>
				<!-- spiky hair -->
				<path d="M89 90 C86 62 100 48 120 46 C142 46 154 62 151 90 C146 72 136 66 120 66 C104 66 94 72 89 90Z" fill="url(#ekHairA)"/>
				<path d="M100 52 L94 30 L113 46z M114 48 L118 24 L130 46z M128 48 L144 28 L144 54z M92 64 L80 50 L101 56z" fill="url(#ekHairA)"/>
				<!-- glasses -->
				<rect x="96" y="84" width="22" height="18" rx="6" fill="rgba(255,255,255,.2)" stroke="#1b1b1b" stroke-width="2.600"/>
				<rect x="122" y="84" width="22" height="18" rx="6" fill="rgba(255,255,255,.2)" stroke="#1b1b1b" stroke-width="2.600"/>
				<path d="M118 91 h4 M96 90 l-6 -2 M144 90 l6 -2" fill="none" stroke="#1b1b1b" stroke-width="2.400" stroke-linecap="round"/>
				<ellipse class="ek-sc-eye" cx="107" cy="94" rx="3.400" ry="4.600" fill="#241410"/><circle cx="108.300" cy="92.500" r="1.400" fill="#fff"/>
				<ellipse class="ek-sc-eye" cx="133" cy="94" rx="3.400" ry="4.600" fill="#241410"/><circle cx="134.300" cy="92.500" r="1.400" fill="#fff"/>
				<path d="M97 78 q10-5 20 -1 M123 77 q10-4 20 1" fill="none" stroke="#7a3a1b" stroke-width="3" stroke-linecap="round"/>
				<path d="M120 98 q-4 8 2 10" fill="none" stroke="#c88a60" stroke-width="2" stroke-linecap="round"/>
				<path d="M107 111 q13 14 26 0z" fill="#7d2a25"/><path d="M109 111 h22 q-3 5 -11 5 q-8 0 -11 -5z" fill="#fff"/>
				<circle cx="98" cy="108" r="6" fill="#f49a82" opacity=".4"/><circle cx="142" cy="108" r="6" fill="#f49a82" opacity=".4"/>
				<ellipse cx="108" cy="72" rx="12" ry="6" fill="#fff" opacity=".22" transform="rotate(-25 108 72)"/>
			</g>
		</g>
	</g>

	<!-- speech bubbles -->
	<g class="ek-sc-bub ek-bub-a">
		<rect x="40" y="8" width="152" height="34" rx="17" fill="#fff" stroke="#E8E2DA"/>
		<path d="M100 42 l8 16 l9 -16z" fill="#fff" stroke="#E8E2DA"/><path d="M101 41 h15" stroke="#fff" stroke-width="3"/>
		<text x="116" y="30" text-anchor="middle"><?php ek_e( 'Need a KITAS?', 'Butuh KITAS?' ); ?></text>
	</g>
	<g class="ek-sc-bub ek-bub-b">
		<rect x="330" y="8" width="150" height="34" rx="17" fill="#fff" stroke="#E8E2DA"/>
		<path d="M392 42 l8 16 l9 -16z" fill="#fff" stroke="#E8E2DA"/><path d="M393 41 h15" stroke="#fff" stroke-width="3"/>
		<text x="405" y="30" text-anchor="middle"><?php ek_e( 'Yes, please help!', 'Ya, tolong bantu!' ); ?></text>
	</g>
	<g class="ek-sc-bub ek-bub-c">
		<rect x="22" y="8" width="190" height="34" rx="17" fill="#fff" stroke="#E8E2DA"/>
		<path d="M100 42 l8 16 l9 -16z" fill="#fff" stroke="#E8E2DA"/><path d="M101 41 h15" stroke="#fff" stroke-width="3"/>
		<text x="117" y="30" text-anchor="middle"><?php ek_e( 'We handle it all', 'Kami yang urus semua' ); ?></text>
	</g>
</svg>
