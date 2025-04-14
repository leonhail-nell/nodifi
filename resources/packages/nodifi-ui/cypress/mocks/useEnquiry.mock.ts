import { HttpResponse, http } from 'msw';
import { application, enquiry } from '../fixtures';

export const useEnquiry = [
  http.get(`http://localhost/applications/${application.get.guid}/forms/enquiry`, () => {
    return HttpResponse.json(enquiry.get);
  }),
];
