export const languages = {
  de: 'DE',
  en: 'EN',
};

export const defaultLang = 'de';

export const ui = {
  de: {
    'nav.services': 'Leistungen',
    'nav.services.all': 'Alle Leistungen',
    'nav.studio': 'Tonstudio',
    'nav.workshop': 'Gitarrenwerkstatt',
    'nav.lessons': 'Unterricht & Coaching',
    'nav.trade': 'An- und Verkauf',
    'nav.news': 'News',
    'nav.releases': 'Releases',
    'nav.videos': 'Videos',
    'nav.diary': 'Werkstatttagebuch',
    'nav.about': 'Über Mich',
    'nav.bio': 'Musik-Bio',
    'nav.projects': 'Aktuelle Bands & Projekte',
    'nav.tools': 'Tools',
    'nav.metronome': 'Metronom',
    'nav.guitarbuilder': 'Guitar Builder',
    'nav.contact': 'Kontakt',
    'nav.shop': 'Shop ↗',
    'footer.tagline': 'Deine Musikwerkstatt in Kirchdorf am Inn. Sound, Service, Skills.',
    'footer.newsletter': 'Newsletter (Werkstatt & Releases)',
    'footer.subscribe': 'Eintragen',
    'footer.more': 'Mehr',
    'footer.legal': 'Rechtliches',
    'footer.imprint': 'Impressum',
    'footer.privacy': 'Datenschutz',
    'footer.cookies': 'Cookie-Einstellungen',
  },
  en: {
    'nav.services': 'Services',
    'nav.services.all': 'All Services',
    'nav.studio': 'Recording Studio',
    'nav.workshop': 'Guitar Workshop',
    'nav.lessons': 'Lessons & Coaching',
    'nav.trade': 'Buy & Sell',
    'nav.news': 'News',
    'nav.releases': 'Releases',
    'nav.videos': 'Videos',
    'nav.diary': 'Workshop Diary',
    'nav.about': 'About',
    'nav.bio': 'Music Bio',
    'nav.projects': 'Bands & Projects',
    'nav.tools': 'Tools',
    'nav.metronome': 'Metronome',
    'nav.guitarbuilder': 'Guitar Builder',
    'nav.contact': 'Contact',
    'nav.shop': 'Shop ↗',
    'footer.tagline': 'Your music workshop in Kirchdorf am Inn, Germany. Sound, Service, Skills.',
    'footer.newsletter': 'Newsletter (Workshop & Releases)',
    'footer.subscribe': 'Subscribe',
    'footer.more': 'More',
    'footer.legal': 'Legal',
    'footer.imprint': 'Imprint',
    'footer.privacy': 'Privacy Policy',
    'footer.cookies': 'Cookie Settings',
  },
} as const;

export function getLangFromUrl(url: URL) {
  const [, lang] = url.pathname.split('/');
  if (lang in ui) return lang as keyof typeof ui;
  return defaultLang;
}

export function useTranslations(lang: keyof typeof ui) {
  return function t(key: keyof typeof ui[typeof defaultLang]) {
    return ui[lang][key] || ui[defaultLang][key];
  };
}
