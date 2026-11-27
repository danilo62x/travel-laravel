import Alpine from 'alpinejs';
import collapse from '@alpinejs/collapse';
import i18n, { LANGUAGES } from './i18n.js';
import './pwa.js';

window.Alpine = Alpine;

// ─── Magics do Alpine expostos como globais ─────────────────────────────────
// As fábricas de página (dashboardPage(), ordersPage(), …) são funções
// declaradas num <script>, fora do escopo de expressão do Alpine — que é onde
// o with(scope) coloca os magics. O Alpine injeta os magics no OBJETO DE DADOS
// (injectMagics), não no window, então um `$store` ou `$t` nu dentro dessas
// funções seria ReferenceError. Espelhamos os magics em window para que elas
// continuem legíveis. Alpine.store() devolve o mesmo proxy reativo do magic,
// então os getters que leem daqui continuam reativos.
window.$store = new Proxy(
  {},
  { get: (_target, name) => (typeof name === 'string' ? Alpine.store(name) : undefined) }
);
const registerMagic = Alpine.magic.bind(Alpine);
Alpine.magic = (name, callback) => {
  registerMagic(name, callback);
  Object.defineProperty(window, `$${name}`, { configurable: true, get: () => callback() });
};

Alpine.plugin(collapse);

// ─── localStorage helpers (mirror zustand persist) ──────────────────────────
function load(key, fallback) {
  try {
    const raw = localStorage.getItem(key);
    if (!raw) return fallback;
    const parsed = JSON.parse(raw);
    return parsed && parsed.state ? parsed.state : parsed;
  } catch (_) {
    return fallback;
  }
}
function save(key, state) {
  try {
    localStorage.setItem(key, JSON.stringify({ state, version: 0 }));
  } catch (_) {}
}

const TV = window.TV || {};

// ─── Formatting — ported from travel/react src/lib/format.ts ─────────────────
const LOCALE_MAP = {
  'pt-BR': { locale: 'pt-BR', currency: 'BRL' },
  en: { locale: 'en-US', currency: 'USD' },
  es: { locale: 'es-ES', currency: 'EUR' },
};
function cfg(lang) {
  return LOCALE_MAP[lang] || LOCALE_MAP['pt-BR'];
}
function formatCurrency(value, lang = 'pt-BR') {
  const c = cfg(lang);
  return new Intl.NumberFormat(c.locale, { style: 'currency', currency: c.currency, maximumFractionDigits: 0 }).format(value);
}
function formatCompact(value, lang = 'pt-BR') {
  return new Intl.NumberFormat(cfg(lang).locale, { notation: 'compact', maximumFractionDigits: 1 }).format(value);
}
function formatNumber(value, lang = 'pt-BR') {
  return new Intl.NumberFormat(cfg(lang).locale).format(value);
}
function formatPercent(value, lang = 'pt-BR') {
  return new Intl.NumberFormat(cfg(lang).locale, { style: 'percent', maximumFractionDigits: 0 }).format(value / 100);
}
function formatDate(iso, lang = 'pt-BR') {
  return new Intl.DateTimeFormat(cfg(lang).locale, { dateStyle: 'medium' }).format(new Date(iso));
}
function formatDateShort(iso, lang = 'pt-BR') {
  return new Intl.DateTimeFormat(cfg(lang).locale, { day: '2-digit', month: 'short' }).format(new Date(iso));
}
function formatDateTime(iso, lang = 'pt-BR') {
  return new Intl.DateTimeFormat(cfg(lang).locale, { dateStyle: 'medium', timeStyle: 'short' }).format(new Date(iso));
}
function formatDuration(totalMin) {
  const h = Math.floor(totalMin / 60);
  const m = totalMin % 60;
  if (h === 0) return `${m}m`;
  if (m === 0) return `${h}h`;
  return `${h}h ${m}m`;
}

const MS_PER_DAY = 86400000;
function nights(checkIn, checkOut) {
  const a = new Date(checkIn + (checkIn.length === 10 ? 'T00:00:00' : ''));
  const b = new Date(checkOut + (checkOut.length === 10 ? 'T00:00:00' : ''));
  return Math.max(0, Math.round((b.getTime() - a.getTime()) / MS_PER_DAY));
}
function todayISO() {
  return new Date().toISOString().slice(0, 10);
}
function addDays(iso, days) {
  const d = new Date(iso + (iso.length === 10 ? 'T00:00:00' : ''));
  d.setDate(d.getDate() + days);
  return d.toISOString().slice(0, 10);
}

