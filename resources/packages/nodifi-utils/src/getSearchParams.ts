export const getSearchParamsFromRequest = (request: Request) => {
  const url = new URL(request.url);
  return url.search;
};
