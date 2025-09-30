import { ApplicationNavigationProvider, PreferencesConsumerWizard } from '@nodifi/ui';
import { ReactElement } from 'react';
import { Route, Routes } from 'react-router-dom';

export const PreferencesAndPriorities = (): ReactElement => {
  return (
    <Routes>
      <Route path="/preferences-and-priorities" element={<ApplicationNavigationProvider />}>
        <Route index element={<PreferencesConsumerWizard />} />
        <Route path=":application" element={<PreferencesConsumerWizard />} />
      </Route>
    </Routes>
  );
};
