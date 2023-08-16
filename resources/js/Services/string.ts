import { addMonths, differenceInMonths, differenceInYears, formatDistance, format as formateDate } from 'date-fns';

export function prettyDistance(str?: string | null): string {
  if (!str) {
    return '-';
  }

  return formatDistance(new Date(str), new Date(), {
    addSuffix: true,
  });
}

export function formatDate(format: string, date?: string | null): string {
  if (!date) {
    return '-';
  }

  return formateDate(new Date(date), format);
}

export function convertMonthsToYearsAndMonths(m?: number | null): string {
  if (!m) return '-';

  const startDate = new Date();
  const endDate = addMonths(startDate, m);

  const years = differenceInYears(endDate, startDate);
  const months = differenceInMonths(endDate, startDate) % 12;

  return (
    (years > 0 ? years + ' Year(s)' : '') +
    (years > 0 && months > 0 ? ' & ' : '') +
    (months > 0 ? months + ' Month(s)' : '')
  );
}

export function formatAddress(address: App.Data.Applications.AddressData): string {
  if (!address) return '-';

  return `${address.streetNumber ? address.streetNumber : ''} ${address.streetName ? address.streetName : ''} ${
    address.suburb + ','
  } ${address.state + ','} ${address.country + ','} ${address.postcode}`;
}
