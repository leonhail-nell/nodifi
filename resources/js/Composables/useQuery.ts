export function useQuery(key: string): string {
  const params = Object.fromEntries(new URLSearchParams(window.location.search));

  return params[key] ?? '';
}
