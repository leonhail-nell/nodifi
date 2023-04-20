export default function (key: string): string {
  const params = Object.fromEntries(new URLSearchParams(window.location.search));

  return params[key] ?? '';
}
