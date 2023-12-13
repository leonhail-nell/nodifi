import { SecuritiesIndex } from '@/pages';
import { ReactElement } from 'react';
import { Route, Routes } from 'react-router-dom';

export const Securities = (props: { applicationGuid: string }): ReactElement => {
  return (
    <Routes>
      <Route path="/securities" element={<SecuritiesIndex applicationGuid={props.applicationGuid} />} />
    </Routes>
  );
};
