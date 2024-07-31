import {
  AbnLookupFeature,
  BASCalculator,
  Equifax,
  GlassGuideFeature,
  PropertyDevelopmentFundingWorksheet,
  ServiceabilityCalculator,
  StatementOfPosition,
  WeightedAverageLeaseExpiry,
  YTDPayCalculator,
} from '@/features/';
import { useFeatureAccess } from '@/hooks';
import { NodifiToolsPage } from '@/pages/NodifiTools';
import { ReactElement } from 'react';
import { Route, Routes } from 'react-router-dom';

export const NodifiTools = (): ReactElement => {
  const { isAccessible } = useFeatureAccess();
  return (
    <>
      <Routes>
        <Route path="/tools" element={<NodifiToolsPage />} />
        <Route path="/glass-guide" element={<GlassGuideFeature />} />
        <Route path="/abr/search/abn" element={<AbnLookupFeature />} />

        {isAccessible('serviceabilityCalculator') ? (
          <Route path="/servicing-calculator" element={<ServiceabilityCalculator />} />
        ) : null}

        <Route path="/ytd-calculator" element={<YTDPayCalculator />} />
        <Route path="/property-development-funding-worksheet" element={<PropertyDevelopmentFundingWorksheet />} />
        <Route path="/weighted-average-lease-expiry" element={<WeightedAverageLeaseExpiry />} />
        <Route path="/statement-of-position" element={<StatementOfPosition />} />
        <Route path="/bas-calculator" element={<BASCalculator />} />
      </Routes>

      <Equifax />
    </>
  );
};
