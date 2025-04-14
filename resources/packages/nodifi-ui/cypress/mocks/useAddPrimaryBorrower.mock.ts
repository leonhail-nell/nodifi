import { HttpResponse, http } from 'msw';
import { application, primaryEntity } from '../fixtures';

export const useAddPrimaryBorrower = [
  http.post(`http://localhost/applications/${application.get.guid}/forms/commercial-asset/primary-borrower`, () => {
    return HttpResponse.json(primaryEntity.get);
  }),
];
