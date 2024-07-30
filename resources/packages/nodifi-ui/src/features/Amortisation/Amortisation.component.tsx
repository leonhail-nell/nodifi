import { AmortisationCalculator } from '@/pages';
import { ReactElement } from 'react';
import { Route, Routes } from 'react-router-dom';

export const AmortisationFeature = (): ReactElement => {
  return (
    <Routes>
      <Route path={'amortisation-calculator'} element={<AmortisationCalculator />} />
      <Route
        path={'applications/:application/loan-calculator/amortisation-calculator'}
        element={<AmortisationCalculator />}
      />
    </Routes>
  );
};
