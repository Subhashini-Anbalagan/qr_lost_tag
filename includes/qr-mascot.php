<?php $mascotAnimation = $mascotAnimation ?? 'scan'; /* scan=Animation 2, pop=Animation 5, float=Animation 1 */
/* QR Lost Tag mascot: a cute QR-code character holding a lost-item tag.
   Same soft SaaS layout as the sample, but themed for this project. */ ?>
<svg class="mascot-art mascot-anim-<?= e($mascotAnimation) ?>" viewBox="0 0 280 230" role="img" aria-label="Cute QR code character holding a tag" xmlns="http://www.w3.org/2000/svg">
  <!-- scan corners -->
  <path class="scan-corners" d="M28 52V34q0-10 10-10h18M224 24h18q10 0 10 10v18M252 178v18q0 10-10 10h-18M56 206H38q-10 0-10-10v-18" fill="none" stroke="#9db9f2" stroke-width="7" stroke-linecap="round"/>
  <path class="mascot-sparkle sp-1" d="M42 30l4 10 10 4-10 4-4 10-4-10-10-4 10-4z" fill="#f5b301"/>
  <path class="mascot-sparkle sp-2" d="M238 22l3.5 9 9 3.5-9 3.5-3.5 9-3.5-9-9-3.5 9-3.5z" fill="#ef476f"/>
  <path class="mascot-sparkle sp-3" d="M34 176l3 8 8 3-8 3-3 8-3-8-8-3 8-3z" fill="#3563d8"/>
  <!-- arms -->
  <path d="M66 138q-34 8-38 30q-3 18 18 20q18 2 30-16" fill="#fff" stroke="#25324b" stroke-width="5" stroke-linecap="round"/>
  <path d="M214 132q34-12 44 8q8 17-12 26q-18 8-38-8" fill="#fff" stroke="#25324b" stroke-width="5" stroke-linecap="round"/>
  <!-- QR body -->
  <rect x="62" y="34" width="156" height="156" rx="34" fill="#fff" stroke="#25324b" stroke-width="5"/>
  <!-- QR finder squares -->
  <g>
    <rect class="qr-pop pop-1" x="82" y="54" width="34" height="34" rx="9" fill="none" stroke="#3563d8" stroke-width="7"/>
    <rect x="93" y="65" width="12" height="12" rx="3" fill="#3563d8"/>
    <rect class="qr-pop pop-2" x="164" y="54" width="34" height="34" rx="9" fill="none" stroke="#ef476f" stroke-width="7"/>
    <rect x="175" y="65" width="12" height="12" rx="3" fill="#ef476f"/>
    <rect class="qr-pop pop-3" x="82" y="136" width="34" height="34" rx="9" fill="none" stroke="#f5b301" stroke-width="7"/>
    <rect x="93" y="147" width="12" height="12" rx="3" fill="#f5b301"/>
  </g>
  <!-- small QR blocks -->
  <rect class="qr-pop pop-4" x="132" y="58" width="13" height="13" rx="3" fill="#25324b"/>
  <rect class="qr-pop pop-5" x="132" y="82" width="13" height="13" rx="3" fill="#35b558"/>
  <rect class="qr-pop pop-6" x="168" y="104" width="13" height="13" rx="3" fill="#25324b"/>
  <rect class="qr-pop pop-7" x="188" y="126" width="13" height="13" rx="3" fill="#3563d8"/>
  <rect class="qr-pop pop-8" x="140" y="158" width="13" height="13" rx="3" fill="#ef476f"/>
  <rect class="qr-pop pop-9" x="164" y="158" width="13" height="13" rx="3" fill="#25324b"/>
  <!-- face -->
  <path class="mascot-eyes" d="M112 116q9 8 18 0M150 116q9 8 18 0" fill="none" stroke="#25324b" stroke-width="5" stroke-linecap="round"/>
  <ellipse class="mascot-cheek" cx="104" cy="130" rx="12" ry="6.5" fill="#ff8fa3"/>
  <ellipse class="mascot-cheek" cx="176" cy="130" rx="12" ry="6.5" fill="#ff8fa3"/>
  <path d="M132 130q8 8 16 0" fill="none" stroke="#25324b" stroke-width="4" stroke-linecap="round"/>
  <!-- lost-item tag in hand -->
  <g class="mascot-tag" transform="rotate(18 238 166)">
    <path d="M218 146q20-18 34-4" fill="none" stroke="#f5b301" stroke-width="4" stroke-linecap="round"/>
    <path d="M216 142h42q10 0 10 10v34q0 10-10 10h-42q-10 0-10-10v-34q0-10 10-10z" fill="#3563d8" stroke="#25324b" stroke-width="4"/>
    <circle cx="220" cy="156" r="6" fill="#fff"/>
    <rect x="222" y="168" width="30" height="7" rx="3.5" fill="#fff"/>
    <rect x="222" y="180" width="20" height="7" rx="3.5" fill="#bfd2ff"/>
  </g>
  <rect class="scan-line" x="76" y="48" width="128" height="5" rx="2.5" fill="#3563d8" opacity="0"/>
  <!-- feet -->
  <path d="M98 202q10-13 24 0M158 202q10-13 24 0" fill="none" stroke="#25324b" stroke-width="5" stroke-linecap="round"/>
</svg>
