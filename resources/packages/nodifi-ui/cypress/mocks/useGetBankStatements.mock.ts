import { HttpResponse, http } from 'msw';
import { application, bankStatements } from '../fixtures';

export const useGetBankStatements = [
  http.get(`http://localhost/applications/${application.get.guid}/enablement/bank-statements`, () => {
    return HttpResponse.json(bankStatements.get);
  })
];
