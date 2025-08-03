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
  EntityStructureEditDetails,
  EntityStructureRoleTreeLayout,
  EntityStructureSelectEntity,
  ReferencesBrokerAdd,
  ReferencesBrokerEdit,
  ReferencesBrokerIndex,
  RoleTreeAddBusiness,
  RoleTreeAddPerson,
  RoleTreeIndex,
} from '../pages';
import { BusinessIncomeLoader, EntityStructureLoader, NodeLoader } from './loaders';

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
                              element: (
                                <RoleTreeAddPerson backButtonProps={{ to: '../../../', label: 'Entity Structure' }} />
                              ),
                            },
                          ],
                        },
                        {
                          path: 'business',
                          children: [
                            {
                              path: 'create',
                              element: (
                                <RoleTreeAddBusiness backButtonProps={{ to: '../../../', label: 'Entity Structure' }} />
                              ),
                            },
                          ],
                        },
                        {
                          path: 'details',
                          element: <EntityStructureEditDetails nextButtonProps={{ to: '../income' }} />,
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
                                  element: (
                                    <CommercialAssetIncomesIndex
                                      nextButtonProps={{ to: '../../assets-and-liabilities' }}
                                      backButtonProps={{ to: '../../details' }}
                                    />
                                  ),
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
                                  element: <AddAssetsAndLiabilities isCommercial backButtonProps={{ to: '../../' }} />,
                                },
                                {
                                  path: ':asset',
                                  children: [
                                    {
                                      path: ':kind',
                                      children: [
                                        {
                                          path: 'edit',
                                          element: (
                                            <EditAssetsAndLiabilities
                                              isCommercial
                                              backButtonProps={{ to: '../../../../' }}
                                            />
                                          ),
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
                              element: (
                                <CommercialAssetExpensesIndex backButtonProps={{ to: '../assets-and-liabilities' }} />
                              ),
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
                  element: <AddSpv backButtonProps={{ label: 'Add Entity' }} />,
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
