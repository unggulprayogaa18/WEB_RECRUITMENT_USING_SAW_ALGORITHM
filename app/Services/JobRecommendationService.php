<?php

namespace App\Services;

use App\Models\Lamaran;
use App\Models\Pelamar;
use App\Models\Lowongan;
use Carbon\Carbon;

class JobRecommendationService
{
    /**
     * Bobot untuk setiap kriteria. Total harus 1.0.
     */
    protected $weights = [
        'pendidikan'    => 0.15,
        'jurusan'       => 0.15,
        'pengalaman'    => 0.20,
        'keahlian'      => 0.20,
        'kualifikasi'   => 0.15,
        'lokasi'        => 0.05,
        'usia'          => 0.05,
        'jenis_kelamin' => 0.05,
    ];

    /**
     * Skala tingkat pendidikan untuk scoring.
     */
    protected $educationLevels = [
        'SD' => 1, 'SMP' => 2, 'SMA' => 3, 'D1' => 4, 'D2' => 5,
        'D3' => 6, 'D4' => 7, 'S1' => 8, 'S2' => 9, 'S3' => 10,
    ];

    /**
     * Merekomendasikan lowongan BARU untuk seorang pelamar.
     */
    public function recommendJobs(Pelamar $pelamar, int $limit = 5): array
    {
        $activeLowongans = Lowongan::where('tanggal_dibuka', '<=', Carbon::now())
            ->where('tanggal_ditutup', '>=', Carbon::now())
            ->get();

        $recommendations = [];
        $rawScoresMatrix = [];

        foreach ($activeLowongans as $lowongan) {
            $genderScore = $this->scoreGender($pelamar->jenis_kelamin, $lowongan->persyaratan_jenis_kelamin);

            if ($genderScore === 0) {
                $recommendations[] = ['lowongan' => $lowongan, 'score' => 0];
                continue;
            }

            $currentLowonganScores = [];
            $currentLowonganScores['pendidikan'] = $this->scoreEducation($pelamar->pendidikan_tingkat, $lowongan->min_pendidikan_tingkat);
            $currentLowonganScores['jurusan'] = $this->scoreMajor($pelamar->jurusan, $lowongan->jurusan_relevan);
            $currentLowonganScores['pengalaman'] = $this->scoreExperience($pelamar->tahun_pengalaman, $lowongan->min_pengalaman_tahun);
            $currentLowonganScores['keahlian'] = $this->scoreSkills($pelamar->keahlian, $lowongan->keahlian_dibutuhkan);
            $currentLowonganScores['lokasi'] = $this->scoreLocation($pelamar->kota_domisili, $lowongan->lokasi_kerja);
            $currentLowonganScores['usia'] = $this->scoreAge($pelamar->tanggal_lahir, $lowongan->min_usia, $lowongan->max_usia);
            $currentLowonganScores['jenis_kelamin'] = $genderScore;
            $currentLowonganScores['kualifikasi'] = 0; // Kualifikasi tidak dihitung di sini

            $rawScoresMatrix[$lowongan->id_lowongan] = $currentLowonganScores;
        }

        if (empty($rawScoresMatrix)) {
            usort($recommendations, fn($a, $b) => $b['score'] <=> $a['score']);
            return array_slice($recommendations, 0, $limit);
        }

        $maxScoresPerCriterion = [];
        foreach (array_keys($this->weights) as $criterion) {
            $maxScoresPerCriterion[$criterion] = max(array_column($rawScoresMatrix, $criterion)) ?: 1;
        }

        foreach ($rawScoresMatrix as $lowonganId => $scores) {
            $totalPreference = 0;
            foreach ($this->weights as $criterion => $weight) {
                if ($weight > 0) {
                    $rawScore = $scores[$criterion] ?? 0;
                    $normalizedScore = $rawScore / $maxScoresPerCriterion[$criterion];
                    $totalPreference += $normalizedScore * $weight;
                }
            }
            $recommendations[] = [
                'lowongan' => $activeLowongans->find($lowonganId),
                'score' => $totalPreference,
            ];
        }

        usort($recommendations, fn($a, $b) => $b['score'] <=> $a['score']);
        return array_slice($recommendations, 0, $limit);
    }
    
    /**
     * Menghitung skor kecocokan untuk sebuah lamaran yang SUDAH ADA.
     */
    public function calculateScoreForApplication(Lamaran $lamaran): ?array
    {
        $pelamar = $lamaran->pelamar;
        $lowongan = $lamaran->lowongan;

        if (!$pelamar || !$lowongan) return null;

        $rawScores = [];
        $rawScores['jenis_kelamin'] = $this->scoreGender($pelamar->jenis_kelamin, $lowongan->persyaratan_jenis_kelamin);

        if ($rawScores['jenis_kelamin'] === 0) {
            return ['score' => 0, 'raw_scores' => $rawScores, 'is_knocked_out' => true];
        }

        $rawScores['pendidikan'] = $this->scoreEducation($pelamar->pendidikan_tingkat, $lowongan->min_pendidikan_tingkat);
        $rawScores['jurusan'] = $this->scoreMajor($pelamar->jurusan, $lowongan->jurusan_relevan);
        $rawScores['pengalaman'] = $this->scoreExperience($pelamar->tahun_pengalaman, $lowongan->min_pengalaman_tahun);
        $rawScores['keahlian'] = $this->scoreSkills($pelamar->keahlian, $lowongan->keahlian_dibutuhkan);
        $rawScores['lokasi'] = $this->scoreLocation($pelamar->kota_domisili, $lowongan->lokasi_kerja);
        $rawScores['usia'] = $this->scoreAge($pelamar->tanggal_lahir, $lowongan->min_usia, $lowongan->max_usia);
        $rawScores['kualifikasi'] = $this->scoreQualifications($lamaran->kualifikasi, $lowongan->kualifikasi);

        $totalPreference = 0;
        $normalizedScores = [];
        $maxPossibleScore = 5;

        foreach ($this->weights as $criterion => $weight) {
            if ($weight > 0) {
                $rawScore = $rawScores[$criterion] ?? 0;
                $normalizedScore = $rawScore / $maxPossibleScore;
                $totalPreference += $normalizedScore * $weight;
                $normalizedScores[$criterion] = $normalizedScore;
            }
        }

        return [
            'score'             => $totalPreference,
            'raw_scores'        => $rawScores,
            'normalized_scores' => $normalizedScores,
            'is_knocked_out'    => false,
        ];
    }

