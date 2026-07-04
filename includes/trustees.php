<?php

/**
 * Board of Trustees — Static Configuration
 *
 * Edit this file directly to update trustee bios. Each committee oversees
 * a specific mandate within The PearlX governance framework.
 *
 * Avatar URLs use DiceBear (open-source, deterministic seeded avatars) so
 * you don't need to source photography up-front. Replace `avatar` with a
 * real image URL whenever available.
 */

function trustee_committees(): array
{
    return [
        [
            'slug' => 'finance',
            'name' => 'Finance & Investment Committee',
            'icon' => 'banknote',
            'accent' => 'emerald',
            'summary' => 'Oversees capital deployment, risk management, and treasury operations across all portfolio ventures.',
            'members' => [
                [
                    'name' => 'Dr. Amara Okonkwo',
                    'role' => 'Committee Chair',
                    'bio' => 'Former Director of Emerging Markets at AfDB. 20+ years in institutional investment.',
                    'avatar' => 'https://api.dicebear.com/7.x/notionists/svg?seed=Amara&backgroundColor=d1fae5',
                ],
                [
                    'name' => 'Rashid Hassan',
                    'role' => 'Treasury Lead',
                    'bio' => 'Sovereign wealth advisor; CFA charterholder specializing in cross-border capital flows.',
                    'avatar' => 'https://api.dicebear.com/7.x/notionists/svg?seed=Rashid&backgroundColor=ecfdf5',
                ],
                [
                    'name' => 'Elena Marchetti',
                    'role' => 'Risk Officer',
                    'bio' => 'Ex-Basel Committee analyst; leads the ecosystem\'s compliance-aligned risk framework.',
                    'avatar' => 'https://api.dicebear.com/7.x/notionists/svg?seed=Elena&backgroundColor=d1fae5',
                ],
            ],
        ],
        [
            'slug' => 'innovation',
            'name' => 'Science & Innovation Council',
            'icon' => 'flask-conical',
            'accent' => 'indigo',
            'summary' => 'Vets technical feasibility and R&D alignment for knowledge, digital, and impact projects.',
            'members' => [
                [
                    'name' => 'Prof. Chen Wei',
                    'role' => 'Council Chair',
                    'bio' => 'Applied AI research lead; former fellow at ETH Zürich. Focus on ethical deployment.',
                    'avatar' => 'https://api.dicebear.com/7.x/notionists/svg?seed=Chen&backgroundColor=e0e7ff',
                ],
                [
                    'name' => 'Dr. Priya Ramanathan',
                    'role' => 'Biotech Advisor',
                    'bio' => 'Translational medicine specialist, 14 peer-reviewed patents in diagnostic systems.',
                    'avatar' => 'https://api.dicebear.com/7.x/notionists/svg?seed=Priya&backgroundColor=eef2ff',
                ],
            ],
        ],
        [
            'slug' => 'ethics',
            'name' => 'Ethics & Compliance Board',
            'icon' => 'scale',
            'accent' => 'amber',
            'summary' => 'Ensures all network activities adhere to core values and international legal standards.',
            'members' => [
                [
                    'name' => 'Hon. Margaret Osei',
                    'role' => 'Board Chair',
                    'bio' => 'Retired Justice; advisor to the UN Global Compact on private-sector ethics.',
                    'avatar' => 'https://api.dicebear.com/7.x/notionists/svg?seed=Margaret&backgroundColor=fef3c7',
                ],
                [
                    'name' => 'David Lindqvist',
                    'role' => 'Compliance Director',
                    'bio' => 'ICC-certified AML specialist; oversees KYC framework and third-party audits.',
                    'avatar' => 'https://api.dicebear.com/7.x/notionists/svg?seed=David&backgroundColor=fffbeb',
                ],
                [
                    'name' => 'Fatima Al-Zahra',
                    'role' => 'Community Ombudsperson',
                    'bio' => 'Independent voice for member grievances and transparency disclosures.',
                    'avatar' => 'https://api.dicebear.com/7.x/notionists/svg?seed=Fatima&backgroundColor=fef3c7',
                ],
            ],
        ],
    ];
}

/**
 * Short legal/compliance footer disclosures for the governance page.
 */
function governance_disclosures(): array
{
    return [
        ['label' => 'Jurisdiction', 'value' => 'Registered · Dual Entity'],
        ['label' => 'Audit Cycle',  'value' => 'Annual · Big-Four'],
        ['label' => 'Term Length',  'value' => '3 Years · Staggered'],
        ['label' => 'Quorum',       'value' => '60% · Weighted'],
    ];
}
