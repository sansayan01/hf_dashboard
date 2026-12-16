export interface Member {
  name: string;
  block?: string;
}

export interface District {
  slug: string;
  name: string;
  short: string;
  blocks: number | null;
  status: 'active' | 'upcoming';
  summary: string;
  managers?: Member[];
  blockManagers?: Member[];
  relationshipManagers?: Member[];
  hospitals?: string[];
  labs?: string[];
}

export const districts: District[] = [
  {
    slug: 'bankura',
    name: 'Bankura',
    short: 'Bankura',
    blocks: 2,
    status: 'active',
    summary:
      'We are currently making a significant impact across 2 blocks in the Bankura district through health awareness and community welfare programmes.',
  },
  {
    slug: 'birbhum',
    name: 'Birbhum',
    short: 'Birbhum',
    blocks: null,
    status: 'upcoming',
    summary:
      'Our team is preparing to expand health awareness and welfare services into Birbhum district. More updates will be shared soon.',
  },
  {
    slug: 'burdwan',
    name: 'Bardhaman (Purba Bardhaman)',
    short: 'Burdwan',
    blocks: 10,
    status: 'active',
    summary:
      'We are currently making a significant impact across ten blocks in the Purba Bardhaman district — our home district and headquarters in Kendriyanagar, Keshabganj Chati.',
  },
  {
    slug: 'malda',
    name: 'Malda',
    short: 'Malda',
    blocks: null,
    status: 'active',
    summary:
      'Our district and block teams in Malda are working with local communities to deliver health awareness and welfare support.',
    managers: [{ name: 'Anjan Kumar Biswas' }],
    blockManagers: [
      { name: 'Prasanna Mandal', block: 'Kaliyachak-III Block' },
      { name: 'Bachan Mandal', block: 'Habiburpur Block' },
    ],
    relationshipManagers: [
      { name: 'Bapi Goswami', block: 'Kaliyachak-III Block' },
      { name: 'Sekhar Mandal', block: 'Kaliyachak-III Block' },
      { name: 'Bhagirath Mandal', block: 'Kaliyachak-III Block' },
      { name: 'Dipak Mandal', block: 'Kaliyachak-III Block' },
    ],
  },
  {
    slug: 'murshidabad',
    name: 'Murshidabad',
    short: 'Murshidabad',
    blocks: 2,
    status: 'active',
    summary:
      'We are currently making a significant impact across 2 blocks in the Murshidabad district.',
  },
  {
    slug: 'nadia',
    name: 'Nadia',
    short: 'Nadia',
    blocks: 4,
    status: 'active',
    summary:
      'We are currently making a significant impact across 4 blocks in the Nadia district.',
  },
  {
    slug: 'north-24-parganas',
    name: 'North 24 Parganas',
    short: 'North 24 Parganas',
    blocks: 9,
    status: 'active',
    summary:
      'Our district, block and relationship managers across North 24 Parganas are taking health awareness and welfare services to communities across nine blocks.',
    managers: [{ name: 'Lipika Roy Biswas' }],
    blockManagers: [
      { name: 'Monirul Islam Golder', block: 'Haroa Block' },
      { name: 'Arun Kumar Das', block: 'Minakhan Block' },
      { name: 'Akash Mondal', block: 'Gaighata Block' },
      { name: 'Surya Karmakar', block: 'Swarupnagar Block' },
      { name: 'Abusiddik Mondal', block: 'Bashirhat 1 Block' },
      { name: 'Abdulla Molla', block: 'Basirhat 2 Block' },
      { name: 'Anal Kumar Mondal', block: 'Sandeshkhali 2 Block' },
      { name: 'Kamirul Par', block: 'Hasnabad Block' },
      { name: 'Debashree Biswas', block: 'Bagdah Block' },
    ],
    relationshipManagers: [
      { name: 'Rukshana Parvin', block: 'Haroa Block' },
      { name: 'Md. Oliul Islam Molla', block: 'Basirhat 1 Block' },
      { name: 'Mannan Hossain Mollcik', block: 'Haroa Block' },
      { name: 'Ariyan Tarafdar', block: 'Haroa Block' },
      { name: 'Sk Johorul Haque', block: 'Haroa Block' },
      { name: 'Ashadul Haque', block: 'Haroa Block' },
    ],
  },
  {
    slug: 'south-24-parganas',
    name: 'South 24 Parganas',
    short: 'South 24 Parganas',
    blocks: null,
    status: 'active',
    summary:
      'Through our district managers, partner hospitals and diagnostic labs, we are bringing affordable care and health awareness to communities across South 24 Parganas.',
    managers: [{ name: 'Rasida Kayal' }, { name: 'Amit Mondal' }],
    hospitals: [
      'Arati Nursing Home',
      'Bharat Sevashram Sangha Hospital',
      'Budge Budge Institution Home',
      'Ispat Cooperative Hospital',
      'Kalikapur Nursing Home Pvt. Ltd.',
      'Kasturi Nursing Home',
      'New Life Nursing Home',
      'Re-Life Nursing Home',
    ],
    labs: ['Sarkar Medical'],
  },
];

export const totalBlocks = districts.reduce((sum, d) => sum + (d.blocks ?? 0), 0);
