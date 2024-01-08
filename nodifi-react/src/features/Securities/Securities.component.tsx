import { SecuritiesEdit, SecuritiesIndex } from '@/pages';
import { ReactElement } from 'react';
import { Route, Routes } from 'react-router-dom';

export const Securities = (): ReactElement => {
  return (
    <Routes>
      <Route path="/securities/:application" element={<SecuritiesIndex />} />
      <Route path="/securities/:application/:security" element={<SecuritiesEdit />} />
    </Routes>
  );
};
