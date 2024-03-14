import { EnquiryIndex, KeyContactAdd, KeyContactEdit, PrimaryBorrower } from '@/pages';
import { ReactElement } from 'react';
import { Route, Routes } from 'react-router-dom';

export const Enquiry = (): ReactElement => {
  return (
    <Routes>
      <Route path={'/application'}>
        <Route path={':application'}>
          <Route path={'enquiry'}>
            <Route index element={<EnquiryIndex />} />

            <Route path={'key-contacts'}>
              <Route path={'create'} element={<KeyContactAdd />} />
              <Route path={':id/edit'} element={<KeyContactEdit />} />
            </Route>

            <Route path={'primary-borrower'}>
              <Route path={'create'} element={<PrimaryBorrower />} />
              <Route path={':id/edit'} element={<PrimaryBorrower />} />
            </Route>
          </Route>
        </Route>
      </Route>
    </Routes>
  );
};
