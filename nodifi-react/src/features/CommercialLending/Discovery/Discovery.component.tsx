import { AddBusiness, AddPerson, AddSpv, DiscoveryIndex, RoleTree } from '@/pages';
import { ReactElement } from 'react';
import { Route, Routes } from 'react-router-dom';

export const Discovery = (): ReactElement => {
  return (
    <Routes>
      <Route path={'/application'}>
        <Route path={':application'}>
          <Route path={'discovery'}>
            <Route index element={<DiscoveryIndex />} />

            <Route path={'spv/create'} element={<AddSpv />} />
            <Route path={'consolidated-group'} element={<RoleTree />} />
            <Route path={':structure'} element={<RoleTree />} />
            <Route path={':structure/:node/business/create'} element={<AddBusiness />} />
            <Route path={':structure/:node/person/create'} element={<AddPerson />} />
          </Route>
        </Route>
      </Route>
    </Routes>
  );
};
