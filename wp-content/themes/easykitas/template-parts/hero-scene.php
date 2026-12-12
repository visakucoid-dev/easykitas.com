<?php
/**
 * Hero scene: two 3D clay-style cartoon characters (an EasyKitas advisor and a client)
 * chatting about a KITAS. Pure inline SVG + CSS animation, no JS, no external assets.
 * Sits behind the KITAS card in the home hero.
 */
defined( 'ABSPATH' ) || exit;
?>
<svg class="ek-scene" viewBox="0 0 520 300" role="presentation" focusable="false" aria-hidden="true">
	<defs>
		<radialGradient id="ekSkinA" cx=".35" cy=".3" r=".85"><stop offset="0" stop-color="#ffe6cc"/><stop offset="1" stop-color="#efb58a"/></radialGradient>
		<radialGradient id="ekSkinB" cx=".35" cy=".3" r=".85"><stop offset="0" stop-color="#f6cc9c"/><stop offset="1" stop-color="#c78750"/></radialGradient>
		<linearGradient id="ekNavy" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#34508a"/><stop offset="1" stop-color="#14223a"/></linearGradient>
		<linearGradient id="ekBlue" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#a9d0f7"/><stop offset="1" stop-color="#5b8fd4"/></linearGradient>
		<linearGradient id="ekHairA" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#6b4430"/><stop offset="1" stop-color="#2b1a12"/></linearGradient>
		<linearGradient id="ekHairB" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#b9693f"/><stop offset="1" stop-color="#6a3519"/></linearGradient>
		<linearGradient id="ekPack" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#ff8059"/><stop offset="1" stop-color="#c93a1e"/></linearGradient>
		<linearGradient id="ekJeans" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#52678c"/><stop offset="1" stop-color="#2d3c58"/></linearGradient>
	</defs>

	<!-- backdrop -->
	<ellipse class="ek-sc-blob" cx="262" cy="262" rx="250" ry="46"/>
	<circle class="ek-sc-spark ek-sp1" cx="36" cy="140" r="4"/>
	<circle class="ek-sc-spark ek-sp2" cx="496" cy="170" r="5"/>
	<path class="ek-sc-spark ek-sp3" d="M470 100 l4 10 10 4 -10 4 -4 10 -4 -10 -10 -4 10 -4z"/>
	<path class="ek-sc-spark ek-sp4" d="M62 70 l3 8 8 3 -8 3 -3 8 -3 -8 -8 -3 8 -3z"/>

	<!-- ===== client (right) ===== -->
	<g class="ek-sc-client">
		<ellipse cx="340" cy="286" rx="54" ry="7" fill="rgba(15,27,45,.16)"/>
		<!-- backpack -->
		<rect x="366" y="158" width="30" height="72" rx="14" fill="url(#ekPack)"/>
		<rect x="373" y="172" width="16" height="22" rx="7" fill="#ffa07d" opacity=".7"/>
		<!-- legs + shoes -->
		<rect x="321" y="226" width="19" height="48" rx="9" fill="url(#ekJeans)"/>
		<rect x="342" y="226" width="19" height="48" rx="9" fill="url(#ekJeans)"/>
		<ellipse cx="329" cy="277" rx="16" ry="8" fill="#fff" stroke="#0F1B2D" stroke-width="1.600"/>
		<ellipse cx="353" cy="277" rx="16" ry="8" fill="#fff" stroke="#0F1B2D" stroke-width="1.600"/>
		<!-- torso -->
		<rect x="302" y="148" width="76" height="92" rx="34" fill="url(#ekBlue)"/>
		<path d="M326 150 q14 12 28 0" fill="none" stroke="#e8f2ff" stroke-width="5" stroke-linecap="round"/>
		<ellipse cx="322" cy="178" rx="9" ry="16" fill="#fff" opacity=".18"/>
		<!-- resting arm -->
		<path d="M376 176 q8 22 4 42" fill="none" stroke="#6c9fe0" stroke-width="19" stroke-linecap="round"/>
		<circle cx="381" cy="222" r="8.500" fill="url(#ekSkinB)"/>
		<!-- arm holding passport -->
		<g class="ek-sc-pass">
			<path d="M308 176 q-30 4 -44 26" fill="none" stroke="#6c9fe0" stroke-width="19" stroke-linecap="round"/>
			<circle cx="262" cy="205" r="8.500" fill="url(#ekSkinB)"/>
			<g transform="rotate(-10 252 200)">
				<rect x="238" y="180" width="25" height="34" rx="4" fill="#0F2A55"/>
				<circle cx="250.500" cy="196" r="6" fill="none" stroke="#e0b64a" stroke-width="1.800"/>
				<rect x="244" y="206" width="14" height="2.500" rx="1.200" fill="#e0b64a"/>
			</g>
		</g>
		<!-- head -->
		<g class="ek-sc-nod">
			<ellipse cx="305" cy="108" rx="7" ry="9" fill="url(#ekSkinB)"/><ellipse cx="375" cy="108" rx="7" ry="9" fill="url(#ekSkinB)"/>
			<circle cx="340" cy="104" r="36" fill="url(#ekSkinB)"/>
			<!-- hair -->
			<path d="M305 100 q-6-44 38-44 q40 0 34 44 q-6-20 -22-24 q-14 8 -30 6 q-14 2 -20 18z" fill="url(#ekHairB)"/>
			<path d="M318 70 q22-16 50 4" fill="none" stroke="#d98c5f" stroke-width="3" stroke-linecap="round" opacity=".6"/>
			<!-- beard -->
			<path d="M308 112 q2 38 32 38 q30 0 32 -38 q-8 14 -32 14 q-24 0 -32 -14z" fill="url(#ekHairB)"/>
			<!-- face -->
			<ellipse cx="326" cy="104" rx="4" ry="5.500" fill="#2a1a12"/><circle cx="327.500" cy="102" r="1.600" fill="#fff"/>
			<ellipse cx="354" cy="104" rx="4" ry="5.500" fill="#2a1a12"/><circle cx="355.500" cy="102" r="1.600" fill="#fff"/>
			<path d="M318 93 q8-5 15 0 M347 93 q8-5 15 0" fill="none" stroke="#5a3318" stroke-width="3" stroke-linecap="round"/>
			<ellipse cx="340" cy="114" rx="6" ry="4.500" fill="#b97a47"/>
			<path d="M329 125 q11 13 22 0z" fill="#7d2a25"/><path d="M331 125 h18 q-2 4 -9 4 q-7 0 -9 -4z" fill="#fff"/>
			<circle cx="316" cy="116" r="6" fill="#ee8f72" opacity=".4"/><circle cx="364" cy="116" r="6" fill="#ee8f72" opacity=".4"/>
			<ellipse cx="324" cy="84" rx="14" ry="7" fill="#fff" opacity=".2" transform="rotate(-25 324 84)"/>
		</g>
	</g>

	<!-- ===== advisor (left) ===== -->
	<g class="ek-sc-advisor">
		<ellipse cx="150" cy="286" rx="54" ry="7" fill="rgba(15,27,45,.16)"/>
		<rect x="129" y="226" width="19" height="48" rx="9" fill="#24365a"/>
		<rect x="152" y="226" width="19" height="48" rx="9" fill="#24365a"/>
		<ellipse cx="138" cy="277" rx="16" ry="8" fill="#0F1B2D"/><ellipse cx="162" cy="277" rx="16" ry="8" fill="#0F1B2D"/>
		<!-- torso -->
		<rect x="112" y="148" width="76" height="92" rx="34" fill="url(#ekNavy)"/>
		<path d="M136 150 L150 186 L164 150z" fill="#fff"/>
		<path d="M138 152 L150 200 M162 152 L150 200" fill="none" stroke="#EE4B2B" stroke-width="3.500" stroke-linecap="round"/>
		<rect x="142" y="196" width="16" height="20" rx="4" fill="#fff" stroke="#EE4B2B" stroke-width="1.800"/>
		<rect x="146" y="201" width="8" height="3.500" rx="1.700" fill="#EE4B2B"/>
		<ellipse cx="128" cy="180" rx="9" ry="16" fill="#fff" opacity=".14"/>
		<!-- arm with tablet -->
		<path d="M118 176 q-16 14 -12 36" fill="none" stroke="#2b4170" stroke-width="19" stroke-linecap="round"/>
		<g transform="rotate(-8 104 204)">
			<rect x="82" y="186" width="44" height="33" rx="6" fill="#fff" stroke="#0F1B2D" stroke-width="2.200"/>
			<path d="M94 204 l7 7 l14 -15" fill="none" stroke="#EE4B2B" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
		</g>
		<circle cx="112" cy="216" r="8.500" fill="url(#ekSkinA)"/>
		<!-- gesturing arm -->
		<g class="ek-sc-wave">
			<path d="M182 174 q26 0 38 24" fill="none" stroke="#2b4170" stroke-width="19" stroke-linecap="round"/>
			<circle cx="222" cy="202" r="9" fill="url(#ekSkinA)"/>
		</g>
		<!-- head -->
		<g class="ek-sc-bob">
			<ellipse cx="114" cy="108" rx="7" ry="9" fill="url(#ekSkinA)"/><ellipse cx="186" cy="108" rx="7" ry="9" fill="url(#ekSkinA)"/>
			<circle cx="150" cy="104" r="36" fill="url(#ekSkinA)"/>
			<!-- hair + bun -->
			<circle cx="150" cy="64" r="14" fill="url(#ekHairA)"/>
			<path d="M113 108 q-8-52 37-52 q45 0 37 52 q-4-22 -20-30 q-22 10 -48 4 q-4 10 -6 26z" fill="url(#ekHairA)"/>
			<path d="M122 76 q26-14 56 -2" fill="none" stroke="#a97555" stroke-width="3" stroke-linecap="round" opacity=".55"/>
			<!-- face -->
			<ellipse class="ek-sc-eye" cx="136" cy="107" rx="4" ry="5.500" fill="#2a1a12"/><circle cx="137.500" cy="105" r="1.600" fill="#fff"/>
			<ellipse class="ek-sc-eye" cx="164" cy="107" rx="4" ry="5.500" fill="#2a1a12"/><circle cx="165.500" cy="105" r="1.600" fill="#fff"/>
			<path d="M128 96 q8-5 15 0 M157 96 q8-5 15 0" fill="none" stroke="#4a2c1b" stroke-width="2.800" stroke-linecap="round"/>
			<ellipse cx="150" cy="116" rx="5" ry="3.800" fill="#e39f78"/>
			<path d="M139 124 q11 14 22 0z" fill="#7d2a25"/><path d="M141 124 h18 q-2 4 -9 4 q-7 0 -9 -4z" fill="#fff"/>
			<circle cx="126" cy="118" r="6.500" fill="#f49a82" opacity=".5"/><circle cx="174" cy="118" r="6.500" fill="#f49a82" opacity=".5"/>
			<ellipse cx="134" cy="84" rx="14" ry="7" fill="#fff" opacity=".28" transform="rotate(-25 134 84)"/>
		</g>
	</g>

	<!-- approved stamp between them -->
	<g class="ek-sc-stamp">
		<circle cx="252" cy="152" r="18" fill="#EE4B2B"/>
		<ellipse cx="246" cy="145" rx="7" ry="4" fill="#fff" opacity=".3"/>
		<path d="M243 152 l7 7 l12 -14" fill="none" stroke="#fff" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
	</g>

	<!-- speech bubbles -->
	<g class="ek-sc-bub ek-bub-a">
		<rect x="8" y="12" width="152" height="34" rx="17" fill="#fff" stroke="#E8E2DA"/>
		<path d="M102 46 l8 14 l9 -14z" fill="#fff" stroke="#E8E2DA"/><path d="M103 45 h15" stroke="#fff" stroke-width="3"/>
		<text x="84" y="34" text-anchor="middle"><?php ek_e( 'Need a KITAS?', 'Butuh KITAS?' ); ?></text>
	</g>
	<g class="ek-sc-bub ek-bub-b">
		<rect x="386" y="64" width="130" height="34" rx="17" fill="#fff" stroke="#E8E2DA"/>
		<path d="M388 76 l-15 9 l15 6z" fill="#fff" stroke="#E8E2DA"/><path d="M388 77 v12" stroke="#fff" stroke-width="3"/>
		<text x="451" y="86" text-anchor="middle"><?php ek_e( 'Yes, please help!', 'Ya, tolong bantu!' ); ?></text>
	</g>
	<g class="ek-sc-bub ek-bub-c">
		<rect x="8" y="12" width="190" height="34" rx="17" fill="#fff" stroke="#E8E2DA"/>
		<path d="M102 46 l8 14 l9 -14z" fill="#fff" stroke="#E8E2DA"/><path d="M103 45 h15" stroke="#fff" stroke-width="3"/>
		<text x="103" y="34" text-anchor="middle"><?php ek_e( 'We handle it all', 'Kami yang urus semua' ); ?></text>
	</g>
</svg>