// ─── i18n magics ─────────────────────────────────────────────────────────────
const touchLang = () => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
};
Alpine.magic('t', () => (key, params) => {
  touchLang();
  return i18n.t(key, params);
});
Alpine.magic('lang', () => {
  touchLang();
  return i18n.lang;
});
Alpine.magic('currency', () => (value) => {
  touchLang();
  return formatCurrency(value, i18n.lang);
});
Alpine.magic('number', () => (value) => {
  touchLang();
  return formatNumber(value, i18n.lang);
});
Alpine.magic('percent', () => (value) => {
  touchLang();
  return formatPercent(value, i18n.lang);
});
Alpine.magic('date', () => (iso) => {
  touchLang();
  return formatDate(iso, i18n.lang);
});
Alpine.magic('dateShort', () => (iso) => {
  touchLang();
  return formatDateShort(iso, i18n.lang);
});
Alpine.magic('datetime', () => (iso) => {
  touchLang();
  return formatDateTime(iso, i18n.lang);
});

// ─── UI store — key: tv-ui (theme, lang, sidebar, toasts) ────────────────────
let toastId = 0;
const savedUi = load('tv-ui', {});
Alpine.store('ui', {
  darkMode: savedUi.darkMode ?? false,
  sidebarCollapsed: savedUi.sidebarCollapsed ?? false,
  sidebarMobileOpen: false,
  toasts: [],
  lang: i18n.lang,

  init() {
    this.applyTheme();
    Alpine.effect(() => {
      this.darkMode;
      this.applyTheme();
      save('tv-ui', { darkMode: this.darkMode, sidebarCollapsed: this.sidebarCollapsed });
    });
    document.addEventListener('i18n:changed', (e) => {
      this.lang = e.detail.lang;
    });
  },
  applyTheme() {
    const root = document.documentElement;
    if (this.darkMode) root.classList.add('dark');
    else root.classList.remove('dark');
  },
  toggleDarkMode() {
    this.darkMode = !this.darkMode;
  },
  setDarkMode(v) {
    this.darkMode = v;
  },
  toggleSidebar() {
    this.sidebarCollapsed = !this.sidebarCollapsed;
  },
  toggleSidebarMobile(v) {
    this.sidebarMobileOpen = v !== undefined ? v : !this.sidebarMobileOpen;
  },
  setLang(lang) {
    i18n.setLang(lang);
    this.lang = lang;
  },
  get languages() {
    return LANGUAGES;
  },
  get currentLanguage() {
    return LANGUAGES.find((l) => l.code === this.lang) || LANGUAGES[0];
  },

  notify(message, type = 'info', duration = 4000) {
    const id = ++toastId;
    this.toasts.push({ id, message, type, duration });
    setTimeout(() => this.dismissToast(id), duration);
  },
  notifySuccess(m) {
    this.notify(m, 'success');
  },
  notifyError(m) {
    this.notify(m, 'error');
  },
  notifyWarning(m) {
    this.notify(m, 'warning');
  },
  dismissToast(id) {
    const i = this.toasts.findIndex((t) => t.id === id);
    if (i !== -1) this.toasts.splice(i, 1);
  },
});

// ─── Auth store — key: tv-auth (demo agente@viagens.com / demo123) ───────────
Alpine.store('auth', {
  user: load('tv-auth', { user: null }).user ?? null,

  init() {
    if (TV.user && !this.user) {
      this.user = TV.user;
    }
    Alpine.effect(() => {
      this.user;
      save('tv-auth', { user: this.user });
    });
  },
  get isAuthenticated() {
    return this.user !== null;
  },
  setUser(user) {
    this.user = user;
  },
  logout() {
    this.user = null;
  },
  updateProfile(patch) {
    if (!this.user) return;
    this.user = { ...this.user, ...patch };
  },
});

