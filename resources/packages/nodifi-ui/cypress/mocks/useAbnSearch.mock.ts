import { http, HttpResponse } from 'msw';
import { abnLookup } from '../fixtures';

export const useAbnSearch = [
  http.get('http://localhost/abr/search/name', () => {
    return HttpResponse.json(abnLookup.get.name);
  }),
  http.get('http://localhost/abr/search/abn', () => {
    return HttpResponse.json(abnLookup.get.search);
  }),
];
