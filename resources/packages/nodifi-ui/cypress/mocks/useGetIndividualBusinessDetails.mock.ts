import { application, businessEntities } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

export const useGetIndividualBusinessDetails = [
  http.get(`http://localhost/applications/${application.get.guid}/enablement/business-entities/business/*`, () => {
    return HttpResponse.json(businessEntities.get.partnership);
  }),
];
