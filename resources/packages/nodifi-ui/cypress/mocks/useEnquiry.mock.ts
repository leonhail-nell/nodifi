import { application, enquiry } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

export const useEnquiry = [
  http.get(`http://localhost/applications/${application.get.guid}/forms/enquiry`, () => {
    return HttpResponse.json(enquiry.get);
  }),
];
