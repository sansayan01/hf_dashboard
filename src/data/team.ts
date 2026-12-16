export interface TeamMember {
  name: string;
  role: string;
  image?: string;
  phone?: string;
  monogram?: string;
}

export const team: TeamMember[] = [
  { name: 'Raju Das', role: 'President', image: '/images/team-raju.webp', monogram: 'RD' },
  { name: 'Habib Sekh', role: 'Vice President', image: '/images/team-habib.webp', monogram: 'HS' },
  { name: 'Sk Alamgir', role: 'Secretary', image: '/images/team-alamgir.webp', monogram: 'SA' },
  { name: 'Paritosh Mondal', role: 'Assistant Secretary', image: '/images/team-paritosh.webp', monogram: 'PM' },
  { name: 'Nasrin Begam', role: 'Treasurer', monogram: 'NB' },
  { name: 'Malay Roy', role: 'Assistant Treasurer', image: '/images/team-malay.webp', monogram: 'MR' },
];
