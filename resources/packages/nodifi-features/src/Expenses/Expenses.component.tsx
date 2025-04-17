import { ExpensesIndexOld, ExpensesWizard } from '@nodifi/ui';
import { ReactElement } from 'react';
import { Route, Routes } from 'react-router-dom';

export const Expenses = (): ReactElement => {
  return (
    <Routes>
      <Route path="/expenses/:application/consumer" element={<ExpensesIndexOld backButtonProps={{ to: '../' }} />} />
      <Route
        path="/expenses/:application"
        element={<ExpensesIndexOld backButtonProps={{ to: '../assets-and-liabilities' }} />}
      />
      <Route path="/expenses/:application/consumer/wizard" element={<ExpensesWizard consumer />} />
      <Route path="/expenses/:application/wizard" element={<ExpensesWizard />} />
    </Routes>
  );
};
