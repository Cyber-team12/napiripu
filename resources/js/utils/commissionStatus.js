export const COMMISSION_STATUSES = [
  'pending',
  'accepted',
  'in_progress',
  'revision',
  'completed',
  'cancelled',
];

export function commissionStatusLabel(status) {
  const map = {
    pending: 'Menunggu Review',
    accepted: 'Disetujui Admin',
    in_progress: 'Sedang Dikerjakan',
    revision: 'Revisi Diminta',
    completed: 'Selesai',
    cancelled: 'Dibatalkan / Ditolak',
  };
  return map[status] || status || 'pending';
}

export function adminCommissionStatusBadgeClass(status) {
  const map = {
    pending: 'bdg-wa',
    accepted: 'bdg-bl',
    in_progress: 'bdg-in',
    revision: 'bdg-pk',
    completed: 'bdg-ok',
    cancelled: 'bdg-er',
  };
  return map[status] || 'bdg-wa';
}

export function customerCommissionStatusBadgeClass(status) {
  const map = {
    pending: 'bg-amber-500/15 text-amber-400 border border-amber-500/35',
    accepted: 'bg-sky-500/15 text-sky-400 border border-sky-500/35',
    in_progress: 'bg-indigo-500/15 text-indigo-400 border border-indigo-500/35',
    revision: 'bg-pink-500/15 text-pink-400 border border-pink-500/35',
    completed: 'bg-emerald-500/15 text-emerald-400 border border-emerald-500/35',
    cancelled: 'bg-red-500/15 text-red-400 border border-red-500/35',
  };
  return map[status] || 'bg-amber-500/15 text-amber-400 border border-amber-500/35';
}

export function commissionTypeLabel(type) {
  return type === 'normal' ? 'Normal Style' : 'Chibi Style';
}

export function commissionStyleLabel(style) {
  const map = {
    headshot: 'Headshot',
    half_body: 'Half Body',
    full_body: 'Full Body',
  };
  return map[style] || (style ? style.replace('_', ' ') : 'Half Body');
}

export function commissionUsageLabel(usage) {
  return usage === 'commercial' ? 'Commercial Use' : 'Personal Use';
}

export function commissionBackgroundLabel(bg) {
  const map = {
    plain: 'Solid Color / Transparan',
    simple: 'Latar Sederhana / Properti',
    custom: 'Custom Background Detail',
  };
  return map[bg] || bg || 'Solid Color / Transparan';
}

export function commissionServiceLabel(key) {
  const map = {
    kpop_fanart: 'K-Pop Fanart',
    keychain: 'Keychain',
    carabiner: 'Carabiner',
    cahol: 'Cahol / PC Holder',
    shopping_bag: 'Shopping Bag',
    freebies: 'Freebies & Merch',
    portrait: 'Personal Portrait',
    pet_animal: 'Pet / Animal',
    couple: 'Couple Illustration',
    other_design: 'Design Poster / IG Feeds',
  };
  return map[key] || key || 'K-Pop Fanart';
}

export function resolveCommissionAssetUrl(path, commissionId = null, kind = null, index = null) {
  if (!path || typeof path !== 'string') return '';
  if (commissionId && kind && Number.isInteger(index)) {
    return route('commissions.assets.show', {
      commission: commissionId,
      kind,
      index,
    });
  }
  if (path.startsWith('http://') || path.startsWith('https://') || path.startsWith('/')) {
    return path;
  }
  if (path.startsWith('storage/') || path.startsWith('images/')) {
    return '/' + path;
  }
  return '/storage/' + path;
}
