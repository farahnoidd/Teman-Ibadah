<?php

function ambilDataKonten(): array
{
    $path = __DIR__ . '/../data/konten.json';
    if (!file_exists($path)) {
        return [];
    }
    $raw = file_get_contents($path);
    $data = json_decode($raw, true);
    return is_array($data) ? $data : [];
}

function e(string $text): string
{
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

/**
 * Mengembalikan ikon SVG kartun 2D flat-vector yang cerah dan konsisten
 * menggantikan emoji bawaan OS. Jika file PNG/SVG tersedia di assets/images/icons/,
 * fungsi ini juga mendukungnya.
 */
function renderIkon(string $nama, string $class = 'ikon-svg'): string
{
    $customFile = __DIR__ . '/../assets/images/icons/' . $nama . '.png';
    if (file_exists($customFile)) {
        return '<img src="assets/images/icons/' . e($nama) . '.png" alt="' . e($nama) . '" class="' . e($class) . '">';
    }

    $svgs = [
        'logo' => '<svg class="' . e($class) . '" viewBox="0 0 64 64" fill="none">
            <rect width="64" height="64" rx="18" fill="#10B981"/>
            <path d="M32 14C24.5 14 19 20 19 27V44H45V27C45 20 39.5 14 32 14Z" fill="#FFFDF7"/>
            <path d="M32 8L35 14H29L32 8Z" fill="#FBBF24"/>
            <rect x="27" y="31" width="10" height="13" rx="5" fill="#38BDF8"/>
            <circle cx="48" cy="17" r="5" fill="#FBBF24"/>
            <path d="M14 44H50V49C50 50.6569 48.6569 52 47 52H17C15.3431 52 14 50.6569 14 49V44Z" fill="#F97316"/>
        </svg>',

        'home' => '<svg class="' . e($class) . '" viewBox="0 0 48 48" fill="none">
            <circle cx="24" cy="24" r="22" fill="#E0F2FE"/>
            <path d="M10 23L24 11L38 23V37C38 38.6569 36.6569 40 35 40H13C11.3431 40 10 38.6569 10 37V23Z" fill="#38BDF8"/>
            <path d="M8 24L24 10L40 24" stroke="#F97316" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
            <rect x="19" y="27" width="10" height="13" rx="3" fill="#FBBF24"/>
        </svg>',

        'wudu' => '<svg class="' . e($class) . '" viewBox="0 0 48 48" fill="none">
            <circle cx="24" cy="24" r="22" fill="#E0F2FE"/>
            <path d="M24 10C24 10 13 22.5 13 29.5C13 35.5751 17.9249 40.5 24 40.5C30.0751 40.5 35 35.5751 35 29.5C35 22.5 24 10 24 10Z" fill="#38BDF8"/>
            <path d="M19 29C19 31.7614 21.2386 34 24 34" stroke="#FFFDF7" stroke-width="3" stroke-linecap="round"/>
            <circle cx="34" cy="14" r="3" fill="#FBBF24"/>
            <circle cx="14" cy="17" r="2" fill="#38BDF8"/>
        </svg>',

        'salat' => '<svg class="' . e($class) . '" viewBox="0 0 48 48" fill="none">
            <circle cx="24" cy="24" r="22" fill="#D1FAE5"/>
            <path d="M24 11C17.5 11 13 16 13 22V36H35V22C35 16 30.5 11 24 11Z" fill="#10B981"/>
            <path d="M24 6L26.5 11H21.5L24 6Z" fill="#FBBF24"/>
            <path d="M20 36V27C20 24.7909 21.7909 23 24 23C26.2091 23 28 24.7909 28 27V36H20Z" fill="#FFFDF7"/>
            <rect x="10" y="36" width="28" height="4" rx="2" fill="#059669"/>
        </svg>',

        'dzikir' => '<svg class="' . e($class) . '" viewBox="0 0 48 48" fill="none">
            <circle cx="24" cy="24" r="22" fill="#FEF3C7"/>
            <circle cx="24" cy="24" r="12" stroke="#F97316" stroke-width="3" stroke-dasharray="4 4"/>
            <circle cx="24" cy="12" r="3.5" fill="#10B981"/>
            <circle cx="34.5" cy="18" r="3.5" fill="#38BDF8"/>
            <circle cx="34.5" cy="30" r="3.5" fill="#FBBF24"/>
            <circle cx="24" cy="36" r="3.5" fill="#F97316"/>
            <circle cx="13.5" cy="30" r="3.5" fill="#10B981"/>
            <circle cx="13.5" cy="18" r="3.5" fill="#38BDF8"/>
        </svg>',

        'quran' => '<svg class="' . e($class) . '" viewBox="0 0 48 48" fill="none">
            <circle cx="24" cy="24" r="22" fill="#FFEDD5"/>
            <path d="M10 15C10 13.8954 10.8954 13 12 13H22C23.1046 13 24 13.8954 24 15V35C24 33.8954 23.1046 33 22 33H12C10.8954 33 10 33.8954 10 35V15Z" fill="#FBBF24"/>
            <path d="M38 15C38 13.8954 37.1046 13 36 13H26C24.8954 13 24 13.8954 24 15V35C24 33.8954 24.8954 33 26 33H36C37.1046 33 38 33.8954 38 35V15Z" fill="#F97316"/>
            <path d="M14 19H20M14 24H20M28 19H34M28 24H34" stroke="#FFFDF7" stroke-width="2.5" stroke-linecap="round"/>
        </svg>',

        'kuis' => '<svg class="' . e($class) . '" viewBox="0 0 48 48" fill="none">
            <circle cx="24" cy="24" r="22" fill="#FEF9C3"/>
            <path d="M16 12H32V22C32 26.4183 28.4183 30 24 30C19.5817 30 16 26.4183 16 22V12Z" fill="#FBBF24"/>
            <path d="M16 15H11C11 19.5 13.5 22 16 22M32 15H37C37 19.5 34.5 22 32 22" stroke="#F97316" stroke-width="3" stroke-linecap="round"/>
            <rect x="21" y="30" width="6" height="6" fill="#F59E0B"/>
            <rect x="16" y="35" width="16" height="4" rx="2" fill="#10B981"/>
        </svg>',

        'star' => '<svg class="' . e($class) . '" viewBox="0 0 36 36" fill="none">
            <path d="M18 3L22.3 12.2L32.4 13.5L25 20.5L26.9 30.5L18 25.6L9.1 30.5L11 20.5L3.6 13.5L13.7 12.2L18 3Z" fill="#FBBF24" stroke="#F59E0B" stroke-width="2" stroke-linejoin="round"/>
            <circle cx="15" cy="14" r="2" fill="#FEF3C7"/>
        </svg>',

        'maskot' => '<svg class="' . e($class) . '" viewBox="0 0 180 180" fill="none">
            <circle cx="90" cy="90" r="84" fill="#E0F2FE"/>
            <circle cx="90" cy="90" r="70" fill="#BAE6FD"/>
            <!-- Badan Baju Koko -->
            <path d="M44 162C44 134 64 118 90 118C116 118 136 134 136 162H44Z" fill="#10B981"/>
            <path d="M84 118H96V162H84V118Z" fill="#FFFDF7"/>
            <circle cx="90" cy="130" r="2.5" fill="#F97316"/>
            <circle cx="90" cy="142" r="2.5" fill="#F97316"/>
            <!-- Leher & Kepala -->
            <rect x="81" y="102" width="18" height="20" rx="8" fill="#FDBA74"/>
            <circle cx="90" cy="76" r="34" fill="#FED7AA"/>
            <!-- Peci Muslim -->
            <path d="M56 66C56 47 71 36 90 36C109 36 124 47 124 66H56Z" fill="#1E293B"/>
            <rect x="56" y="61" width="68" height="7" rx="3.5" fill="#FBBF24"/>
            <!-- Wajah Ceria -->
            <circle cx="77" cy="77" r="4.5" fill="#1E293B"/>
            <circle cx="103" cy="77" r="4.5" fill="#1E293B"/>
            <circle cx="78.5" cy="75.5" r="1.5" fill="#FFFFFF"/>
            <circle cx="104.5" cy="75.5" r="1.5" fill="#FFFFFF"/>
            <circle cx="69" cy="86" r="5" fill="#FDA4AF" opacity="0.6"/>
            <circle cx="111" cy="86" r="5" fill="#FDA4AF" opacity="0.6"/>
            <path d="M80 88C83 94 97 94 100 88" stroke="#1E293B" stroke-width="3.5" stroke-linecap="round"/>
            <!-- Bintang & Bulan Dekorasi -->
            <path d="M148 36L151 43L158 44L153 49L154 56L148 52L142 56L143 49L138 44L145 43L148 36Z" fill="#FBBF24"/>
            <circle cx="34" cy="48" r="8" fill="#F97316"/>
        </svg>',

        'check' => '<svg class="' . e($class) . '" viewBox="0 0 32 32" fill="none">
            <circle cx="16" cy="16" r="14" fill="#10B981"/>
            <path d="M10 16.5L14 20.5L22.5 11.5" stroke="#FFFFFF" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>',

        'sumber' => '<svg class="' . e($class) . '" viewBox="0 0 48 48" fill="none">
            <circle cx="24" cy="24" r="22" fill="#EDE9FE"/>
            <rect x="13" y="10" width="22" height="28" rx="4" fill="#8B5CF6"/>
            <path d="M18 18H30M18 24H30M18 30H25" stroke="#FFFDF7" stroke-width="2.5" stroke-linecap="round"/>
        </svg>'
    ];

    return $svgs[$nama] ?? $svgs['star'];
}

/**
 * Merender ilustrasi visual tata cara gerakan pada setiap langkah Wudu & Salat.
 * Jika file gambar tersedia di assets/images/steps/, otomatis memakai gambar tersebut;
 * jika tidak, merender ilustrasi SVG edukatif anak yang cerah dan spesifik per langkah.
 */
function renderIlustrasiLangkah(string $tipe, int $langkah, string $namaFile = ''): string
{
    if ($namaFile !== '') {
        $customStep = __DIR__ . '/../assets/images/steps/' . $namaFile;
        if (file_exists($customStep)) {
            return '<div class="step-illustration-box"><img src="assets/images/steps/' . e($namaFile) . '" alt="Ilustrasi Langkah ' . $langkah . '"></div>';
        }
    }

    $bgColor = ($tipe === 'wudu') ? '#E0F2FE' : '#D1FAE5';
    $accentColor = ($tipe === 'wudu') ? '#38BDF8' : '#10B981';

    $ilustrasiWudu = [
        1 => '<svg viewBox="0 0 240 150" fill="none">
                <rect width="240" height="150" rx="20" fill="#E0F2FE"/>
                <circle cx="120" cy="54" r="24" fill="#FED7AA"/>
                <path d="M96 48C96 34 107 26 120 26C133 26 144 34 144 48H96Z" fill="#1E293B"/>
                <circle cx="112" cy="54" r="3" fill="#1E293B"/><circle cx="128" cy="54" r="3" fill="#1E293B"/>
                <path d="M114 63C117 67 123 67 126 63" stroke="#1E293B" stroke-width="2.5" stroke-linecap="round"/>
                <path d="M86 125C86 102 101 88 120 88C139 88 154 102 154 125H86Z" fill="#38BDF8"/>
                <path d="M158 34C158 26 168 20 182 20C196 20 206 26 206 34C206 42 196 48 182 48H172L162 55V45C159 42 158 38 158 34Z" fill="#FFFDF7" stroke="#38BDF8" stroke-width="2.5"/>
                <text x="182" y="38" text-anchor="middle" fill="#0284C7" font-size="11" font-weight="bold">Bismillah</text>
              </svg>',
        2 => '<svg viewBox="0 0 240 150" fill="none">
                <rect width="240" height="150" rx="20" fill="#E0F2FE"/>
                <path d="M120 18C120 18 110 30 110 37C110 42.5 114.5 47 120 47C125.5 47 130 42.5 130 37C130 30 120 18 120 18Z" fill="#0284C7"/>
                <rect x="74" y="72" width="40" height="48" rx="18" transform="rotate(-12 74 72)" fill="#FED7AA"/>
                <rect x="126" y="64" width="40" height="48" rx="18" transform="rotate(12 126 64)" fill="#FDBA74"/>
                <circle cx="105" cy="64" r="4" fill="#38BDF8"/><circle cx="135" cy="64" r="4" fill="#38BDF8"/><circle cx="120" cy="58" r="5" fill="#7DD3FC"/>
                <text x="120" y="138" text-anchor="middle" fill="#0369A1" font-size="12" font-weight="bold">Basuh Telapak Tangan 3x</text>
              </svg>',
        3 => '<svg viewBox="0 0 240 150" fill="none">
                <rect width="240" height="150" rx="20" fill="#E0F2FE"/>
                <circle cx="120" cy="66" r="30" fill="#FED7AA"/>
                <path d="M90 58C90 42 103 32 120 32C137 32 150 42 150 58H90Z" fill="#1E293B"/>
                <circle cx="110" cy="62" r="3.5" fill="#1E293B"/><circle cx="130" cy="62" r="3.5" fill="#1E293B"/>
                <ellipse cx="120" cy="78" rx="10" ry="7" fill="#38BDF8"/>
                <path d="M134 86C146 86 154 78 154 68" stroke="#0284C7" stroke-width="4" stroke-linecap="round"/>
                <text x="120" y="132" text-anchor="middle" fill="#0369A1" font-size="12" font-weight="bold">Berkumur Bersih 3x</text>
              </svg>',
        4 => '<svg viewBox="0 0 240 150" fill="none">
                <rect width="240" height="150" rx="20" fill="#E0F2FE"/>
                <circle cx="120" cy="66" r="30" fill="#FED7AA"/>
                <path d="M90 58C90 42 103 32 120 32C137 32 150 42 150 58H90Z" fill="#1E293B"/>
                <circle cx="110" cy="62" r="3.5" fill="#1E293B"/><circle cx="130" cy="62" r="3.5" fill="#1E293B"/>
                <path d="M120 64V73L116 75" stroke="#EA580C" stroke-width="3" stroke-linecap="round"/>
                <circle cx="115" cy="83" r="4" fill="#38BDF8"/><circle cx="125" cy="83" r="4" fill="#38BDF8"/>
                <text x="120" y="132" text-anchor="middle" fill="#0369A1" font-size="12" font-weight="bold">Bersihkan Hidung 3x</text>
              </svg>',
        5 => '<svg viewBox="0 0 240 150" fill="none">
                <rect width="240" height="150" rx="20" fill="#E0F2FE"/>
                <circle cx="120" cy="68" r="32" fill="#FED7AA" stroke="#38BDF8" stroke-width="4" stroke-dasharray="6 4"/>
                <circle cx="110" cy="64" r="3.5" fill="#1E293B"/><circle cx="130" cy="64" r="3.5" fill="#1E293B"/>
                <path d="M112 77C116 82 124 82 128 77" stroke="#1E293B" stroke-width="3" stroke-linecap="round"/>
                <circle cx="84" cy="54" r="4" fill="#38BDF8"/><circle cx="156" cy="54" r="4" fill="#38BDF8"/>
                <text x="120" y="132" text-anchor="middle" fill="#0369A1" font-size="12" font-weight="bold">Basuh Seluruh Wajah 3x</text>
              </svg>',
        6 => '<svg viewBox="0 0 240 150" fill="none">
                <rect width="240" height="150" rx="20" fill="#E0F2FE"/>
                <path d="M62 88H146L174 56" stroke="#FED7AA" stroke-width="20" stroke-linecap="round" stroke-linejoin="round"/>
                <circle cx="146" cy="88" r="14" fill="#38BDF8" opacity="0.5"/>
                <circle cx="104" cy="70" r="4" fill="#0284C7"/><circle cx="126" cy="70" r="4" fill="#0284C7"/><circle cx="152" cy="62" r="4" fill="#0284C7"/>
                <text x="120" y="132" text-anchor="middle" fill="#0369A1" font-size="12" font-weight="bold">Basuh Tangan Hingga Siku</text>
              </svg>',
        7 => '<svg viewBox="0 0 240 150" fill="none">
                <rect width="240" height="150" rx="20" fill="#E0F2FE"/>
                <circle cx="120" cy="76" r="30" fill="#FED7AA"/>
                <path d="M90 68C90 50 104 38 120 38C136 38 150 50 150 68H90Z" fill="#334155"/>
                <path d="M94 34C108 24 132 24 146 34" stroke="#38BDF8" stroke-width="6" stroke-linecap="round"/>
                <text x="120" y="132" text-anchor="middle" fill="#0369A1" font-size="12" font-weight="bold">Usap Sebagian Kepala</text>
              </svg>',
        8 => '<svg viewBox="0 0 240 150" fill="none">
                <rect width="240" height="150" rx="20" fill="#E0F2FE"/>
                <circle cx="120" cy="70" r="28" fill="#FED7AA"/>
                <circle cx="88" cy="70" r="10" fill="#FDBA74" stroke="#38BDF8" stroke-width="3"/>
                <circle cx="152" cy="70" r="10" fill="#FDBA74" stroke="#38BDF8" stroke-width="3"/>
                <circle cx="111" cy="66" r="3" fill="#1E293B"/><circle cx="129" cy="66" r="3" fill="#1E293B"/>
                <path d="M114 78C117 81 123 81 126 78" stroke="#1E293B" stroke-width="2.5" stroke-linecap="round"/>
                <text x="120" y="132" text-anchor="middle" fill="#0369A1" font-size="12" font-weight="bold">Usap Kedua Telinga 3x</text>
              </svg>',
        9 => '<svg viewBox="0 0 240 150" fill="none">
                <rect width="240" height="150" rx="20" fill="#E0F2FE"/>
                <path d="M96 34V88H154C162 88 168 94 168 102H82V34H96Z" fill="#FED7AA"/>
                <circle cx="96" cy="82" r="6" fill="#38BDF8"/>
                <circle cx="126" cy="74" r="4" fill="#0284C7"/><circle cx="148" cy="78" r="4" fill="#0284C7"/>
                <text x="120" y="132" text-anchor="middle" fill="#0369A1" font-size="12" font-weight="bold">Basuh Kaki & Doa Selesai</text>
              </svg>'
    ];

    $ilustrasiSalat = [
        1 => '<svg viewBox="0 0 240 150" fill="none">
                <rect width="240" height="150" rx="20" fill="#D1FAE5"/>
                <circle cx="120" cy="34" r="14" fill="#FED7AA"/>
                <path d="M106 30C106 22 112 18 120 18C128 18 134 22 134 30H106Z" fill="#1E293B"/>
                <rect x="104" y="50" width="32" height="44" rx="10" fill="#10B981"/>
                <rect x="108" y="94" width="10" height="32" rx="4" fill="#1E293B"/>
                <rect x="122" y="94" width="10" height="32" rx="4" fill="#1E293B"/>
                <text x="120" y="142" text-anchor="middle" fill="#065F46" font-size="11" font-weight="bold">Berdiri Tegak Menghadap Kiblat</text>
              </svg>',
        2 => '<svg viewBox="0 0 240 150" fill="none">
                <rect width="240" height="150" rx="20" fill="#D1FAE5"/>
                <circle cx="120" cy="36" r="14" fill="#FED7AA"/>
                <path d="M106 32C106 24 112 20 120 20C128 20 134 24 134 32H106Z" fill="#1E293B"/>
                <rect x="104" y="52" width="32" height="44" rx="10" fill="#10B981"/>
                <path d="M104 58L88 42M136 58L152 42" stroke="#FED7AA" stroke-width="8" stroke-linecap="round"/>
                <rect x="110" y="96" width="20" height="28" rx="4" fill="#1E293B"/>
                <text x="120" y="142" text-anchor="middle" fill="#065F46" font-size="11" font-weight="bold">Takbiratul Ihram (Allahu Akbar)</text>
              </svg>',
        3 => '<svg viewBox="0 0 240 150" fill="none">
                <rect width="240" height="150" rx="20" fill="#D1FAE5"/>
                <circle cx="120" cy="36" r="14" fill="#FED7AA"/>
                <path d="M106 32C106 24 112 20 120 20C128 20 134 24 134 32H106Z" fill="#1E293B"/>
                <rect x="104" y="52" width="32" height="44" rx="10" fill="#10B981"/>
                <rect x="108" y="64" width="24" height="8" rx="4" fill="#FED7AA"/>
                <rect x="110" y="96" width="20" height="28" rx="4" fill="#1E293B"/>
                <text x="120" y="142" text-anchor="middle" fill="#065F46" font-size="11" font-weight="bold">Bersedekap & Baca Al-Fatihah</text>
              </svg>',
        4 => '<svg viewBox="0 0 240 150" fill="none">
                <rect width="240" height="150" rx="20" fill="#D1FAE5"/>
                <circle cx="154" cy="58" r="13" fill="#FED7AA"/>
                <rect x="94" y="50" width="48" height="20" rx="10" fill="#10B981"/>
                <rect x="96" y="68" width="12" height="52" rx="5" fill="#1E293B"/>
                <path d="M134 68L112 94" stroke="#FED7AA" stroke-width="8" stroke-linecap="round"/>
                <text x="120" y="140" text-anchor="middle" fill="#065F46" font-size="11" font-weight="bold">Rukuk Punggung Lurus</text>
              </svg>',
        5 => '<svg viewBox="0 0 240 150" fill="none">
                <rect width="240" height="150" rx="20" fill="#D1FAE5"/>
                <circle cx="120" cy="34" r="14" fill="#FED7AA"/>
                <rect x="104" y="50" width="32" height="44" rx="10" fill="#10B981"/>
                <path d="M120 14V20M108 18L112 22M132 18L128 22" stroke="#FBBF24" stroke-width="3" stroke-linecap="round"/>
                <rect x="110" y="94" width="20" height="30" rx="4" fill="#1E293B"/>
                <text x="120" y="142" text-anchor="middle" fill="#065F46" font-size="11" font-weight="bold">I\'tidal Bangkit Tegak</text>
              </svg>',
        6 => '<svg viewBox="0 0 240 150" fill="none">
                <rect width="240" height="150" rx="20" fill="#D1FAE5"/>
                <rect x="52" y="112" width="136" height="8" rx="4" fill="#059669"/>
                <circle cx="152" cy="100" r="12" fill="#FED7AA"/>
                <path d="M84 106C84 82 118 76 142 94L134 108H84Z" fill="#10B981"/>
                <text x="120" y="138" text-anchor="middle" fill="#065F46" font-size="11" font-weight="bold">Sujud Pertama (7 Anggota)</text>
              </svg>',
        7 => '<svg viewBox="0 0 240 150" fill="none">
                <rect width="240" height="150" rx="20" fill="#D1FAE5"/>
                <rect x="64" y="112" width="112" height="8" rx="4" fill="#059669"/>
                <circle cx="120" cy="48" r="13" fill="#FED7AA"/>
                <rect x="104" y="64" width="32" height="34" rx="10" fill="#10B981"/>
                <rect x="96" y="98" width="48" height="14" rx="7" fill="#1E293B"/>
                <text x="120" y="138" text-anchor="middle" fill="#065F46" font-size="11" font-weight="bold">Duduk di Antara Dua Sujud</text>
              </svg>',
        8 => '<svg viewBox="0 0 240 150" fill="none">
                <rect width="240" height="150" rx="20" fill="#D1FAE5"/>
                <rect x="52" y="112" width="136" height="8" rx="4" fill="#059669"/>
                <circle cx="152" cy="100" r="12" fill="#FED7AA"/>
                <path d="M84 106C84 82 118 76 142 94L134 108H84Z" fill="#10B981"/>
                <text x="120" y="138" text-anchor="middle" fill="#065F46" font-size="11" font-weight="bold">Sujud Kedua dengan Tenang</text>
              </svg>',
        9 => '<svg viewBox="0 0 240 150" fill="none">
                <rect width="240" height="150" rx="20" fill="#D1FAE5"/>
                <rect x="64" y="112" width="112" height="8" rx="4" fill="#059669"/>
                <circle cx="116" cy="48" r="13" fill="#FED7AA"/>
                <rect x="100" y="64" width="32" height="34" rx="10" fill="#10B981"/>
                <path d="M132 86H150" stroke="#FED7AA" stroke-width="6" stroke-linecap="round"/>
                <rect x="92" y="98" width="52" height="14" rx="7" fill="#1E293B"/>
                <text x="120" y="138" text-anchor="middle" fill="#065F46" font-size="11" font-weight="bold">Duduk Tasyahud Akhir</text>
              </svg>',
        10 => '<svg viewBox="0 0 240 150" fill="none">
                <rect width="240" height="150" rx="20" fill="#D1FAE5"/>
                <circle cx="120" cy="48" r="14" fill="#FED7AA"/>
                <rect x="104" y="64" width="32" height="36" rx="10" fill="#10B981"/>
                <path d="M82 48H98M142 48H158" stroke="#FBBF24" stroke-width="4" stroke-linecap="round"/>
                <text x="120" y="134" text-anchor="middle" fill="#065F46" font-size="11" font-weight="bold">Salam ke Kanan & ke Kiri</text>
              </svg>'
    ];

    $svg = ($tipe === 'wudu')
        ? ($ilustrasiWudu[$langkah] ?? $ilustrasiWudu[1])
        : ($ilustrasiSalat[$langkah] ?? $ilustrasiSalat[1]);

    return '<div class="step-illustration-box" style="background:' . $bgColor . '; border-color:' . $accentColor . ';">' . $svg . '</div>';
}