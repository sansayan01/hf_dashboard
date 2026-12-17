export interface Certification {
  title: string;
  subtitle: string;
  file: string;
  icon: string;
  /** Page count of the rasterised online-only preview */
  pages: number;
  /** Folder holding preview page images: /docs/preview/<slug>/page-01.webp */
  slug: string;
}

export const certifications: Certification[] = [
  {
    title: 'Form 80G',
    subtitle: 'Income-tax exemption for donations',
    file: '/docs/form-12a.pdf',
    icon: 'shield',
    pages: 2,
    slug: 'form-12a',
  },
  {
    title: 'Darpan Certificate',
    subtitle: 'NITI Aayog NGO Darpan · WB/2024/0469545 (Active)',
    file: '/docs/darpan.pdf',
    icon: 'badge',
    pages: 12,
    slug: 'darpan',
  },
  {
    title: 'LEI Certificate',
    subtitle: 'Legal Entity Identifier registration',
    file: '/docs/lei.pdf',
    icon: 'globe',
    pages: 2,
    slug: 'lei',
  },
  {
    title: 'Form 12A',
    subtitle: 'Income-tax registration for the trust',
    file: '/docs/80g.pdf',
    icon: 'file',
    pages: 2,
    slug: '80g',
  },
  {
    title: 'PAN Card',
    subtitle: 'Permanent Account Number of the organisation',
    file: '/docs/pan.pdf',
    icon: 'card',
    pages: 2,
    slug: 'pan',
  },
];
