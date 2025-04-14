import { HttpResponse, http } from 'msw';
import { application, enquiry } from '../fixtures';

export const useUpdateEnquiry = [
  http.patch(`http://localhost/applications/${application.get.guid}/forms/enquiry`, () => {
    return HttpResponse.json(enquiry.get);
  }),
];
