import { formatNumber } from './formatNumber';

export const formatBytes = (bytes: number) => {
  if (bytes >= 1_000_000_000) {
    return (
      formatNumber({
        value: (bytes / 1_000_000_000).toFixed(2),
      }) + ' GB'
    );
  }

  if (bytes >= 1_000_000) {
    return (
      formatNumber({
        value: (bytes / 1_000_000).toFixed(2),
      }) + ' MB'
    );
  }

  if (bytes >= 1_000) {
    return (
      formatNumber({
        value: (bytes / 1_000).toFixed(2),
      }) + ' KB'
    );
  }

  return (
    formatNumber({
      value: bytes.toFixed(2),
    }) + ' bytes'
  );
};
