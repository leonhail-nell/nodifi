import { formulas } from '@cy/fixtures';
import { http, HttpResponse } from 'msw';

export const useFormulas = [http.get(`http://localhost/formulas`, () => HttpResponse.json(formulas))];