// ─── Travel store — key: tv-travel ───────────────────────────────────────────
// Mirrors travel/react stores/travel.ts: destinations/packages/flights/hotels/
// bookings/clients + addPackage/updatePackage/removePackage/setBookingStatus/
// addBooking/setFilters.
let seq = 6000;
const nextId = () => ++seq;
const DEFAULT_FILTERS = { query: '', type: '', status: '', from: '', to: '' };
const savedTravel = load('tv-travel', {});

Alpine.store('travel', {
  destinations: TV.destinations || [],
  packages: savedTravel.packages ?? (TV.packages || []),
  flights: TV.flights || [],
  hotels: TV.hotels || [],
  bookings: savedTravel.bookings ?? (TV.bookings || []),
  clients: savedTravel.clients ?? (TV.clients || []),
  filters: savedTravel.filters ?? { ...DEFAULT_FILTERS },

  init() {
    Alpine.effect(() => {
      this.packages.length;
      this.bookings.length;
      this.clients.length;
      JSON.stringify(this.filters);
      // touch nested status changes
      this.bookings.map((b) => b.status).join();
      save('tv-travel', {
        packages: this.packages,
        bookings: this.bookings,
        clients: this.clients,
        filters: this.filters,
      });
    });
  },

  // lookups
  destinationBySlug(slug) {
    return this.destinations.find((d) => d.slug === slug);
  },
  packageBySlug(slug) {
    return this.packages.find((p) => p.slug === slug);
  },
  hotelBySlug(slug) {
    return this.hotels.find((h) => h.slug === slug);
  },
  clientById(id) {
    return this.clients.find((c) => c.id === id);
  },
  bookingByCode(code) {
    return this.bookings.find((b) => b.code === code);
  },

  // admin package actions
  addPackage(input) {
    const id = nextId();
    const pkg = { ...input, id };
    this.packages = [pkg, ...this.packages];
    return pkg;
  },
  updatePackage(slug, patch) {
    this.packages = this.packages.map((p) => (p.slug === slug ? { ...p, ...patch } : p));
  },
  removePackage(slug) {
    this.packages = this.packages.filter((p) => p.slug !== slug);
  },

  // booking actions
  setBookingStatus(id, status) {
    this.bookings = this.bookings.map((b) => (b.id === id ? { ...b, status } : b));
  },
  addBooking(input) {
    const id = nextId();
    const booking = { ...input, id, code: `TV-${id}`, createdAt: new Date().toISOString() };
    this.bookings = [booking, ...this.bookings];
    return booking;
  },

  // filters
  setFilters(patch) {
    this.filters = { ...this.filters, ...patch };
  },
  resetFilters() {
    this.filters = { ...DEFAULT_FILTERS };
  },
});

// ─── Search store — key: tv-search (public search params) ────────────────────
const initialIda = addDays(todayISO(), 14);
const savedSearch = load('tv-search', null);
Alpine.store('search', {
  tab: savedSearch?.tab ?? 'pacote',
  destino: savedSearch?.destino ?? '',
  ida: savedSearch?.ida ?? initialIda,
  volta: savedSearch?.volta ?? addDays(initialIda, 7),
  viajantes: savedSearch?.viajantes ?? 2,

  init() {
    Alpine.effect(() => {
      save('tv-search', {
        tab: this.tab,
        destino: this.destino,
        ida: this.ida,
        volta: this.volta,
        viajantes: this.viajantes,
      });
    });
  },
  setTab(tab) {
    this.tab = tab;
  },
  setDestino(destino) {
    this.destino = destino;
  },
  setDates(ida, volta) {
    this.ida = ida;
    this.volta = volta;
  },
  setViajantes(n) {
    this.viajantes = Math.max(1, n);
  },
  reset() {
    this.tab = 'pacote';
    this.destino = '';
    this.ida = addDays(todayISO(), 14);
    this.volta = addDays(todayISO(), 21);
    this.viajantes = 2;
  },
});

