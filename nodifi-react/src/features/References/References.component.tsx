import { ReferencesBrokerAdd, ReferencesBrokerIndex } from '@/pages';
import { Route, Routes } from 'react-router-dom';

export const References = () => {
  return (
    <Routes>
      <Route path="/references/:application" element={<ReferencesBrokerIndex />} />
      <Route path="/references/:application/create" element={<ReferencesBrokerAdd />} />
    </Routes>
  );
};
