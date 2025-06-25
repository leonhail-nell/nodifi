import { NodifiEnumValuesFrequency, TypeOfNodifiEnumValuesFrequency } from '@nodifi/types';

export const calculateTermsInMonths = (term: number, frequency: TypeOfNodifiEnumValuesFrequency): string => {
  switch (frequency) {
    case NodifiEnumValuesFrequency.Annual:
      return Math.round(term * 12).toString();
    case NodifiEnumValuesFrequency.HalfYearly:
      return Math.round(term * 6).toString();
    case NodifiEnumValuesFrequency.Quarterly:
      return Math.round(term * 3).toString();
    case NodifiEnumValuesFrequency.Fortnightly:
      return Math.round((term * 12 * 2) / 52).toString();
    case NodifiEnumValuesFrequency.Weekly:
      return Math.round((term * 12) / 52).toString();
    case NodifiEnumValuesFrequency.Daily:
      return Math.round((term * 12) / 365).toString();
    default:
      return Math.round(term).toString();
  }
};
