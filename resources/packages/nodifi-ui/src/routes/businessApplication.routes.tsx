import { Navigate, RouteObject } from 'react-router-dom';
import { ApplicationErrorBoundary, ErrorBoundary } from '../components';
import {
  AddAssetsAndLiabilities,
  AddIncome,
  AddPrimaryBorrower,
  AddSpv,
  AssetsAndLiabilitiesOverview,
  CommercialAssetExpensesIndex,
  CommercialAssetExpensesWizard,
  CommercialAssetIncomesIndex,
  EditAssetsAndLiabilities,
  EditIncome,
  EntityStructureAddIndividualSpv,
  EntityStructureRoleTreeLayout,
  EntityStructureSelectEntity,
  ReferencesBrokerAdd,
  ReferencesBrokerEdit,
  ReferencesBrokerIndex,
  RoleTreeAddBusiness,
  RoleTreeAddPerson,
  RoleTreeEditBusinessDetails,
  RoleTreeEditDetailsLoader,
  RoleTreeEditPersonDetails,
  RoleTreeIndex,
} from '../pages';
import { BusinessIncomeLoader } from './loaders/BusinessIncomeLoader.loader';
import { EntityStructureLoader } from './loaders/EntityStructureLoader.loader';
import { NodeLoader } from './loaders/NodeLoader.loader';

export const businessApplicationRoutes = (): RouteObject[] => {
  return [
    {
      path: 'business',
      errorElement: <ApplicationErrorBoundary />,
      children: [
        {
          index: true,
          element: <Navigate to={'./entity-structure/add-primary-borrower'} />,
        },
        {
          path: 'entity-structure',
          errorElement: <ErrorBoundary />,
          children: [
            {
              index: true,
              element: <EntityStructureLoader />,
            },
            {
              path: 'role-tree',
              element: <EntityStructureRoleTreeLayout />,
              children: [
                {
                  path: ':structure',
                  children: [
                    {
                      index: true,
                      element: <RoleTreeIndex />,
                    },
                    {
                      path: ':node',
                      element: <NodeLoader />,
                      children: [
                        {
                          path: 'person',
                          children: [
                            {
                              path: 'create',
                              element: <RoleTreeAddPerson />,
                            },
                          ],
                        },
                        {
                          path: 'business',
                          children: [
                            {
                              path: 'create',
                              element: <RoleTreeAddBusiness />,
                            },
                          ],
                        },
                        {
                          path: 'details',
                          children: [
                            {
                              index: true,
                              element: <RoleTreeEditDetailsLoader />,
                            },
                            {
                              path: 'person',
                              element: <RoleTreeEditPersonDetails />,
                            },
                            {
                              path: 'business',
                              element: <RoleTreeEditBusinessDetails />,
                            },
                          ],
                        },
                        {
                          path: 'income',
                          children: [
                            {
                              index: true,
                              element: <BusinessIncomeLoader />,
                            },
                            {
                              path: ':person',
                              children: [
                                {
                                  index: true,
                                  element: <CommercialAssetIncomesIndex />,
                                },
                                {
                                  path: 'create',
                                  children: [
                                    {
                                      index: true,
                                      element: <AddIncome />,
                                    },
                                  ],
                                },
                                {
                                  path: 'employment',
                                  children: [
                                    {
                                      path: 'create',
                                      element: <AddIncome />,
                                    },
                                    {
                                      path: ':income',
                                      element: <EditIncome />,
                                    },
                                  ],
                                },
                                {
                                  path: ':income',
                                  children: [
                                    {
                                      index: true,
                                      element: <EditIncome />,
                                    },
                                  ],
                                },
                              ],
                            },
                          ],
                        },
                        {
                          path: 'assets-and-liabilities',
                          children: [
                            {
                              index: true,
                              element: <AssetsAndLiabilitiesOverview />,
                            },
                            {
                              path: ':node',
                              children: [
                                {
                                  path: 'create',
                                  element: <AddAssetsAndLiabilities />,
                                },
                                {
                                  path: ':asset',
                                  children: [
                                    {
                                      path: ':kind',
                                      children: [
                                        {
                                          path: 'edit',
                                          element: <EditAssetsAndLiabilities />,
                                        },
                                      ],
                                    },
                                  ],
                                },
                              ],
                            },
                          ],
                        },
                        {
                          path: 'expenses',
                          children: [
                            {
                              index: true,
                              element: <CommercialAssetExpensesIndex />,
                            },
                            {
                              path: 'edit',
                              element: <CommercialAssetExpensesWizard />,
                            },
                          ],
                        },
                        {
                          path: 'relationships',
                          element: <>relationships</>,
                        },
                      ],
                    },
                  ],
                },
              ],
            },
            {
              path: 'create',
              children: [
                {
                  index: true,
                  element: <EntityStructureSelectEntity backButtonProps={{ to: '../', label: 'Entity Structure' }} />,
                },
                {
                  path: 'business',
                  element: <AddSpv />,
                },
                {
                  path: 'individual',
                  element: <EntityStructureAddIndividualSpv backButtonProps={{ label: 'Add Entity' }} />,
                },
              ],
            },
            {
              path: 'add-primary-borrower',
              element: <AddPrimaryBorrower />,
            },
          ],
        },
        {
          path: 'references',
          children: [
            {
              index: true,
              element: <ReferencesBrokerIndex backButtonProps={{ to: '../entity-structure' }} />,
            },
            {
              path: 'create',
              element: <ReferencesBrokerAdd />,
            },
            {
              path: ':reference',
              element: <ReferencesBrokerEdit />,
            },
          ],
        },
      ],
    },
  ];
};
