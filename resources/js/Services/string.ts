import { formatDistance, format as formateDate } from 'date-fns';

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