// ─── Booking draft store — key: tv-booking (checkout in progress) ────────────
const EMPTY_BOOKING = {
  type: null,
  refSlug: '',
  title: '',
  destinationSlug: '',
  startDate: '',
  endDate: '',
  travelers: 1,
  unitPrice: 0,
  total: 0,
  confirmedCode: null,
};
const savedBooking = load('tv-booking', null);
Alpine.store('booking', {
  ...EMPTY_BOOKING,
  ...(savedBooking || {}),

  init() {
    Alpine.effect(() => {
      save('tv-booking', {
        type: this.type,
        refSlug: this.refSlug,
        title: this.title,
        destinationSlug: this.destinationSlug,
        startDate: this.startDate,
        endDate: this.endDate,
        travelers: this.travelers,
        unitPrice: this.unitPrice,
        total: this.total,
        confirmedCode: this.confirmedCode,
      });
    });
  },
  start(input) {
    Object.assign(this, input, { confirmedCode: null });
  },
  setTravelers(n) {
    this.travelers = Math.max(1, n);
    this.total = this.unitPrice * this.travelers;
  },
  confirm(code) {
    this.confirmedCode = code;
  },
  reset() {
    Object.assign(this, EMPTY_BOOKING);
  },
});

// ─── Shared travel helpers — ported from travel/react src/data/query.ts ──────
function matchesDestination(slug, destinations, destino) {
  if (!destino) return true;
  const q = String(destino).trim().toLowerCase();
  if (slug === q) return true;
  const d = destinations.find((x) => x.slug === slug);
  if (!d) return false;
  return d.slug.includes(q) || d.city.toLowerCase().includes(q) || d.country.toLowerCase().includes(q);
}

function filterPackages(list, destinations, destino, f) {
  let out = list.filter((p) => matchesDestination(p.destinationSlug, destinations, destino));
  if (f.maxPrice) out = out.filter((p) => p.price <= f.maxPrice);
  if (f.minStars) out = out.filter((p) => p.rating >= f.minStars);
  if (f.maxDuration) out = out.filter((p) => p.durationDays <= f.maxDuration);
  return out;
}

function filterHotels(list, destinations, destino, f) {
  let out = list.filter((h) => matchesDestination(h.destinationSlug, destinations, destino));
  if (f.maxPrice) out = out.filter((h) => h.nightly <= f.maxPrice);
  if (f.minStars) out = out.filter((h) => h.stars >= f.minStars);
  return out;
}

function filterFlights(list, destinations, destino, f) {
  let out = list;
  if (destino) {
    const q = String(destino).trim().toLowerCase();
    const d = destinations.find((x) => x.slug === q);
    const cityNeedle = d ? d.city.toLowerCase() : q;
    out = out.filter(
      (fl) =>
        fl.destination.toLowerCase().includes(cityNeedle) ||
        fl.destinationCode.toLowerCase().includes(cityNeedle) ||
        fl.origin.toLowerCase().includes(cityNeedle)
    );
  }
  if (f.maxPrice) out = out.filter((fl) => fl.price <= f.maxPrice);
  if (f.stops === 'direct') out = out.filter((fl) => fl.stops === 0);
  return out;
}

function filterResults(type, data, destino, f) {
  return {
    packages: type === 'pacote' ? filterPackages(data.packages, data.destinations, destino, f) : [],
    hotels: type === 'hotel' ? filterHotels(data.hotels, data.destinations, destino, f) : [],
    flights: type === 'voo' ? filterFlights(data.flights, data.destinations, destino, f) : [],
  };
}

function searchBookings(list, clients, query) {
  const q = (query || '').trim().toLowerCase();
  if (!q) return list;
  return list.filter((b) => {
    const c = clients.find((x) => x.id === b.clientId);
    return (
      b.code.toLowerCase().includes(q) ||
      b.title.toLowerCase().includes(q) ||
      (c ? c.name.toLowerCase().includes(q) : false) ||
      (c ? c.email.toLowerCase().includes(q) : false)
    );
  });
}

function filterBookings(list, clients, f) {
  let out = list;
  if (f.query) out = searchBookings(out, clients, f.query);
  if (f.type) out = out.filter((b) => b.type === f.type);
  if (f.status) out = out.filter((b) => b.status === f.status);
  if (f.from) out = out.filter((b) => b.endDate >= f.from);
  if (f.to) out = out.filter((b) => b.startDate <= f.to);
  return out;
}

function paginate(list, page, pageSize) {
  const total = list.length;
  const pageCount = Math.max(1, Math.ceil(total / pageSize));
  const safe = Math.min(Math.max(1, page), pageCount);
  const start = (safe - 1) * pageSize;
  return { items: list.slice(start, start + pageSize), page: safe, pageCount, total };
}

