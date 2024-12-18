import { application } from '@cy/fixtures';
import { http, HttpResponse } from 'msw';

export const useAccommodationExpenses = [
  http.get(`http://localhost/applications/${application.get.guid}/forms/expenses/accommodation`, () => {
    return HttpResponse.json([]);
  }),
];
