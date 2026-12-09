const SITE_NAME = 'Maya Sree Fashion';
const DEFAULT_TITLE = 'Maya Sree Fashion | Premium Ethnic Wear, Sarees & Designer Blouses';
const DEFAULT_DESCRIPTION =
  'Discover timeless ethnic elegance at Maya Sree Fashion. Shop curated designer blouses, handloom sarees, bridal wear, and festive collections crafted with precision.';
const DEFAULT_IMAGE = '/asset/profile/logo.png';

const TRACKING_PARAMS = new Set([
  'utm_source',
  'utm_medium',
  'utm_campaign',
  'utm_term',
  'utm_content',
  'utm_id',
  'fbclid',
  'gclid',
  'msclkid',
  'igshid',
  '_ga',
  'ref',
  'source',
]);

function upsertMeta(attrName, attrValue, content) {
  if (!content && content !== '') return;
  let el = document.head.querySelector(`meta[${attrName}="${attrValue}"]`);
  if (!el) {
    el = document.createElement('meta');
    el.setAttribute(attrName, attrValue);
    document.head.appendChild(el);
  }
  el.setAttribute('content', content);
}

function upsertLink(rel, href) {
  if (!href) return;
  let el = document.head.querySelector(`link[rel="${rel}"]`);
  if (!el) {
    el = document.createElement('link');
    el.setAttribute('rel', rel);
    document.head.appendChild(el);
  }
  el.setAttribute('href', href);
}

function upsertJsonLd(schema) {
  const existing = document.getElementById('seo-json-ld');
  if (!schema) {
    if (existing) existing.remove();
    return;
  }
  let el = existing;
  if (!el) {
    el = document.createElement('script');
    el.type = 'application/ld+json';
    el.id = 'seo-json-ld';
    document.head.appendChild(el);
  }
  el.textContent = JSON.stringify(schema);
}

export function buildCanonicalUrl(path, query = {}, allowedQueryKeys = []) {
  const origin = window.location.origin.replace(/\/+$/, '');
  const cleanPath = path === '/' ? '/' : '/' + String(path || '').replace(/^\/+|\/+$/g, '');

  const params = new URLSearchParams();
  const sortedKeys = [...allowedQueryKeys].sort();
  for (const key of sortedKeys) {
    if (TRACKING_PARAMS.has(key)) continue;
    const val = query[key];
    if (val === undefined || val === null || val === '') continue;
    if (key === 'page' && Number(val) <= 1) continue;
    params.set(key, String(val));
  }

  const qs = params.toString();
  return `${origin}${cleanPath}${qs ? `?${qs}` : ''}`;
}

export function setSeo({
  title = DEFAULT_TITLE,
  description = DEFAULT_DESCRIPTION,
  canonical = null,
  robots = 'index, follow',
  ogType = 'website',
  ogImage = DEFAULT_IMAGE,
  jsonLd = null,
} = {}) {
  if (typeof document === 'undefined') return;

  const finalTitle = title || DEFAULT_TITLE;
  const finalDescription = description || DEFAULT_DESCRIPTION;
  const finalCanonical = canonical || buildCanonicalUrl(window.location.pathname);
  const absoluteImage =
    ogImage && (ogImage.startsWith('http://') || ogImage.startsWith('https://'))
      ? ogImage
      : `${window.location.origin}/${String(ogImage || DEFAULT_IMAGE).replace(/^\/+/, '')}`;

  document.title = finalTitle;
  upsertMeta('name', 'description', finalDescription);
  upsertMeta('name', 'robots', robots);
  upsertLink('canonical', finalCanonical);

  upsertMeta('property', 'og:site_name', SITE_NAME);
  upsertMeta('property', 'og:type', ogType);
  upsertMeta('property', 'og:title', finalTitle);
  upsertMeta('property', 'og:description', finalDescription);
  upsertMeta('property', 'og:url', finalCanonical);
  upsertMeta('property', 'og:image', absoluteImage);

  upsertMeta('name', 'twitter:card', 'summary_large_image');
  upsertMeta('name', 'twitter:title', finalTitle);
  upsertMeta('name', 'twitter:description', finalDescription);
  upsertMeta('name', 'twitter:image', absoluteImage);

  if (jsonLd !== undefined) {
    upsertJsonLd(jsonLd);
  }
}

export function useSeo() {
  return {
    setSeo,
    buildCanonicalUrl,
  };
}
