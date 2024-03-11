import { EquifaxPage } from '@/pages/Equifax';
import { EquifaxThemeProvider } from '@/themes';
import { ReactElement } from 'react';
import { Route, Routes } from 'react-router-dom';

export const Equifax = (): ReactElement => {
  return (
    <EquifaxThemeProvider>
      <Routes>
        <Route path="/equifax" element={<EquifaxPage />} />
      </Routes>
    </EquifaxThemeProvider>
  );
};
