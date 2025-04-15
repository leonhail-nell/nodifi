import { ReactElement } from 'react';
import { Route, Routes } from 'react-router-dom';
import { PreferencesConsumerWizard } from '../pages';
import { NavigationProvider } from '../providers';

export const PreferencesAndPriorities = (): ReactElement => {
  return (
    <Routes>
      <Route path="/preferences-and-priorities" element={<NavigationProvider />}>
        <Route index element={<PreferencesConsumerWizard />} />
        <Route path=":application" element={<PreferencesConsumerWizard />} />
      </Route>
    </Routes>
  );
};
