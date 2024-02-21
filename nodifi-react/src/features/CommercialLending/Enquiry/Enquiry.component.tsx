import { EnquiryIndex } from '@/pages';
import { ReactElement } from 'react';
import { Route, Routes } from 'react-router-dom';

export const Enquiry = (): ReactElement => {
  return (
    <Routes>
      <Route path={'/enquiry/:application'} element={<EnquiryIndex />} />
    </Routes>
  );
};
