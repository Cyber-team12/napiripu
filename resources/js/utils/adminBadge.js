const badgeClasses = {
  bl: 'bdg-bl',
  ok: 'bdg-ok',
  wa: 'bdg-wa',
  er: 'bdg-er',
  pk: 'bdg-pk',
  in: 'bdg-in',
  pu: 'bdg-pu',
};

export function adminBadgeClass(tone) {
  return badgeClasses[tone] || badgeClasses.bl;
}
