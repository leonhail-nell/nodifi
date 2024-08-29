import { ExpensesConsumerIndex, ExpensesIndex, ExpensesWizard } from '@/pages';
import { ReactElement } from 'react';
import { Route, Routes } from 'react-router-dom';

export const Expenses = (): ReactElement => {
  return (
    <Routes>
      <Route path="/expenses/:application/consumer" element={<ExpensesConsumerIndex />} />
      <Route
        path="/expenses/:application"
        element={
          <ExpensesIndex
            nextButtonProps={{ to: '../references' }}
            backButtonProps={{ to: '../assets-and-liabilities' }}
          />
        }
      />
      <Route path="/expenses/:application/consumer/wizard" element={<ExpensesWizard consumer />} />
      <Route path="/expenses/:application/wizard" element={<ExpensesWizard />} />
    </Routes>
  );
};
