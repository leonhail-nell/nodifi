import { application, enquiry } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

export const useUpdateEnquiry = [
  http.patch(`http://localhost/applications/${application.get.guid}/forms/enquiry`, () => {
    return HttpResponse.json(enquiry.get);
  }),
];
