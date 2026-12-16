export interface GalleryImage {
  src: string;
  alt: string;
  category: 'Events' | 'Health Camps' | 'Community';
}

const pad = (n: number) => String(n).padStart(2, '0');

const events: GalleryImage[] = Array.from({ length: 25 }, (_, i) => ({
  src: `/images/gallery-${pad(i + 1)}.webp`,
  alt: `Humanity Foundation employees and volunteers at a community event — photo ${i + 1}`,
  category: 'Events',
}));

const camps: GalleryImage[] = Array.from({ length: 12 }, (_, i) => ({
  src: `/images/gallery-${pad(26 + i)}.webp`,
  alt: `Humanity Foundation health camp and awareness drive — photo ${i + 1}`,
  category: 'Health Camps',
}));

const community: GalleryImage[] = Array.from({ length: 5 }, (_, i) => ({
  src: `/images/gallery-${pad(38 + i)}.webp`,
  alt: `Humanity Foundation outreach and certificate distribution — photo ${i + 1}`,
  category: 'Community',
}));

export const gallery: GalleryImage[] = [...events, ...camps, ...community];
