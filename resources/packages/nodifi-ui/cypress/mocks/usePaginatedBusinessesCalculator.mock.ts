import { HttpResponse, http } from 'msw';
import { application, feasibilityBusinesses } from '../fixtures';

export const usePaginatedBusinessesCalculator = [
  http.get(`http://localhost/applications/${application.get.guid}/forms/feasibility/businesses`, () => {
    return HttpResponse.json(feasibilityBusinesses.get);
  }),
];
