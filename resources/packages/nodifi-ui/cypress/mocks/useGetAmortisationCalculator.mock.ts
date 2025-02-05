import { application, calculator } from '@cy/fixtures';
import { HttpResponse, http } from 'msw';

export const useGetAmortisationCalculator = [
  http.get(
    `http://localhost/calculators/${application.get.guid}/structured-payments/${calculator.get.amortisation.id}`,
    () => {
      return HttpResponse.json(calculator.get.amortisation);
    }
  ),
];