function bookingsForClient(list, clientId) {
  return list
    .filter((b) => b.clientId === clientId)
    .sort((a, b) => b.startDate.localeCompare(a.startDate));
}

function splitTrips(bookings, today) {
  const upcoming = [];
  const past = [];
  for (const b of bookings) {
    if (b.status === 'cancelada') {
      past.push(b);
    } else if (b.endDate >= today && b.status !== 'concluida') {
      upcoming.push(b);
    } else {
      past.push(b);
    }
  }
  upcoming.sort((a, b) => a.startDate.localeCompare(b.startDate));
  past.sort((a, b) => b.startDate.localeCompare(a.startDate));
  return { upcoming, past };
}

function isRealized(b) {
  return b.status !== 'cancelada';
}

function computeMetrics(bookings) {
  const realized = bookings.filter(isRealized);
  const revenue = realized.reduce((s, b) => s + b.total, 0);
  const dests = new Set(realized.map((b) => b.destinationSlug));
  const pending = realized.reduce((s, b) => s + Math.max(0, b.total - b.paid), 0);
  const travelers = realized.reduce((s, b) => s + b.travelers, 0);
  return {
    bookings: realized.length,
    revenue,
    avgTicket: realized.length ? Math.round(revenue / realized.length) : 0,
    destinations: dests.size,
    travelers,
    pending,
  };
}

const TYPES = ['pacote', 'voo', 'hotel'];

function byType(bookings) {
  const out = { pacote: 0, voo: 0, hotel: 0 };
  for (const b of bookings) {
    if (!isRealized(b)) continue;
    out[b.type]++;
  }
  return out;
}

function popularDestinations(bookings, limit = 5) {
  const map = new Map();
  for (const b of bookings) {
    if (!isRealized(b)) continue;
    const entry = map.get(b.destinationSlug) ?? { slug: b.destinationSlug, bookings: 0, revenue: 0 };
    entry.bookings++;
    entry.revenue += b.total;
    map.set(b.destinationSlug, entry);
  }
  return Array.from(map.values())
    .sort((a, b) => b.bookings - a.bookings || b.revenue - a.revenue)
    .slice(0, limit);
}

function revenueSeries(series) {
  return series.categories.map((label, i) => ({
    label,
    bookings: series.bookings[i] ?? 0,
    revenue: series.revenue[i] ?? 0,
  }));
}

function recentBookings(bookings, limit = 6) {
  return [...bookings].sort((a, b) => b.createdAt.localeCompare(a.createdAt)).slice(0, limit);
}

function received(bookings) {
  return bookings.filter(isRealized).reduce((s, b) => s + b.paid, 0);
}

// status / type tones (mirror travel/react components/travel/StatusPill.tsx)
const STATUS_COLOR = { confirmada: 'success', pendente: 'warning', cancelada: 'error', concluida: 'gray' };
const TYPE_COLOR = { pacote: 'brand', voo: 'success', hotel: 'warning' };
const TYPE_ICON = { pacote: 'luggage', voo: 'plane', hotel: 'hotel' };
const TIER_COLOR = { bronze: 'warning', prata: 'gray', ouro: 'success' };
const AMENITY_ICON = {
  wifi: 'wifi', breakfast: 'coffee', pool: 'wave', spa: 'sparkles', gym: 'dumbbell',
  beach: 'umbrella', restaurant: 'utensils', bar: 'coffee', parking: 'car', ac: 'snowflake',
  allInclusive: 'star', petFriendly: 'heart', seaView: 'wave', kidsClub: 'users',
};

