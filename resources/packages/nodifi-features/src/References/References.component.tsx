import {
  ReferencesBrokerAdd,
  ReferencesBrokerEdit,
  ReferencesBrokerIndex,
  ReferencesConsumerEdit,
  ReferencesConsumerIndex,
  ReferencesConsumerWizard,
} from '@nodifi/ui';
import { Route, Routes } from 'react-router-dom';

export const References = () => {
  return (
    <Routes>
      <Route path="/references/:application" element={<ReferencesBrokerIndex backButtonProps={{ to: '../' }} />} />
      <Route path="/references/:application/create" element={<ReferencesBrokerAdd />} />
      <Route path="/references/:application/:reference/edit" element={<ReferencesBrokerEdit />} />
      <Route path="/references/:application/consumer" element={<ReferencesConsumerIndex />} />
      <Route path="/references/:application/consumer/wizard" element={<ReferencesConsumerWizard />} />
      <Route path="/references/:application/:reference/consumer" element={<ReferencesConsumerEdit />} />
    </Routes>
  );
};
