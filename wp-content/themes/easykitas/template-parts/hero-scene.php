<?php
/**
 * Hero scene: two 3D clay-style cartoon characters (an EasyKitas advisor and a client)
 * chatting about a KITAS. Pure inline SVG + CSS animation, no JS, no external assets.
 * Sits behind the KITAS card in the home hero.
 */
defined( 'ABSPATH' ) || exit;
?>
<?php /* lapisan langit (pesawat + jejak asap) berada di belakang kartu KITAS */ ?>
<svg class="ek-scene ek-sky" viewBox="0 0 520 300" role="presentation" focusable="false" aria-hidden="true">
	<defs>
		<g id="ekPlane">
			<path d="M54 46 L4 80 L4 88 L54 72Z" fill="#e4eaf3" stroke="#8d9bb0" stroke-width="1.200" stroke-linejoin="round"/>
			<path d="M66 46 L116 80 L116 88 L66 72Z" fill="#e4eaf3" stroke="#8d9bb0" stroke-width="1.200" stroke-linejoin="round"/>
			<path d="M55 100 L34 114 L34 119 L55 113Z" fill="#e4eaf3" stroke="#8d9bb0" stroke-width="1.200" stroke-linejoin="round"/>
			<path d="M65 100 L86 114 L86 119 L65 113Z" fill="#e4eaf3" stroke="#8d9bb0" stroke-width="1.200" stroke-linejoin="round"/>
			<rect x="25" y="62" width="9" height="19" rx="4.500" fill="#c3cddb" stroke="#8d9bb0" stroke-width="1"/>
			<rect x="86" y="62" width="9" height="19" rx="4.500" fill="#c3cddb" stroke="#8d9bb0" stroke-width="1"/>
			<path d="M60 3 C65 3 67 12 67 24 L67 88 C67 98 64 108 60 120 C56 108 53 98 53 88 L53 24 C53 12 55 3 60 3Z" fill="#fff" stroke="#8d9bb0" stroke-width="1.300"/>
			<path d="M60 3 C65 3 67 12 67 24 L60 24Z" fill="#f1f4f9"/>
			<path d="M56.500 15 Q60 10 63.500 15 L63 19 L57 19Z" fill="#4f6f94"/>
			<path d="M60 26 V92" stroke="#b9c5d6" stroke-width="2" stroke-dasharray="2 3" stroke-linecap="round"/>
			<path d="M60 90 V118" stroke="#EE4B2B" stroke-width="3.200" stroke-linecap="round"/>
		</g>
	</defs>
	<!-- pesawat di langit -->
	<g transform="translate(118 -2) rotate(72)">
		<g class="ek-sc-plane ek-pl1">
			<path class="ek-sc-trail" d="M60 124 L60 330" transform="scale(0.5)" stroke="#cfd8e6" stroke-width="5.0" stroke-dasharray="10 12" stroke-linecap="round" fill="none"/>
			<g transform="scale(0.5) translate(-60 -60)"><use href="#ekPlane"/></g>
		</g>
	</g>
	<g transform="translate(262 22) rotate(-112)">
		<g class="ek-sc-plane ek-pl2">
			<path class="ek-sc-trail" d="M60 124 L60 330" transform="scale(0.38)" stroke="#cfd8e6" stroke-width="3.97" stroke-dasharray="10 12" stroke-linecap="round" fill="none"/>
			<g transform="scale(0.38) translate(-60 -60)"><use href="#ekPlane"/></g>
		</g>
	</g>
	<g transform="translate(420 -30) rotate(40)">
		<g class="ek-sc-plane ek-pl3">
			<path class="ek-sc-trail" d="M60 124 L60 330" transform="scale(0.56)" stroke="#cfd8e6" stroke-width="5.88" stroke-dasharray="10 12" stroke-linecap="round" fill="none"/>
			<g transform="scale(0.56) translate(-60 -60)"><use href="#ekPlane"/></g>
		</g>
	</g>

</svg>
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

	<!-- ===== client (right) ===== -->
	<g transform="translate(66 0)"><g class="ek-sc-client">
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
			<g transform="rotate(-10 252 200) translate(250 197) scale(1.3) translate(-250 -197)">
				<rect x="238" y="180" width="25" height="34" rx="4" fill="#E02B2B" stroke="#fff" stroke-width="1.800"/>
				<circle cx="250.500" cy="196" r="6" fill="none" stroke="#e0b64a" stroke-width="1.800"/>
				<rect x="244" y="206" width="14" height="2.500" rx="1.200" fill="#e0b64a"/>
			</g>
		</g>
		<rect x="330" y="134" width="20" height="18" rx="7" fill="url(#ekSkinB)"/>
		<!-- head -->
		<g class="ek-sc-nod">
			<g transform="translate(0 8)">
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
	</g>

	</g>

	<!-- ===== advisor (left) ===== -->
	<g transform="translate(-56 0)"><g class="ek-sc-advisor">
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
		<rect x="140" y="134" width="20" height="18" rx="7" fill="url(#ekSkinA)"/>
		<!-- head -->
		<g class="ek-sc-bob">
			<g transform="translate(0 8)">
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
	</g>

	</g>

	<!-- speech bubbles -->
	<g class="ek-sc-bub ek-bub-a">
		<rect x="8" y="5" width="152" height="34" rx="17" fill="#fff" stroke="#E8E2DA"/>
		<path d="M102 39 l8 14 l9 -14z" fill="#fff" stroke="#E8E2DA"/><path d="M103 38 h15" stroke="#fff" stroke-width="3"/>
		<text x="84" y="27" text-anchor="middle"><?php ek_e( 'Need a KITAS?', 'Butuh KITAS?' ); ?></text>
	</g>
	<g class="ek-sc-bub ek-bub-b">
		<rect x="322" y="5" width="136" height="34" rx="17" fill="#fff" stroke="#E8E2DA"/>
		<path d="M384 39 l8 14 l9 -14z" fill="#fff" stroke="#E8E2DA"/><path d="M385 38 h15" stroke="#fff" stroke-width="3"/>
		<text x="390" y="27" text-anchor="middle"><?php ek_e( 'Yes, please help!', 'Ya, tolong bantu!' ); ?></text>
	</g>
	<g class="ek-sc-bub ek-bub-c">
		<rect x="8" y="5" width="190" height="34" rx="17" fill="#fff" stroke="#E8E2DA"/>
		<path d="M102 39 l8 14 l9 -14z" fill="#fff" stroke="#E8E2DA"/><path d="M103 38 h15" stroke="#fff" stroke-width="3"/>
		<text x="103" y="27" text-anchor="middle"><?php ek_e( 'We handle it all', 'Kami yang urus semua' ); ?></text>
	</g>
</svg>
