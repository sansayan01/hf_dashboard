export interface Partner {
  name: string;
  category: string;
  logo: string;
  description: string;
}

export const partners: Partner[] = [
  {
    name: 'Suvida',
    category: 'Health Awareness Camps',
    logo: '/images/partner-suvida.webp',
    description:
      'Suvida birth control pill, the flagship brand of Eskag, is primarily used as a method of preventing pregnancy. Suvida is a combined 28 days oral contraceptive pill consisting of 21 low-dose hormonal pills and 7 iron tablets. Together with Suvida, Humanity Foundation conducts health awareness camps across its project districts.',
  },
  {
    name: 'Kotak Mahindra Bank',
    category: 'Banking & Financial Inclusion',
    logo: '/images/partner-kotak.svg',
    description:
      'Kotak Mahindra Bank supports our financial inclusion efforts, helping communities learn about banking facilities, savings and livelihood opportunities.',
  },
  {
    name: 'Dr Lal PathLabs',
    category: 'Diagnostics & Pathology',
    logo: '/images/partner-2.png',
    description:
      'Dr Lal PathLabs, one of India’s leading and most reputed diagnostic chains, works with us to make affordable pathology and diagnostic services accessible to rural families.',
  },
];
