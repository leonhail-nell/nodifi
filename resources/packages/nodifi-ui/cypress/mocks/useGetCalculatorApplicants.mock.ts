import { HttpResponse, http } from 'msw';
import { application, calculatorApplicants } from '../fixtures';

export const useGetCalculatorApplicants = [
  http.get(`http://localhost/applications/${application.get.guid}/calculators/Statement%20Of%20Position`, () => {
    return HttpResponse.json(calculatorApplicants.get.statementOfPosition);
  }),
];
