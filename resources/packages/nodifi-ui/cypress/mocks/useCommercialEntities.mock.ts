import { application } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

export const useCommercialEntities = [
  http.get(`http://localhost/applications/${application.get.guid}/forms/enquiry/commercial-entities`, () => {
    return HttpResponse.json([]);
  }),
];
