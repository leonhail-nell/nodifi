import { HttpResponse, http } from 'msw';
import { application } from '../fixtures';

export const useCommercialEntities = [
  http.get(`http://localhost/applications/${application.get.guid}/forms/enquiry/commercial-entities`, () => {
    return HttpResponse.json([]);
  }),
];