window.tvHelpers = {
  TYPES,
  TODAY: TV.today || '2026-05-31',
  nights,
  todayISO,
  addDays,
  formatDuration,
  formatCurrency: (v) => formatCurrency(v, i18n.lang),
  formatCompact: (v) => formatCompact(v, i18n.lang),
  formatNumber: (v) => formatNumber(v, i18n.lang),
  formatPercent: (v) => formatPercent(v, i18n.lang),
  formatDate: (iso) => formatDate(iso, i18n.lang),
  formatDateShort: (iso) => formatDateShort(iso, i18n.lang),
  formatDateTime: (iso) => formatDateTime(iso, i18n.lang),
  photoUrl: (seed, i, w = 800, h = 600) => { const IMG = { travel: ['1507525428034-b723cf961d3e','1519046904884-53103b34b206','1469854523086-cc02fe5d8800','1501854140801-50d01698950b','1530789253388-582c481c54b0','1552733407-5d5c46c3bb3b','1414235077428-338989a2e8c0','1528360983277-13d401cdc186','1460317442991-0ec209397118','1537996194471-e657df975ab4','1506197603052-3cc9c3a201bd','1467269204594-9661b134dd2b'], people: ['1500648767791-00dcc994a43e','1494790108377-be9c29b29330','1507003211169-0a1dd7228f2d','1438761681033-6461ffad8d80','1633332755192-727a05c4013d','1573496359142-b8d87734a5a2'] }; const cat = /client|user|person|team|member|author|testi|review|avatar|profile|staff/.test(String(seed).toLowerCase()) ? 'people' : 'travel'; const ids = IMG[cat]; let h2 = 0; const key = `${seed}-${i}`; for (let k = 0; k < key.length; k++) h2 = (h2 * 31 + key.charCodeAt(k)) >>> 0; return `https://images.unsplash.com/photo-${ids[h2 % ids.length]}?w=${w}&h=${h}&fit=crop&q=70&auto=format`; },
  matchesDestination,
  filterPackages,
  filterHotels,
  filterFlights,
  filterResults,
  searchBookings,
  filterBookings,
  paginate,
  bookingsForClient,
  splitTrips,
  computeMetrics,
  byType,
  popularDestinations,
  revenueSeries,
  recentBookings,
  received,
  statusColor: (s) => STATUS_COLOR[s] || 'gray',
  typeColor: (t) => TYPE_COLOR[t] || 'brand',
  typeIcon: (t) => TYPE_ICON[t] || 'luggage',
  tierColor: (t) => TIER_COLOR[t] || 'gray',
  amenityIcon: (a) => AMENITY_ICON[a] || 'check',
  initials(name) {
    if (!name) return '?';
    return name.split(' ').slice(0, 2).map((w) => (w[0] || '').toUpperCase()).join('');
  },
};

