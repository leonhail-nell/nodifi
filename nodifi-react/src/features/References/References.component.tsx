import { ReferencesBrokerAdd, ReferencesBrokerIndex } from '@/pages';
import { ReferencesBrokerEdit } from '@/pages/References/ReferencesBrokerEdit.page';
import { Route, Routes } from 'react-router-dom';

export const References = () => {
  return (
    <Routes>
      <Route path="/references/:application" element={<ReferencesBrokerIndex />} />
      <Route path="/references/:application/create" element={<ReferencesBrokerAdd />} />
      <Route path="/references/:application/:reference/edit" element={<ReferencesBrokerEdit />} />
    </Routes>
  );
};
