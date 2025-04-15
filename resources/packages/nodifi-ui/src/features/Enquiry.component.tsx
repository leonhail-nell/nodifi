import { ReactElement } from 'react';
import { Route, Routes } from 'react-router-dom';
import { AddKeyContact, AddPrimaryEntity, EditKeyContact, EnquiryIndex } from '../pages';

export const Enquiry = (): ReactElement => {
  return (
    <Routes>
      <Route path={'/application'}>
        <Route path={':application'}>
          <Route path={'enquiry'}>
            <Route index element={<EnquiryIndex />} />

            <Route path={'key-contacts'}>
              <Route path={'create'} element={<AddKeyContact />} />
              <Route path={':id/edit'} element={<EditKeyContact />} />
            </Route>

            <Route path={'primary-entity'}>
              <Route path={'create'} element={<AddPrimaryEntity />} />
              <Route path={':id/edit'} element={<AddPrimaryEntity />} />
            </Route>
          </Route>
        </Route>
      </Route>
    </Routes>
  );
};
