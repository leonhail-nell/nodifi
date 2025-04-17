import { AmortisationCalculatorPage } from '@nodifi/ui';
import { ReactElement } from 'react';
import { Route, Routes } from 'react-router-dom';

export const Amortisation = (): ReactElement => {
  return (
    <Routes>
      <Route path={'amortisation-calculator'} element={<AmortisationCalculatorPage />} />
      <Route
        path={'applications/:application/loan-calculator/amortisation-calculator'}
        element={<AmortisationCalculatorPage />}
      />
    </Routes>
  );
};
