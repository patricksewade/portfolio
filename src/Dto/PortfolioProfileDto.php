<?php

declare(strict_types=1);

namespace App\Dto;

/**
 * @phpstan-type ProfileLinks array{
 *     github: string,
 *     linkedin: string
 * }
 * @phpstan-type ProfileMeta array{
 *     full_name: string,
 *     page_title: string,
 *     meta_description: string,
 *     role_prefix: string,
 *     summary: string,
 *     availability: string,
 *     cv_asset: string,
 *     links: ProfileLinks
 * }
 * @phpstan-type KpiItem array{
 *     value: string,
 *     label_line_1: string,
 *     label_line_2: string,
 *     tone: string
 * }
 * @phpstan-type ExperienceItem array{
 *     title: string,
 *     company: string,
 *     period: string,
 *     location: string,
 *     description: string,
 *     stack: string
 * }
 * @phpstan-type EducationItem array{
 *     degree: string,
 *     specialty: string,
 *     school: string,
 *     location: string,
 *     period: string
 * }
 * @phpstan-type CertificationItem array{
 *     title: string,
 *     issuer: string,
 *     duration: string,
 *     date: string,
 *     icon: string,
 *     url: string
 * }
 */
final readonly class PortfolioProfileDto
{
    /**
     * @param ProfileMeta                 $profile
     * @param list<KpiItem>               $kpis
     * @param array<string, list<string>> $skills
     * @param list<ExperienceItem>        $experiences
     * @param list<EducationItem>         $educations
     * @param list<CertificationItem>     $certifications
     */
    public function __construct(
        public array $profile,
        public array $kpis,
        public array $skills,
        public array $experiences,
        public array $educations,
        public array $certifications,
    ) {
    }
}
