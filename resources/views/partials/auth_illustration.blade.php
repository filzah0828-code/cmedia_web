<style>
    @keyframes technicianWork {

        0%,
        100% {
            transform: rotate(0deg);
        }

        50% {
            transform: rotate(-10deg);
        }
    }

    @keyframes fiberSpark {

        0%,
        100% {
            opacity: 0.15;
            transform: scale(0.8);
        }

        50% {
            opacity: 1;
            transform: scale(1.35);
        }
    }

    @keyframes odpPulse {
        0% {
            opacity: 0.9;
            r: 4;
        }

        100% {
            opacity: 0;
            r: 16;
        }
    }

    @keyframes floatSignal {

        0%,
        100% {
            transform: translateY(0px);
        }

        50% {
            transform: translateY(-6px);
        }
    }

    .anim-hand {
        transform-origin: 132px 156px;
        animation: technicianWork 2.2s ease-in-out infinite;
    }

    .anim-spark {
        transform-origin: 106px 146px;
        animation: fiberSpark 1.4s ease-in-out infinite;
    }

    .anim-odp-wave {
        animation: odpPulse 2.4s ease-out infinite;
    }

    .anim-float {
        animation: floatSignal 3s ease-in-out infinite;
    }

    .illust-left {
        position: absolute;
        left: 10px;
        bottom: 18px;
        width: 260px;
        z-index: 1;
        pointer-events: none;
    }

    .illust-right {
        position: absolute;
        right: 10px;
        bottom: 18px;
        width: 280px;
        z-index: 1;
        pointer-events: none;
    }

    @media (max-width: 991.98px) {
        .illust-left {
            width: 130px;
            left: -15px;
            bottom: 5px;
            opacity: 0.45;
        }

        .illust-right {
            width: 145px;
            right: -15px;
            bottom: 5px;
            opacity: 0.45;
        }
    }
</style>
<!-- SISI KIRI: Tiang Jaringan Fiber Optik & Sinyal ODP -->
<svg class="illust-left d-none d-lg-block" viewBox="0 0 280 380" fill="none" xmlns="http://www.w3.org/2000/svg">
    <line x1="15" y1="360" x2="265" y2="360" stroke="#cbd5e1" stroke-width="2.5"
        stroke-linecap="round" />

    <!-- Semak Hiasan -->
    <path d="M35 360 C35 342, 52 338, 56 360 Z" fill="#93c5fd" opacity="0.5" />
    <path d="M48 360 C52 335, 72 335, 76 360 Z" fill="#1532a6" opacity="0.2" />

    <!-- Tiang Utilitas Utama -->
    <rect x="86" y="45" width="14" height="315" rx="3" fill="#64748b" />
    <rect x="95" y="45" width="5" height="315" rx="2" fill="#475569" />

    <!-- Palang Atas Tiang -->
    <rect x="45" y="72" width="96" height="7" rx="3" fill="#334155" />
    <rect x="52" y="65" width="6" height="8" rx="2" fill="#0ea5e9" />
    <rect x="128" y="65" width="6" height="8" rx="2" fill="#0ea5e9" />

    <!-- Kabel Fiber -->
    <path d="M55 72 Q15 110 0 125" stroke="#1e293b" stroke-width="2.5" fill="none" />
    <path d="M131 72 Q205 125 275 115" stroke="#1e293b" stroke-width="2.5" fill="none" />
    <path d="M100 165 Q195 215 275 195" stroke="#1532a6" stroke-width="2" stroke-dasharray="5 4" fill="none" />

    <!-- Kotak ODP Antique Network -->
    <rect x="73" y="135" width="40" height="54" rx="6" fill="#ffffff" stroke="#1532a6"
        stroke-width="2.5" />
    <rect x="78" y="142" width="30" height="10" rx="2" fill="#1532a6" />
    <circle cx="93" cy="166" r="4" fill="#10b981" />
    <circle cx="93" cy="166" r="4" stroke="#10b981" stroke-width="2" class="anim-odp-wave" />

    <!-- Ikon Wi-Fi Melayang -->
    <g class="anim-float">
        <circle cx="155" cy="48" r="18" fill="#ffffff" stroke="#e2e8f0" stroke-width="1.5" />
        <path d="M146 47 C151 42, 159 42, 164 47" stroke="#f01869" stroke-width="2.2" stroke-linecap="round"
            fill="none" />
        <path d="M149 51 C152.5 48, 157.5 48, 161 51" stroke="#1532a6" stroke-width="2.2" stroke-linecap="round"
            fill="none" />
        <circle cx="155" cy="55" r="2" fill="#1532a6" />
    </g>
</svg>

