import {
  BrokerHubAssetFinancePage,
  BrokerHubBrokerResourcesPage,
  BrokerHubCommercialFinanceIndustryPage,
  BrokerHubCommercialFinancePage,
  BrokerHubLenderResourcesPage,
  BrokerHubLenderResourcesSinglePage,
  BrokerHubPage,
} from '@/pages/BrokerHub';
import { BrokerHubProvider } from '@/providers';
import { ReactElement } from 'react';
import { Route, Routes } from 'react-router-dom';

export const BrokerHub = (): ReactElement => {
  return (
    <BrokerHubProvider>
      <Routes>
        <Route path="/broker-hub" element={<BrokerHubPage />} />
        <Route path="/broker-hub/lmg-asset-finance-knowledge" element={<BrokerHubAssetFinancePage />} />
        <Route path="/broker-hub/lmg-commercial-finance-knowledge" element={<BrokerHubCommercialFinancePage />} />
        <Route
          path="/broker-hub/lmg-commercial-finance-knowledge/lmg-commercial-finance-industry"
          element={<BrokerHubCommercialFinanceIndustryPage />}
        />
        <Route
          path="/broker-hub/lmg-commercial-finance-knowledge/lmg-commercial-finance-industry/:industry"
          element={<BrokerHubCommercialFinanceIndustryPage />}
        />
        <Route path="/broker-hub/lender-resources" element={<BrokerHubLenderResourcesPage />} />
        <Route path="/broker-hub/lender-resources/:lender" element={<BrokerHubLenderResourcesSinglePage />} />
        <Route path="/broker-hub/broker-resources" element={<BrokerHubBrokerResourcesPage />} />
      </Routes>
    </BrokerHubProvider>
  );
};
