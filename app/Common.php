<?php

/**
 * The goal of this file is to allow developers a location
 * where they can overwrite core procedural functions and
 * replace them with their own. This file is loaded during
 * the bootstrap process and is called during the framework's
 * execution.
 *
 * This can be looked at as a `master helper` file that is
 * loaded early on, and may also contain additional functions
 * that you'd like to use throughout your entire application
 *
 * @see: https://codeigniter.com/user_guide/extending/common.html
 */

if (!function_exists('format_nama_gelar')) {
    /**
     * Memformat nama lengkap dan gelar akademik sesuai standar PUEBI/EYD:
     * - Gelar akademik (depan & belakang) tidak di-UPPERCASE (misal: S.Sos, S.Pd.I, S.Kom, M.Si, Dr.)
     * - Menjaga format nama utama dengan benar
     *
     * @param string|null $nama
     * @return string
     */
    function format_nama_gelar(?string $nama): string
    {
        if (empty($nama)) {
            return '';
        }

        $parts = explode(',', $nama);
        $mainName = trim(array_shift($parts));

        // Format gelar depan jika ada (Dr., Drs., Dra., Prof., Ir., H., Hj., dsb.)
        $prefixMap = [
            '/^dr\.\s+/i'   => 'Dr. ',
            '/^drs\.\s+/i'  => 'Drs. ',
            '/^dra\.\s+/i'  => 'Dra. ',
            '/^prof\.\s+/i' => 'Prof. ',
            '/^ir\.\s+/i'   => 'Ir. ',
            '/^h\.\s+/i'    => 'H. ',
            '/^hj\.\s+/i'   => 'Hj. ',
        ];
        foreach ($prefixMap as $pattern => $replacement) {
            $mainName = preg_replace($pattern, $replacement, $mainName);
        }

        // Jika tidak ada gelar belakang (tidak ada koma)
        if (empty($parts)) {
            return $mainName;
        }

        // Kamus Gelar Standar Indonesia (Case-Insensitive)
        $degreeMap = [
            's.sos'    => 'S.Sos',
            's.sos.'   => 'S.Sos.',
            's.kom'    => 'S.Kom',
            's.kom.'   => 'S.Kom.',
            's.pd'     => 'S.Pd',
            's.pd.'    => 'S.Pd.',
            's.pd.i'   => 'S.Pd.I',
            's.pd.i.'  => 'S.Pd.I',
            's.pd.sd'  => 'S.Pd.SD',
            's.pd.sd.' => 'S.Pd.SD.',
            's.pt'     => 'S.Pt',
            's.pt.'    => 'S.Pt.',
            's.ag'     => 'S.Ag',
            's.ag.'    => 'S.Ag.',
            's.h'      => 'S.H',
            's.h.'     => 'S.H.',
            's.e'      => 'S.E',
            's.e.'     => 'S.E.',
            's.t'      => 'S.T',
            's.t.'     => 'S.T.',
            's.si'     => 'S.Si',
            's.si.'    => 'S.Si.',
            's.ip'     => 'S.IP',
            's.ip.'    => 'S.IP.',
            's.ked'    => 'S.Ked',
            's.ked.'   => 'S.Ked.',
            's.psi'    => 'S.Psi',
            's.psi.'   => 'S.Psi.',
            's.farm'   => 'S.Farm',
            's.gz'     => 'S.Gz',
            's.kep'    => 'S.Kep',
            's.ds'     => 'S.Ds',
            's.sn'     => 'S.Sn',
            's.hum'    => 'S.Hum',
            's.fil'    => 'S.Fil',
            's.th'     => 'S.Th',
            'm.si'     => 'M.Si',
            'm.si.'    => 'M.Si.',
            'm.kom'    => 'M.Kom',
            'm.kom.'   => 'M.Kom.',
            'm.pd'     => 'M.Pd',
            'm.pd.'    => 'M.Pd.',
            'm.pd.i'   => 'M.Pd.I',
            'm.h'      => 'M.H',
            'm.h.'     => 'M.H.',
            'm.m'      => 'M.M',
            'm.m.'     => 'M.M.',
            'm.t'      => 'M.T',
            'm.t.'     => 'M.T.',
            'm.sc'     => 'M.Sc',
            'm.sc.'    => 'M.Sc.',
            'm.a'      => 'M.A',
            'm.ag'     => 'M.Ag',
            'm.psi'    => 'M.Psi',
            'm.psi.'   => 'M.Psi.',
            'm.kes'    => 'M.Kes',
            'm.kn'     => 'M.Kn',
            'ph.d'     => 'Ph.D',
            'ph.d.'    => 'Ph.D.',
            'a.md'     => 'A.Md',
            'a.md.'    => 'A.Md.',
        ];

        $formattedDegrees = [];
        foreach ($parts as $deg) {
            $degTrim = trim($deg);
            $degLower = strtolower($degTrim);

            if (isset($degreeMap[$degLower])) {
                $formattedDegrees[] = $degreeMap[$degLower];
            } elseif (preg_match('/^([smSM])\.([a-zA-Z]+)(\.([a-zA-Z]+))?(\.)?$/', $degTrim, $m)) {
                // Pola umum sarjana/magister: S.Xxx atau M.Xxx
                $degFormatted = strtoupper($m[1]) . '.' . ucfirst(strtolower($m[2]));
                if (!empty($m[4])) {
                    $degFormatted .= '.' . (strlen($m[4]) <= 2 ? strtoupper($m[4]) : ucfirst(strtolower($m[4])));
                }
                if (!empty($m[5])) {
                    $degFormatted .= '.';
                }
                $formattedDegrees[] = $degFormatted;
            } else {
                // Jika seluruhnya huruf kapital, ubah ke ucwords agar tidak UPPERCASE agresif
                if (ctype_upper(str_replace(['.', ' ', '-'], '', $degTrim))) {
                    $formattedDegrees[] = ucwords(strtolower($degTrim), " .-");
                } else {
                    $formattedDegrees[] = $degTrim;
                }
            }
        }

        return $mainName . ', ' . implode(', ', $formattedDegrees);
    }
}
