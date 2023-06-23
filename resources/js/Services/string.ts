import { formatDistance } from 'date-fns';

export function prettyDistance(str: string | undefined | null): string {
  if (!str) {
    return '-';
  }

  return formatDistance(new Date(str), new Date(), {
    addSuffix: true,
  });
}
