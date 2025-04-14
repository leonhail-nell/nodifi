import { HttpResponse, http } from 'msw';
import { application, individualDetails } from '../fixtures';

export const useIndividualDetails = [
  http.get(`http://localhost/applications/${application.get.guid}/enablement/individual-details`, () => {
    return HttpResponse.json(individualDetails.get);
  }),
];
