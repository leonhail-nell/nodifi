import { Navigate, RouteObject } from 'react-router-dom';
import { ApplicationErrorBoundary, ErrorBoundary } from '../../../components';
import AddPrimaryBorrower from '../pages/CommercialAsset/AddPrimaryBorrower/AddPrimaryBorrower.page';
import AssetsAndLiabilitiesOverview from '../pages/CommercialAsset/AssetsAndLiabilities/AssetsAndLiabilitiesOverview.page';
import EntityStructureAddIndividualSpv from '../pages/CommercialAsset/EntityStructure/EntityStructureAddIndividualSpv.page';
import EntityStructureRoleTreeLayout from '../pages/CommercialAsset/EntityStructure/EntityStructureRoleTreeLayout.page';
import EntityStructureSelectEntity from '../pages/CommercialAsset/EntityStructure/EntityStructureSelectEntity.page';
import CommercialAssetExpensesIndex from '../pages/CommercialAsset/Expenses/CommercialAssetExpensesIndex.page';
import CommercialAssetExpensesWizard from '../pages/CommercialAsset/Expenses/CommercialAssetExpensesWizard.page';
import CommercialAssetIncomesIndex from '../pages/CommercialAsset/Incomes/CommercialAssetIncomesIndex.page';
import { AddSpv } from '../pages/CommercialLending/Discovery/AddSpv.page';
import { RoleTreeIndex } from '../pages/CommercialLending/Discovery/RoleTreeIndex.page';
import { AddAssetsAndLiabilities } from '../pages/ConsumerAsset/AssetsAndLiabilities/AddAssetsAndLiabilities.page';
import { EditAssetsAndLiabilities } from '../pages/ConsumerAsset/AssetsAndLiabilities/EditAssetsAndLiabilities.page';
import { AddIncome } from '../pages/ConsumerAsset/Income/AddIncome.page';
import { EditIncome } from '../pages/ConsumerAsset/Income/EditIncome.page';
import { ReferencesBrokerAdd } from '../pages/ConsumerAsset/References/ReferencesBrokerAdd.page';
import { ReferencesBrokerEdit } from '../pages/ConsumerAsset/References/ReferencesBrokerEdit.page';
import { ReferencesBrokerIndex } from '../pages/ConsumerAsset/References/ReferencesBrokerIndex.page';
import RoleTreeAddBusiness from '../pages/RoleTree/RoleTreeAddBusiness.page';
import RoleTreeAddPerson from '../pages/RoleTree/RoleTreeAddPerson.page';
import RoleTreeEditBusinessDetails from '../pages/RoleTree/RoleTreeEditBusinessDetails.page';
import RoleTreeEditPersonDetails from '../pages/RoleTree/RoleTreeEditPersonDetails.page';
import { BusinessIncomeLoader } from './loaders/BusinessIncomeLoader.loader';
import { EntityStructureLoader } from './loaders/EntityStructureLoader.loader';
import { NodeLoader } from './loaders/NodeLoader.loader';
import RoleTreeEditDetailsLoader from './loaders/RoleTreeEditDetails.loader';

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
