<?php

declare(strict_types=1);

namespace App\Service;

use App\Dto\PortfolioProfileDto;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

/**
 * @phpstan-import-type ProfileMeta from PortfolioProfileDto
 * @phpstan-import-type KpiItem from PortfolioProfileDto
 * @phpstan-import-type ExperienceItem from PortfolioProfileDto
 * @phpstan-import-type EducationItem from PortfolioProfileDto
 * @phpstan-import-type CertificationItem from PortfolioProfileDto
 */
final readonly class PortfolioProfileProvider
{
    public function __construct(
        #[Autowire('%kernel.project_dir%/config/data/portfolio_profile.json')]
        private string $profilePath,
    ) {
    }

    public function getProfile(): PortfolioProfileDto
    {
        if (!is_file($this->profilePath)) {
            throw new \RuntimeException(\sprintf('Le fichier de profil portfolio est introuvable : %s', $this->profilePath));
        }

        $raw = file_get_contents($this->profilePath);
        if (false === $raw) {
            throw new \RuntimeException(\sprintf('Impossible de lire le fichier de profil portfolio : %s', $this->profilePath));
        }

        $decoded = json_decode($raw, true, 512, \JSON_THROW_ON_ERROR);
        if (!\is_array($decoded)) {
            throw new \RuntimeException('Le fichier de profil portfolio doit contenir un objet JSON.');
        }

        return new PortfolioProfileDto(
            profile: $this->parseProfile($this->requireArray($decoded, 'profile')),
            kpis: $this->parseKpis($this->requireArray($decoded, 'kpis')),
            skills: $this->parseSkills($this->requireArray($decoded, 'skills')),
            experiences: $this->parseExperiences($this->requireArray($decoded, 'experiences')),
            educations: $this->parseEducations($this->requireArray($decoded, 'educations')),
            certifications: $this->parseCertifications($this->requireArray($decoded, 'certifications')),
        );
    }

    /**
     * @param array<mixed> $data
     *
     * @return array<mixed>
     */
    private function requireArray(array $data, string $key): array
    {
        if (!\array_key_exists($key, $data) || !\is_array($data[$key])) {
            throw new \RuntimeException(\sprintf('Clé tableau manquante ou invalide dans le profil portfolio : %s', $key));
        }

        return $data[$key];
    }

    /**
     * @param array<mixed> $data
     */
    private function requireString(array $data, string $key, string $context): string
    {
        if (!\array_key_exists($key, $data) || !\is_string($data[$key])) {
            throw new \RuntimeException(\sprintf('Champ chaîne manquant ou invalide : %s.%s', $context, $key));
        }

        return $data[$key];
    }

    /**
     * @param array<mixed> $rawProfile
     *
     * @return ProfileMeta
     */
    private function parseProfile(array $rawProfile): array
    {
        $rawLinks = $this->requireArray($rawProfile, 'links');

        return [
            'full_name' => $this->requireString($rawProfile, 'full_name', 'profile'),
            'page_title' => $this->requireString($rawProfile, 'page_title', 'profile'),
            'meta_description' => $this->requireString($rawProfile, 'meta_description', 'profile'),
            'role_prefix' => $this->requireString($rawProfile, 'role_prefix', 'profile'),
            'summary' => $this->requireString($rawProfile, 'summary', 'profile'),
            'availability' => $this->requireString($rawProfile, 'availability', 'profile'),
            'cv_asset' => $this->requireString($rawProfile, 'cv_asset', 'profile'),
            'links' => [
                'github' => $this->requireString($rawLinks, 'github', 'profile.links'),
                'linkedin' => $this->requireString($rawLinks, 'linkedin', 'profile.links'),
            ],
        ];
    }

    /**
     * @param array<mixed> $rawKpis
     *
     * @return list<KpiItem>
     */
    private function parseKpis(array $rawKpis): array
    {
        $items = [];
        foreach ($rawKpis as $index => $entry) {
            if (!\is_array($entry)) {
                throw new \RuntimeException(\sprintf('KPI invalide à l\'index %s', (string) $index));
            }
            $ctx = 'kpis['.(string) $index.']';
            $items[] = [
                'value' => $this->requireString($entry, 'value', $ctx),
                'label_line_1' => $this->requireString($entry, 'label_line_1', $ctx),
                'label_line_2' => $this->requireString($entry, 'label_line_2', $ctx),
                'tone' => $this->requireString($entry, 'tone', $ctx),
            ];
        }

        return $items;
    }

    /**
     * @param array<mixed> $rawSkills
     *
     * @return array<string, list<string>>
     */
    private function parseSkills(array $rawSkills): array
    {
        $skills = [];
        foreach ($rawSkills as $category => $entries) {
            if (!\is_string($category) || !\is_array($entries)) {
                throw new \RuntimeException('Catégorie de compétences invalide dans le profil portfolio.');
            }
            $list = [];
            foreach ($entries as $skill) {
                if (!\is_string($skill)) {
                    throw new \RuntimeException(\sprintf('Compétence invalide dans la catégorie : %s', $category));
                }
                $list[] = $skill;
            }
            $skills[$category] = $list;
        }

        return $skills;
    }

    /**
     * @param array<mixed> $rawExperiences
     *
     * @return list<ExperienceItem>
     */
    private function parseExperiences(array $rawExperiences): array
    {
        $experiences = [];
        foreach ($rawExperiences as $index => $entry) {
            if (!\is_array($entry)) {
                throw new \RuntimeException(\sprintf('Expérience invalide à l\'index %s', (string) $index));
            }
            $ctx = 'experiences['.(string) $index.']';
            $experiences[] = [
                'title' => $this->requireString($entry, 'title', $ctx),
                'company' => $this->requireString($entry, 'company', $ctx),
                'period' => $this->requireString($entry, 'period', $ctx),
                'location' => $this->requireString($entry, 'location', $ctx),
                'description' => $this->requireString($entry, 'description', $ctx),
                'stack' => $this->requireString($entry, 'stack', $ctx),
            ];
        }

        return $experiences;
    }

    /**
     * @param array<mixed> $rawEducations
     *
     * @return list<EducationItem>
     */
    private function parseEducations(array $rawEducations): array
    {
        $educations = [];
        foreach ($rawEducations as $index => $entry) {
            if (!\is_array($entry)) {
                throw new \RuntimeException(\sprintf('Formation invalide à l\'index %s', (string) $index));
            }
            $ctx = 'educations['.(string) $index.']';
            $educations[] = [
                'degree' => $this->requireString($entry, 'degree', $ctx),
                'specialty' => $this->requireString($entry, 'specialty', $ctx),
                'school' => $this->requireString($entry, 'school', $ctx),
                'location' => $this->requireString($entry, 'location', $ctx),
                'period' => $this->requireString($entry, 'period', $ctx),
            ];
        }

        return $educations;
    }

    /**
     * @param array<mixed> $rawCertifications
     *
     * @return list<CertificationItem>
     */
    private function parseCertifications(array $rawCertifications): array
    {
        $certifications = [];
        foreach ($rawCertifications as $index => $entry) {
            if (!\is_array($entry)) {
                throw new \RuntimeException(\sprintf('Certification invalide à l\'index %s', (string) $index));
            }
            $ctx = 'certifications['.(string) $index.']';
            $certifications[] = [
                'title' => $this->requireString($entry, 'title', $ctx),
                'issuer' => $this->requireString($entry, 'issuer', $ctx),
                'duration' => $this->requireString($entry, 'duration', $ctx),
                'date' => $this->requireString($entry, 'date', $ctx),
                'icon' => $this->requireString($entry, 'icon', $ctx),
                'url' => $this->requireString($entry, 'url', $ctx),
            ];
        }

        return $certifications;
    }
}
