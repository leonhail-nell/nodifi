import { http, HttpResponse } from 'msw';
import { formulas } from '../fixtures';

export const useFormulas = [http.get(`http://localhost/formulas`, () => HttpResponse.json(formulas))];
