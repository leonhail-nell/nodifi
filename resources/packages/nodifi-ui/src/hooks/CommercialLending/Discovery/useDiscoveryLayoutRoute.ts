import { useMatch } from 'react-router';

export const useDiscoveryLayoutRoute = () => {
  const isNodeDetailsRoute = useMatch(
    '/applications/:application/commercial/discovery/role-tree/:structure/:node/details/*'
  );
  const isCreateBusinessRoute = useMatch(
    '/applications/:application/commercial/discovery/role-tree/:structure/:node/business/create'
  );
  const isCreatePersonRoute = useMatch(
    '/applications/:application/commercial/discovery/role-tree/:structure/:node/person/create'
  );
  const isFinancialAnalysisRoute = useMatch(
    '/applications/:application/commercial/discovery/role-tree/:structure/:node/financial-analysis/*'
  );
  const isFinancialDataRoute = useMatch(
    '/applications/:application/commercial/discovery/role-tree/:structure/:node/financial-data'
  );
  const isFinancialDocumentImportRoute = useMatch(
    '/applications/:application/commercial/discovery/role-tree/:structure/:node/financial-document-import'
  );
  const isConsolidatedGroupRoute = useMatch(
    '/applications/:application/commercial/discovery/role-tree/consolidated-group/:subpath/*'
  );
  const isIncomeRoute = useMatch('/applications/:application/commercial/discovery/role-tree/:structure/:node/income/*');
  const isAssetsAndLiabilitiesRoute = useMatch(
    '/applications/:application/commercial/discovery/role-tree/:structure/:node/assets-and-liabilities/*'
  );
  const isExpensesRoute = useMatch(
    '/applications/:application/commercial/discovery/role-tree/:structure/:node/expenses/*'
  );

  const isPersonBusinessDetailsRoute = useMatch(
    '/applications/:application/commercial/discovery/role-tree/:structure/:node/business-details'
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
    isPersonBusinessDetailsRoute ||
    isFinancialDocumentImportRoute;

  return { isRoute };
};