// ─── Inline-SVG icon helper for reactive Alpine contexts (x-for lists) ───────
// Mirrors the inner markup of <x-icon>. Static templates use the Blade
// component; only dynamically-named icons inside x-for use this.
const ICON_PATHS = {
  luggage: '<rect x="6" y="7" width="12" height="14" rx="2"/><path d="M9 7V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v3"/><line x1="10" y1="11" x2="10" y2="17"/><line x1="14" y1="11" x2="14" y2="17"/>',
  plane: '<path d="M17.8 19.2 16 11l3.5-3.5a2 2 0 0 0-2.8-2.8L13.2 8.2 5 6.4l-2 2 6.5 3.5L7 16l-3 .5L3 18l4 1 1 4 1.5-1L11 18.5l3.5 6.5 2-2-.7-3.8z"/>',
  hotel: '<rect x="4" y="3" width="16" height="18" rx="1.5"/><path d="M9 21v-4h6v4"/><line x1="8" y1="7" x2="8" y2="7.01"/><line x1="12" y1="7" x2="12" y2="7.01"/><line x1="16" y1="7" x2="16" y2="7.01"/>',
  'map-pin': '<path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/>',
  star: '<polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>',
  calendar: '<rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>',
  users: '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
  eye: '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>',
  check: '<polyline points="20 6 9 17 4 12"/>',
  wifi: '<path d="M5 12.55a11 11 0 0 1 14.08 0"/><path d="M1.42 9a16 16 0 0 1 21.16 0"/><path d="M8.53 16.11a6 6 0 0 1 6.95 0"/><line x1="12" y1="20" x2="12.01" y2="20"/>',
  coffee: '<path d="M4 8h13v5a4 4 0 0 1-4 4H8a4 4 0 0 1-4-4z"/><path d="M17 9h2a2 2 0 0 1 0 4h-2"/><line x1="6" y1="2" x2="6" y2="4"/><line x1="10" y1="2" x2="10" y2="4"/><line x1="14" y1="2" x2="14" y2="4"/>',
  wave: '<path d="M2 6c1.5 0 2.5 1.5 4 1.5S12 6 13.5 6 17.5 7.5 19 7.5 21.5 6 22 6"/><path d="M2 12c1.5 0 2.5 1.5 4 1.5S12 12 13.5 12s4 1.5 5.5 1.5S21.5 12 22 12"/><path d="M2 18c1.5 0 2.5 1.5 4 1.5S12 18 13.5 18s4 1.5 5.5 1.5S21.5 18 22 18"/>',
  sparkles: '<path d="M12 3l1.9 5.1L19 10l-5.1 1.9L12 17l-1.9-5.1L5 10l5.1-1.9z"/><path d="M19 15l.8 2.2L22 18l-2.2.8L19 21l-.8-2.2L16 18l2.2-.8z"/>',
  dumbbell: '<path d="M6.5 6.5 17.5 17.5"/><path d="m21 21-1-1"/><path d="m3 3 1 1"/><path d="m18 22 4-4"/><path d="m2 6 4-4"/><path d="m3 10 7-7"/><path d="m14 21 7-7"/>',
  umbrella: '<path d="M12 12v8a2 2 0 0 0 4 0"/><path d="M2 12a10 10 0 0 1 20 0z"/>',
  utensils: '<path d="M3 2v7a3 3 0 0 0 6 0V2"/><line x1="6" y1="9" x2="6" y2="22"/><path d="M17 2v20"/><path d="M17 8c2 0 3-1.5 3-4s-1-2-3-2"/>',
  car: '<path d="M5 13l1.5-4.5A2 2 0 0 1 8.4 7h7.2a2 2 0 0 1 1.9 1.5L19 13"/><path d="M3 13h18v4a1 1 0 0 1-1 1h-1a1 1 0 0 1-1-1v-1H6v1a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1z"/>',
  snowflake: '<line x1="12" y1="2" x2="12" y2="22"/><line x1="2" y1="12" x2="22" y2="12"/><line x1="5" y1="5" x2="19" y2="19"/><line x1="19" y1="5" x2="5" y2="19"/>',
  heart: '<path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.6l-1-1a5.5 5.5 0 0 0-7.8 7.8l1 1 7.8 7.8 7.8-7.8 1-1a5.5 5.5 0 0 0 0-7.8z"/>',
  'arrow-right': '<line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/>',
  'check-circle': '<path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/>',
  compass: '<circle cx="12" cy="12" r="10"/><polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"/>',
  user: '<circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-7 8-7s8 3 8 7"/>',
  ticket: '<path d="M3 8a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2 2 2 0 0 0 0 4 2 2 0 0 1-2 2H5a2 2 0 0 1-2-2 2 2 0 0 0 0-4z"/><line x1="13" y1="6" x2="13" y2="18" stroke-dasharray="2 2"/>',
  dollar: '<line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>',
  'trending-up': '<polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/>',
  globe: '<circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/>',
};
window.tvIcon = function (name, size = 16, strokeWidth = 1.8) {
  const inner = ICON_PATHS[name] || '';
  return `<svg width="${size}" height="${size}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="${strokeWidth}" stroke-linecap="round" stroke-linejoin="round" class="shrink-0 inline-block">${inner}</svg>`;
};

// ─── ApexCharts theme-aware factory (mirrors ui/ApexChart.tsx) ───────────────
// ApexCharts is loaded via CDN per chart page (@push('head')).
window.tvChart = {
  base() {
    const dark = !!(Alpine.store('ui') && Alpine.store('ui').darkMode);
    const fg = dark ? '#98a2b3' : '#667085';
    const grid = dark ? '#1f2937' : '#e4e7ec';
    return {
      chart: { fontFamily: 'Outfit, sans-serif', foreColor: fg, toolbar: { show: false }, zoom: { enabled: false } },
      colors: ['#465fff', '#12b76a', '#f79009', '#f04438', '#0ba5ec'],
      grid: { borderColor: grid, strokeDashArray: 4 },
      tooltip: { theme: dark ? 'dark' : 'light' },
      legend: { labels: { colors: fg } },
      dataLabels: { enabled: false },
      stroke: { curve: 'smooth', width: 2 },
    };
  },
};

// Apply static DOM translations once Alpine is up.
document.addEventListener('alpine:initialized', () => i18n.applyDom(document));

Alpine.start();
