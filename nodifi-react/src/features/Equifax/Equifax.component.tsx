import { EquifaxPage } from '@/pages/Equifax';
import { ReactElement } from 'react';
import { Route, Routes } from 'react-router-dom';

export const Equifax = (): ReactElement => {
  return (
    <Routes>
      <Route path="/equifax">
        <Route index element={<EquifaxPage />} />
      </Route>
    </Routes>
  );
};