<!-- SISI KANAN: Tiang ODP & Teknisi Kecil Memanjat Tangga -->
<svg class="illust-right d-none d-lg-block" viewBox="0 0 300 380" fill="none" xmlns="http://www.w3.org/2000/svg">
    <!-- Garis Tanah -->
    <line x1="15" y1="360" x2="285" y2="360" stroke="#cbd5e1" stroke-width="2.5"
        stroke-linecap="round" />

    <!-- Tiang Utilitas -->
    <rect x="82" y="55" width="14" height="305" rx="3" fill="#64748b" />
    <rect x="45" y="82" width="88" height="6" rx="3" fill="#334155" />
    <path d="M48 82 Q20 110 0 118" stroke="#1e293b" stroke-width="2.5" fill="none" />

    <!-- Kotak ODP Terbuka -->
    <rect x="74" y="128" width="34" height="46" rx="5" fill="#1e293b" />
    <rect x="52" y="128" width="22" height="46" rx="3" fill="#ffffff" stroke="#1532a6"
        stroke-width="2" />
    <path d="M84 138 C92 144, 98 140, 108 144" stroke="#f01869" stroke-width="2" fill="none" />
    <path d="M84 148 C92 154, 98 146, 108 147" stroke="#0ea5e9" stroke-width="2" fill="none" />

    <!-- Tangga Teknisi Bersandar ke Tiang -->
    <line x1="146" y1="360" x2="104" y2="115" stroke="#94a3b8" stroke-width="3.5"
        stroke-linecap="round" />
    <line x1="166" y1="360" x2="124" y2="115" stroke="#94a3b8" stroke-width="3.5"
        stroke-linecap="round" />
    <!-- Anak Tangga -->
    <line x1="141" y1="330" x2="161" y2="330" stroke="#94a3b8" stroke-width="2.5" />
    <line x1="135" y1="295" x2="155" y2="295" stroke="#94a3b8" stroke-width="2.5" />
    <line x1="129" y1="260" x2="149" y2="260" stroke="#94a3b8" stroke-width="2.5" />
    <line x1="123" y1="225" x2="143" y2="225" stroke="#94a3b8" stroke-width="2.5" />
    <line x1="117" y1="190" x2="137" y2="190" stroke="#94a3b8" stroke-width="2.5" />
    <line x1="111" y1="155" x2="131" y2="155" stroke="#94a3b8" stroke-width="2.5" />

    <!-- Tas Perkakas di Tanah -->
    <rect x="205" y="336" width="34" height="24" rx="4" fill="#1532a6" />
    <path d="M214 336 V331 H230 V336" stroke="#1e293b" stroke-width="2" fill="none" />
    <rect x="217" y="344" width="10" height="5" rx="1" fill="#fbbf24" />

    <!-- KARAKTER TEKNISI KECIL BERDIRI DI ATAS TANGGA -->
    <!-- Kaki & Sepatu Menapak Anak Tangga (y = 260 & y = 225) -->
    <path d="M132 204 L125 256 H134 L140 218 L145 256 H154 L149 204 Z" fill="#1e293b" />
    <rect x="120" y="255" width="14" height="5" rx="2" fill="#0f172a" />
    <rect x="141" y="255" width="14" height="5" rx="2" fill="#0f172a" />

    <!-- Badan Seragam Biru -->
    <path d="M128 152 C128 148, 154 148, 154 152 L156 205 H127 Z" fill="#1532a6" />
    <!-- Garis Reflektor Rompi -->
    <rect x="128" y="176" width="27" height="4" fill="#38bdf8" opacity="0.9" />
    <rect x="127" y="186" width="28" height="4" fill="#38bdf8" opacity="0.9" />

    <!-- Kepala & Helm Safety -->
    <circle cx="140" cy="136" r="10" fill="#fed7aa" />
    <path d="M129 134 C129 123, 151 123, 151 134 Z" fill="#facc15" />
    <rect x="125" y="133" width="29" height="3" rx="1.5" fill="#eab308" />

    <!-- Tangan Menyambung Kabel di Box ODP (Animasi) -->
    <g class="anim-hand">
        <path d="M132 156 L111 148 L113 142 L134 150 Z" fill="#1532a6" />
        <circle cx="110" cy="145" r="3.5" fill="#fed7aa" />
        <rect x="103" y="142" width="9" height="5" rx="1.5" fill="#f01869" />
    </g>

    <!-- Percikan Cahaya Laser Fiber Optik -->
    <g class="anim-spark">
        <circle cx="106" cy="146" r="4" fill="#38bdf8" />
        <circle cx="106" cy="146" r="2" fill="#ffffff" />
    </g>
</svg>
