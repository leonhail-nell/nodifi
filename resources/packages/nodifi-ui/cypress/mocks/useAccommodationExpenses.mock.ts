import { http, HttpResponse } from 'msw';
import { application } from '../fixtures';

export const useAccommodationExpenses = [
  http.get(`http://localhost/applications/${application.get.guid}/forms/expenses/accommodation`, () => {
    return HttpResponse.json([]);
  }),
];
