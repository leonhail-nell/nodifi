import { useMatch } from 'react-router';

export const useDiscoveryLayoutRoute = () => {
  const isNodeDetailsRoute = useMatch(
    '/v2/applications/:application/commercial/discovery/role-tree/:structure/:node/details/*'
  );
  const isCreateBusinessRoute = useMatch(
    '/v2/applications/:application/commercial/discovery/role-tree/:structure/:node/business/create'
  );
  const isCreatePersonRoute = useMatch(
    '/v2/applications/:application/commercial/discovery/role-tree/:structure/:node/person/create'
  );
  const isFinancialAnalysisRoute = useMatch(
    '/v2/applications/:application/commercial/discovery/role-tree/:structure/:node/financial-analysis/*'
  );
  const isFinancialDataRoute = useMatch(
    '/v2/applications/:application/commercial/discovery/role-tree/:structure/:node/financial-data'
  );
  const isConsolidatedGroupRoute = useMatch(
    '/v2/applications/:application/commercial/discovery/role-tree/consolidated-group/:subpath/*'
  );
  const isIncomeRoute = useMatch(
    '/v2/applications/:application/commercial/discovery/role-tree/:structure/:node/income/*'
  );
  const isAssetsAndLiabilitiesRoute = useMatch(
    '/v2/applications/:application/commercial/discovery/role-tree/:structure/:node/assets-and-liabilities/*'
  );
  const isExpensesRoute = useMatch(
    '/v2/applications/:application/commercial/discovery/role-tree/:structure/:node/expenses/*'
  );

  const isPersonBusinessDetailsRoute = useMatch(
    '/v2/applications/:application/commercial/discovery/role-tree/:structure/:node/business-details'
  );

  const isRoute =
    isNodeDetailsRoute ||
    isCreateBusinessRoute ||
    isCreatePersonRoute ||
    isFinancialAnalysisRoute ||
    isFinancialDataRoute ||
    isConsolidatedGroupRoute ||
    isIncomeRoute ||
    isAssetsAndLiabilitiesRoute ||
    isExpensesRoute ||
    isPersonBusinessDetailsRoute;

  return { isRoute };
};
