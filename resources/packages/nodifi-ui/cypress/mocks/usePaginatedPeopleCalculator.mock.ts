import { application, feasibilityPeople } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

export const usePaginatedPeopleCalculator = [
  http.get(`http://localhost/applications/${application.get.guid}/forms/feasibility/people`, () => {
    return HttpResponse.json(feasibilityPeople.get);
  }),
];
