import { SecuritiesConsumerIndex, SecuritiesEdit } from '@/pages';
import { SecuritiesAdd } from '@/pages/Securities/SecuritiesAdd.page';
import { ReactElement } from 'react';
import { Route, Routes } from 'react-router-dom';

export const Securities = (): ReactElement => {
  return (
    <Routes>
      <Route path="/securities/:application" element={<SecuritiesConsumerIndex />} />
      <Route path="/securities/:application/create" element={<SecuritiesAdd />} />
      <Route path="/securities/:application/:security" element={<SecuritiesEdit />} />
    </Routes>
  );
};