    // --- FUNGSI-FUNGSI SCORING (SEBAGIAN SUDAH DIPERKETAT) ---

    protected function scoreQualifications(?string $lamaranKualifikasi, ?string $lowonganKualifikasi): int
    {
        if (empty($lowonganKualifikasi)) return 5;
        if (empty($lamaranKualifikasi)) return 1;

        $clean = fn($text) => array_unique(str_word_count(strtolower(preg_replace('/[^\p{L}\p{N}\s]/u', '', $text)), 1));
        
        $lamaranWords = $clean($lamaranKualifikasi);
        $lowonganWords = $clean($lowonganKualifikasi);

        if (count($lowonganWords) === 0) return 5;

        $commonWords = array_intersect($lamaranWords, $lowonganWords);
        $matchRatio = count($commonWords) / count($lowonganWords);

        if ($matchRatio >= 0.8) return 5;
        if ($matchRatio >= 0.6) return 4;
        if ($matchRatio >= 0.4) return 3;
        if ($matchRatio > 0) return 2;
        return 1;
    }

    protected function scoreAge(?string $pelamarDob, ?int $minAge, ?int $maxAge): int
    {
        if (!$pelamarDob) return 1;
        if (empty($minAge) && empty($maxAge)) return 5;

        $age = Carbon::parse($pelamarDob)->age;

        if ($maxAge !== null && $age > $maxAge) {
            return 1;
        }
        if ($minAge !== null && $age < $minAge) {
            return ($age >= $minAge - 2) ? 3 : 1;
        }
        return 5;
    }

    protected function scoreGender(?string $pelamarGender, ?string $requiredGender): int
    {
        if (empty($requiredGender) || strcasecmp($requiredGender, 'Tidak Ada') == 0) return 5;
        if (!$pelamarGender) return 0;
        if (strcasecmp($pelamarGender, $requiredGender) == 0) return 5;
        return 0;
    }

    protected function scoreEducation(?string $pelamarEdu, ?string $lowonganMinEdu): int
    {
        if (!$lowonganMinEdu) return 5;
        if (!$pelamarEdu) return 1;
        $pelamarLevel = $this->educationLevels[strtoupper($pelamarEdu)] ?? 0;
        $lowonganLevel = $this->educationLevels[strtoupper($lowonganMinEdu)] ?? 0;
        if ($pelamarLevel >= $lowonganLevel) return 5;
        if ($pelamarLevel === ($lowonganLevel - 1)) return 3;
        return 1;
    }

    protected function scoreMajor(?string $pelamarMajor, ?array $lowonganMajors): int
    {
        if (empty($lowonganMajors)) return 5;
        if (!$pelamarMajor) return 0;

        foreach ($lowonganMajors as $requiredMajor) {
            if (stripos($pelamarMajor, $requiredMajor) !== false) {
                return 5;
            }
        }
        return 0;
    }

    protected function scoreExperience(?int $pelamarExp, ?int $lowonganMinExp): int
    {
        // Jika null, anggap 0
        $pelamarExp = $pelamarExp ?? 0;
        $lowonganMinExp = $lowonganMinExp ?? 0;

        if ($lowonganMinExp === 0) return 5;
        if ($pelamarExp >= $lowonganMinExp) return 5;
        if ($pelamarExp >= ($lowonganMinExp * 0.75)) return 4;
        if ($pelamarExp >= ($lowonganMinExp * 0.5)) return 3;
        if ($pelamarExp > 0) return 2;
        return 1;
    }

    protected function scoreSkills(?array $pelamarSkills, ?array $lowonganSkills): int
    {
        if (empty($lowonganSkills)) return 5;
        if (empty($pelamarSkills)) return 0;

        $matchedSkillsCount = 0;
        foreach ($lowonganSkills as $requiredSkill) {
            foreach ($pelamarSkills as $pelamarSkill) {
                if (stripos($pelamarSkill, $requiredSkill) !== false) {
                    $matchedSkillsCount++;
                    break;
                }
            }
        }
        
        $requiredSkillsTotal = count($lowonganSkills);
        if ($requiredSkillsTotal === 0) return 5;

        $matchRatio = $matchedSkillsCount / $requiredSkillsTotal;

        if ($matchRatio >= 0.8) return 5;
        if ($matchRatio >= 0.5) return 3;
        if ($matchRatio > 0) return 1;
        
        return 0;
    }

    protected function scoreLocation(?string $pelamarCity, ?string $lowonganLocation): int
    {
        if (empty($lowonganLocation) || strcasecmp($lowonganLocation, 'remote') == 0) return 5;
        if (!$pelamarCity) return 0;
        if (strcasecmp($pelamarCity, $lowonganLocation) == 0) return 5;
        return 0;
    }
}