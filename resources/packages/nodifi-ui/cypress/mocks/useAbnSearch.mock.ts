import { abnLookup } from '@cy/fixtures';
import { http, HttpResponse } from 'msw';

export const useAbnSearch = [
  http.get('http://localhost/abr/search/name', () => {
    return HttpResponse.json(abnLookup.get.name);
  }),
  http.get('http://localhost/abr/search/abn', () => {
    return HttpResponse.json(abnLookup.get.search);
  }),
];
