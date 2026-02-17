import { redirect } from 'react-router';

export async function redirectsLegacyV2Routes({ request }: { request: Request }) {
  const url = new URL(request.url);
  const pathname = url.pathname;

  // Only match /v2 as a leading path segment (prefix), not arbitrary occurrences
  if (/^\/v2(?=\/|$)/.test(pathname)) {
    const newPathname = pathname.replace(/^\/v2(?=\/|$)/, '') || '/';
    // Note: url.hash is always "" in Fetch API Request objects (spec strips it),
    // but included for completeness in case behaviour changes
    return redirect(newPathname + url.search + url.hash);
  }
}
