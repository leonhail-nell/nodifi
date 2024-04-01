import {
  EquifaxApplyReportPage,
  EquifaxNewApplyReportPage,
  EquifaxNewScoreSeekerPage,
  EquifaxPage,
  EquifaxScoreSeekerReportPage,
} from '@/pages/Equifax';
import { ReactElement } from 'react';
import { Route, Routes } from 'react-router-dom';

export const Equifax = (): ReactElement => {
  return (
    <Routes>
      <Route path="/equifax">
        <Route index element={<EquifaxPage />} />
        <Route path="score-seeker">
          <Route index element={<EquifaxNewScoreSeekerPage />} />
          <Route path=":id" element={<EquifaxScoreSeekerReportPage />} />
        </Route>
        <Route path="apply">
          <Route index element={<EquifaxNewApplyReportPage />} />
          <Route path=":id" element={<EquifaxApplyReportPage />} />
        </Route>
      </Route>
    </Routes>
  );
};
