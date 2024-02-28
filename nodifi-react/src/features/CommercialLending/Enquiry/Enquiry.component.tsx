import { EnquiryIndex, KeyContactAdd, KeyContactEdit, PrimaryBorrower } from '@/pages';
import { ReactElement } from 'react';
import { Route, Routes } from 'react-router-dom';

export const Enquiry = (): ReactElement => {
  return (
    <Routes>
      <Route path={'/application/:application/enquiry'} element={<EnquiryIndex />} />
      <Route path={'/application/:application/enquiry/key-contacts/create'} element={<KeyContactAdd />} />
      <Route path={'/application/:application/enquiry/key-contacts/:id/edit'} element={<KeyContactEdit />} />
      <Route path={'/application/:application/enquiry/primary-borrower/create'} element={<PrimaryBorrower />} />
      <Route path={'/application/:application/enquiry/primary-borrower/:id/edit'} element={<PrimaryBorrower />} />
    </Routes>
  );
};
