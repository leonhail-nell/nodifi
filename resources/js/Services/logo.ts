const LogoList = {
  acl: 'acl',
  afs: 'afs',
  afs_white: 'afs_white',
  ammf: 'ammf',
  angle: 'angle',
  anz: 'anz',
  azora: 'azora',
  azora_white: 'azora_white',
  banjo: 'banjo',
  bizcap: 'bizcap',
  byob_lmg: 'byob_lmg',
  byob: 'byob',
  capital: 'capital',
  cba: 'cba',
  cba_2: 'cba_2',
  cfa: 'cfa',
  choice: 'choice',
  earlypay: 'earlypay',
  earlypay_white: 'earlypay_white',
  fast: 'fast',
  'finance-one': 'finance-one',
  financeone_white: 'financeone_white',
  'first-mac': 'first-mac',
  firstmac_white: 'firstmac_white',
  flexi: 'flexi',
  gedda: 'gedda',
  geddamoney: 'geddamoney',
  greenlight: 'greenlight',
  greenlight_white: 'greenlight_white',
  grow: 'grow',
  latitude: 'latitude',
  liberty: 'liberty',
  liberty_white: 'liberty_white',
  lmg: 'lmg',
  lmgaf: 'lmgaf',
  loanmarket: 'loanmarket',
  macquarie: 'macquarie',
  medezi: 'medezi',
  metro: 'metro',
  metro_white: 'metro_white',
  'money-3': 'money3',
  'money-place': 'moneyplace',
  morris: 'morris',
  moula: 'moula',
  moula_white: 'moula_white',
  multipli: 'multipli',
  mycrm: 'mycrm',
  nab: 'nab',
  nectar: 'nectar',
  nodifi: 'nodifi',
  nodifi_logo: 'nodifi_logo',
  nodifi_white: 'nodifi_white',
  'now-finance': 'now-finance',
  ondeck: 'ondeck',
  onlineloans: 'onlineloans',
  pepper: 'pepper-money',
  peppermoney_2: 'peppermoney_2',
  plan: 'plan',
  plenti: 'plenti',
  plenti_white: 'plenti_white',
  prospa: 'prospa',
  resimac: 'resimac',
  selco: 'selco',
  shift: 'shift',
  shift_white: 'shift_white',
  'society-one': 'society-one',
  simplekyc: 'simplekyc',
  thornmoney: 'thornmoney',
  thornmoney_2: 'thornmoney_2',
  westpac: 'westpac',
  wisr: 'wisr',
  wisr_white: 'wisr_white',
  zip: 'zip',
  zip_white: 'zip_white',
} as const;

export type LogoType = keyof typeof LogoList;

function isLogo(name: string): name is LogoType {
  return name in LogoList;
}

function fromAssister(assister: App.Data.Applications.AssisterData): LogoType {
  if (isLogo(assister.slug)) {
    return assister.slug;
  }

  switch (assister.slug) {
    case 'nectar-referral-hub':
      return LogoList.nectar;
    default:
      return LogoList.nodifi_logo;
  }
}

function fromLenderSlug(slug: string): LogoType {
  if (isLogo(slug)) {
    return slug;
  }
  return 'nodifi';
}

function fromConnectorSlug(slug: string): LogoType {
  if (isLogo(slug)) {
    return slug;
  }

  switch (slug) {
    case 'connector-simple-kyc':
      return LogoList.simplekyc;
    default:
      return LogoList.nodifi;
  }
}

export { LogoList, fromAssister, fromConnectorSlug, fromLenderSlug, isLogo };
