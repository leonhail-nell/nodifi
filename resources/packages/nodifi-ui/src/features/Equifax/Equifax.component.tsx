import {
  EquifaxApplyReportPage,
  EquifaxCommercialApplyReportPage,
  EquifaxNewApplyReportPage,
  EquifaxNewCommercialApplyReportPage,
  EquifaxNewPPSRReportPage,
  EquifaxNewScoreSeekerPage,
  EquifaxPPSRDetailsPage,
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
          <Route path=":id/edit" element={<EquifaxNewScoreSeekerPage />} />
        </Route>
        <Route path="apply">
          <Route index element={<EquifaxNewApplyReportPage />} />
          <Route path=":id" element={<EquifaxApplyReportPage />} />
          <Route path=":id/edit" element={<EquifaxNewApplyReportPage />} />
        </Route>
        <Route path="commercial-apply">
          <Route index element={<EquifaxNewCommercialApplyReportPage />} />
          <Route path=":id" element={<EquifaxCommercialApplyReportPage />} />
          <Route path=":id/edit" element={<EquifaxNewCommercialApplyReportPage />} />
        </Route>
        <Route path="ppsr">
          <Route index element={<EquifaxNewPPSRReportPage />} />
          <Route path=":id" element={<EquifaxPPSRDetailsPage />} />
          <Route path=":id/edit" element={<EquifaxNewPPSRReportPage />} />
        </Route>
      </Route>
    </Routes>
  );
};
