import { HttpResponse, http } from 'msw';
import { application, applicationType } from '../fixtures';

export const useGetApplicationType = [
  http.get(`http://localhost/applications/${application.get.guid}/enablement/application-type`, () => {
    return HttpResponse.json(applicationType.get.individual.isForBusiness.secured);
  }),
];
