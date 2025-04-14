import { HttpResponse, http } from 'msw';
import { application, feasibilityPeople } from '../fixtures';

export const usePaginatedPeopleCalculator = [
  http.get(`http://localhost/applications/${application.get.guid}/forms/feasibility/people`, () => {
    return HttpResponse.json(feasibilityPeople.get);
  }),
];
