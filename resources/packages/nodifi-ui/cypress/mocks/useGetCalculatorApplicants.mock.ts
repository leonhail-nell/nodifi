import { application, calculatorApplicants } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

export const useGetCalculatorApplicants = [
  http.get(`http://localhost/applications/${application.get.guid}/calculators/Statement%20Of%20Position`, () => {
    return HttpResponse.json(calculatorApplicants.get.statementOfPosition);
  }),
];
