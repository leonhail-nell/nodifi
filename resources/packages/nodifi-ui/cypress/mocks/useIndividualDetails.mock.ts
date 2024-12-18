import { application, individualDetails } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

export const useIndividualDetails = [
  http.get(`http://localhost/applications/${application.get.guid}/enablement/individual-details`, () => {
    return HttpResponse.json(individualDetails.get);
  }),
];
