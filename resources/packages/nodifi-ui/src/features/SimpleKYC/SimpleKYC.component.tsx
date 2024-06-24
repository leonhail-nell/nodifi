import { SimpleKYCNewReport, SimpleKYCPage, SimpleKYCTreeViewPage } from '@/pages/SimpleKYC';
import { SimpleKYCProvider } from '@/providers';
import { ReactElement } from 'react';
import { Route, Routes } from 'react-router-dom';

export const SimpleKYC = (): ReactElement => {
  return (
    <SimpleKYCProvider>
      <Routes>
        <Route path="/simplekyc" element={<SimpleKYCPage />} />
        <Route path="/simplekyc/new" element={<SimpleKYCNewReport />} />
        <Route path="/simplekyc/tree-view/:id" element={<SimpleKYCTreeViewPage />} />
      </Routes>
    </SimpleKYCProvider>
  );
};
