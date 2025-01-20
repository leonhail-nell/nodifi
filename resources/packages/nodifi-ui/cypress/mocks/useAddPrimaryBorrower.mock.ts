import { application, primaryEntity } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

export const useAddPrimaryBorrower = [
  http.post(`http://localhost/applications/${application.get.guid}/forms/commercial-asset/primary-borrower`, () => {
    return HttpResponse.json(primaryEntity.get);
  }),
];
