import { application, feasibilityBusinesses } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

export const usePaginatedBusinessesCalculator = [
  http.get(`http://localhost/applications/${application.get.guid}/forms/feasibility/businesses`, () => {
    return HttpResponse.json(feasibilityBusinesses.get);
  }),
];
