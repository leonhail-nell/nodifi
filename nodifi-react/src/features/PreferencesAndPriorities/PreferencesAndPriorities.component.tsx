import { PreferencesConsumerWizard } from '@/pages';
import { ReactElement } from 'react';
import { Route, Routes } from 'react-router-dom';

export const PreferencesAndPriorities = (): ReactElement => {
  return (
    <Routes>
      <Route path="/preferences-and-priorities/:application" element={<PreferencesConsumerWizard />} />
    </Routes>
  );
};
