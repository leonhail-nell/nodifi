import {
  SecuritiesAdd,
  SecuritiesBrokerEdit,
  SecuritiesBrokerIndex,
  SecuritiesConsumerEdit,
  SecuritiesConsumerIndex,
  SecuritiesConsumerWizard,
} from '@/pages';
import { ReactElement } from 'react';
import { Route, Routes } from 'react-router-dom';

export const Securities = (): ReactElement => {
  return (
    <Routes>
      <Route path="/securities/:application" element={<SecuritiesBrokerIndex />} />
      <Route path="/securities/:application/create" element={<SecuritiesAdd />} />
      <Route path="/securities/:application/consumer" element={<SecuritiesConsumerIndex />} />
      <Route path="/securities/:application/consumer/wizard" element={<SecuritiesConsumerWizard />} />
      <Route path="/securities/:application/:security" element={<SecuritiesBrokerEdit />} />
      <Route path="/securities/:application/:security/consumer" element={<SecuritiesConsumerEdit />} />
    </Routes>
  );
};
