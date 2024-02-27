import { EnquiryIndex, PrimaryBorrower } from '@/pages';
import { ReactElement } from 'react';
import { Route, Routes } from 'react-router-dom';

export const Enquiry = (): ReactElement => {
  return (
    <Routes>
      <Route path={'/enquiry/:application'} element={<EnquiryIndex />} />
      <Route path={'/enquiry/:application/primary-borrower/create'} element={<PrimaryBorrower />} />
      <Route path={'/enquiry/:application/primary-borrower/:id/edit'} element={<PrimaryBorrower />} />
    </Routes>
  );
};
