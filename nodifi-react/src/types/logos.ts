import acl from '../../../resources/img/logos/acl.png';
import afs from '../../../resources/img/logos/afs.png';
import alexbank from '../../../resources/img/logos/alexbank.png';
import ammf from '../../../resources/img/logos/ammf.png';
import angle from '../../../resources/img/logos/angle.png';
import anz from '../../../resources/img/logos/anz.png';
import azora from '../../../resources/img/logos/azora.png';
import banjo from '../../../resources/img/logos/banjo.png';
import bizcap from '../../../resources/img/logos/bizcap.png';
import byob from '../../../resources/img/logos/byob.png';
import byob_lmg from '../../../resources/img/logos/byob_lmg.png';
import cba from '../../../resources/img/logos/cba.png';
import cfa from '../../../resources/img/logos/cfa.png';
import choice from '../../../resources/img/logos/choice.png';
import earlypay from '../../../resources/img/logos/earlypay.png';
import fast from '../../../resources/img/logos/fast.png';
import financeone from '../../../resources/img/logos/finance-one.png';
import firstmac from '../../../resources/img/logos/first-mac.png';
import flexi from '../../../resources/img/logos/flexi.png';
import gedda from '../../../resources/img/logos/gedda.png';
import geddamoney from '../../../resources/img/logos/geddamoney.png';
import greenlight from '../../../resources/img/logos/greenlight.png';
import grow from '../../../resources/img/logos/grow.png';
import latitude from '../../../resources/img/logos/latitude.png';
import liberty from '../../../resources/img/logos/liberty.png';
import lmg from '../../../resources/img/logos/lmg.png';
import lmgaf from '../../../resources/img/logos/lmgaf.png';
import loanmarket from '../../../resources/img/logos/loanmarket.png';
import macquarie from '../../../resources/img/logos/macquarie.png';
import medezi from '../../../resources/img/logos/medezi.png';
import metro from '../../../resources/img/logos/metro.png';
import money3 from '../../../resources/img/logos/money-3.png';
import moneyplace from '../../../resources/img/logos/money-place.png';
import morris from '../../../resources/img/logos/morris.png';
import moula from '../../../resources/img/logos/moula.png';
import multipli from '../../../resources/img/logos/multipli.png';
import mycrm from '../../../resources/img/logos/mycrm.png';
import nab from '../../../resources/img/logos/nab.png';
import nectar from '../../../resources/img/logos/nectar.png';
import nodifi from '../../../resources/img/logos/nodifi.png';
import nowfinance from '../../../resources/img/logos/now-finance.png';
import ondeck from '../../../resources/img/logos/ondeck.png';
import onlineloans from '../../../resources/img/logos/onlineloans.png';
import pepper from '../../../resources/img/logos/pepper.png';
import plan from '../../../resources/img/logos/plan.png';
import plenti from '../../../resources/img/logos/plenti.png';
import prospa from '../../../resources/img/logos/prospa.png';
import resimac from '../../../resources/img/logos/resimac.png';
import selco from '../../../resources/img/logos/selco.png';
import shift from '../../../resources/img/logos/shift.png';
import simplekyc from '../../../resources/img/logos/simplekyc.png';
import societyone from '../../../resources/img/logos/society-one.png';
import thornmoney from '../../../resources/img/logos/thornmoney.png';
import westpac from '../../../resources/img/logos/westpac.png';
import wisr from '../../../resources/img/logos/wisr.png';
import zip from '../../../resources/img/logos/zip.png';

export const LenderLogos = {
  ACL: acl,
  ANGLE: angle,
  'Alex Bank': alexbank,
  NOWFINANCE: nowfinance,
  ONDECK: ondeck,
  ONLINELOANS: onlineloans,
  PEPPER: pepper,
  PLAN: plan,
  PLENTI: plenti,
  PROSPA: prospa,
  RESIMAC: resimac,
  SELCO: selco,
  SHIFT: shift,
  SIMPLEKYC: simplekyc,
  SOCIETYONE: societyone,
  THORNMONEY: thornmoney,
  WESTPAC: westpac,
  WISR: wisr,
  ZIP: zip,
  AFS: afs,
  AMMF: ammf,
  ANZ: anz,
  AZORA: azora,
  BANJO: banjo,
  BIZCAP: bizcap,
  BYOB: byob,
  BYOBLMG: byob_lmg,
  CBA: cba,
  CFA: cfa,
  CHOICE: choice,
  EARLYPAY: earlypay,
  FAST: fast,
  FinanceOne: financeone,
  FIRSTMAC: firstmac,
  FLEXI: flexi,
  GEDDA: gedda,
  GEDDAMONEY: geddamoney,
  GREENLIGHT: greenlight,
  GROW: grow,
  LATITUDE: latitude,
  LIBERTY: liberty,
  LMG: lmg,
  LMGAF: lmgaf,
  LOANMARKET: loanmarket,
  MACQUARIE: macquarie,
  MEDEZI: medezi,
  METRO: metro,
  MONEY3: money3,
  MONEYPLACE: moneyplace,
  MORRIS: morris,
  MOULA: moula,
  MULTIPLI: multipli,
  MYCRM: mycrm,
  NAB: nab,
  NECTAR: nectar,
  NODIFI: nodifi,
} as const;
export type KeyOfLenderLogos = keyof typeof LenderLogos;
export type TypeOfLenderLogos = (typeof LenderLogos)[KeyOfLenderLogos];
