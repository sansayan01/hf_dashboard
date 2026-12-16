export interface Certification {
  title: string;
  subtitle: string;
  file: string;
  icon: string;
}

export const certifications: Certification[] = [
  {
    title: 'Form 80G',
    subtitle: 'Income-tax exemption for donations',
    file: '/docs/80g.pdf',
    icon: 'shield',
  },
  {
    title: 'Darpan Certificate',
    subtitle: 'NITI Aayog NGO Darpan registration',
    file: '/docs/darpan.pdf',
    icon: 'badge',
  },
  {
    title: 'LEI Certificate',
    subtitle: 'Legal Entity Identifier registration',
    file: '/docs/lei.pdf',
    icon: 'globe',
  },
  {
    title: 'Form 12A',
    subtitle: 'Income-tax registration for the trust',
    file: '/docs/form-12a.pdf',
    icon: 'file',
  },
  {
    title: 'PAN Card',
    subtitle: 'Permanent Account Number of the organisation',
    file: '/docs/pan.pdf',
    icon: 'card',
  },
];
