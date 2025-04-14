import { HttpResponse, http } from 'msw';
import { application, businessEntities } from '../fixtures';

export const useGetIndividualBusinessDetails = [
  http.get(`http://localhost/applications/${application.get.guid}/enablement/business-entities/business/*`, () => {
    return HttpResponse.json(businessEntities.get.partnership);
  }),
];
