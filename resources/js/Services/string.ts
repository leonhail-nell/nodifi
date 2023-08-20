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

/**
 * Returns the characters after the first occurrence of a string.
 */
export function after(str: string, search: string): string {
  if (str.indexOf(search) < 0) {
    return '';
  }

  return str.substring(str.indexOf(search) + search.length);
}

/**
 * Returns the characters before the first occurrence of a string.
 */
export function before(str: string, search: string): string {
  if (str.indexOf(search) < 0) {
    return str;
  }

  return str.substring(0, str.indexOf(search));
}

/**
 * Trims the characters from the beginning and end of a string.
 */
export function trim(str: string, ...characters: string[]): string {
  for (const character of characters) {
    if (str.indexOf(character) === 0) {
      return trim(after(str, character), ...characters);
    }

    if (str.indexOf(character) === str.length - character.length) {
      return trim(str.substring(0, str.length - character.length), ...characters);
    }
  }

  return str;
}
