export interface Program {
  id: string;
  num: string;
  title: string;
  icon: string;
  summary: string;
  detail: string;
  points: string[];
}

export const programs: Program[] = [
  {
    id: 'medical-services',
    num: '01',
    title: 'Medical Services',
    icon: 'stethoscope',
    summary:
      'We believe that access to quality healthcare is a fundamental human right. Our Medical Services programme is dedicated to providing comprehensive care to underserved communities.',
    detail:
      'Access to comprehensive, quality health care is essential for promoting and maintaining health, preventing and managing disease and achieving health equity for all. Our medical camps, awareness drives and referral support reach rural and semi-urban families who cannot easily access basic health care.',
    points: [
      'Free health check-up and awareness camps',
      'Referral support with partner hospitals and diagnostic labs',
      'Medicine support for patients who cannot afford treatment',
      'Health education on nutrition, hygiene and preventive care',
    ],
  },
  {
    id: 'patient-care',
    num: '02',
    title: 'Patient Care Unit',
    icon: 'heart',
    summary:
      'This department is dedicated to ensuring that every patient fully recovers after visiting the doctor and taking their medicine.',
    detail:
      'We are always ready to help you until your illness is completely gone. Whether you have questions about your health or need support, this friendly team is there for you — following up after treatment and guiding families through every step of recovery.',
    points: [
      'Post-treatment follow-up with every patient',
      'Guidance on medicines, dosage and recovery',
      'A friendly point of contact for families in distress',
    ],
  },
  {
    id: 'healthy-society',
    num: '03',
    title: 'Healthy Society',
    icon: 'users',
    summary:
      'Our mission is to support marginalised and vulnerable populations, making sure that everyone can access the healthcare and resources they need.',
    detail:
      'No matter their background, income, or where they live, every person deserves care and dignity. Through awareness programmes and community outreach we work to remove the barriers that keep people from living healthy, productive lives.',
    points: [
      'Health awareness programmes in villages and wards',
      'Outreach for women, children and the elderly',
      'Community partnerships for lasting change',
    ],
  },
  {
    id: 'financial-services',
    num: '04',
    title: 'Financial Services',
    icon: 'wallet',
    summary:
      'Our Financial Services programme empowers individuals and communities through sustainable economic growth.',
    detail:
      'We help families access banking facilities, micro-loans and better livelihood opportunities so they can build stability and independence — while also assisting others in their community to grow along with them.',
    points: [
      'Awareness of banking and loan facilities',
      'Microfinance linkage for women entrepreneurs',
      'Support for small businesses and self-employment',
    ],
  },
  {
    id: 'government-projects',
    num: '05',
    title: 'Government Projects',
    icon: 'landmark',
    summary:
      'Our Government Projects initiative is dedicated to working in close collaboration with government agencies to implement impactful community development programmes.',
    detail:
      'By partnering with public agencies and local bodies we help bring government health and welfare schemes to the people who need them most, making sure benefits reach the last mile.',
    points: [
      'Collaboration with government health initiatives',
      'Awareness and facilitation of public welfare schemes',
      'Joint community development drives',
    ],
  },
  {
    id: 'legal-services',
    num: '06',
    title: 'Legal Services',
    icon: 'scale',
    summary:
      'Our Legal Services programme is committed to ensuring justice and legal protection for vulnerable populations.',
    detail:
      'Everyone deserves to know their rights. We guide people who face legal complications and connect vulnerable families with the help and protection they are entitled to.',
    points: [
      'Guidance on legal rights and entitlements',
      'Support for vulnerable women and families',
      'Referral to legal aid and protection services',
    ],
  },
];
