import { application, applicationType } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

export const useGetApplicationType = [
  http.get(`http://localhost/applications/${application.get.guid}/enablement/application-type`, () => {
    return HttpResponse.json(applicationType.get.individual.isForBusiness.secured);
  }),
];
