import { RouteObject } from 'react-router-dom';
import { ApplicationErrorBoundary } from '../components';
import {
  AddAssetsAndLiabilities,
  AddIncome,
  AddPersonConsumer,
  AssetsAndLiabilitiesIndex,
  AssetsAndLiabilitiesLayout,
  AssetsAndLiabilitiesOverview,
  CommercialAssetExpensesIndex,
  CommercialAssetExpensesWizard,
  CommercialAssetIncomesIndex,
  EditAssetsAndLiabilities,
  EditIncome,
  EntityStructureSelectEntity,
  ExpensesIndex,
  ExpensesWizard,
  GuarantorRoleTreeAddBusiness,
  GuarantorRoleTreeAddPerson,
  GuarantorRoleTreeLayout,
  IncomeIndex,
  IncomeLayout,
  NoGuarantor,
  PeopleIndex,
  PeopleLayout,
  PreferencesConsumerWizard,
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
import { AssetsAndLiabilitiesLoader } from './loaders/AssetsAndLiabilitiesLoader.loader';
import { BusinessIncomeLoader } from './loaders/BusinessIncomeLoader.loader';
import { GuarantorLoader } from './loaders/GuarantorLoader.loader';
import { IncomeLoader } from './loaders/IncomeLoader.loader';
import { IndividualApplicationLoader } from './loaders/IndividualApplicationLoader.loader';
import { NodeLoader } from './loaders/NodeLoader.loader';
import { PeopleLoader } from './loaders/PeopleLoader.loader';

export const individualApplicationRoutes = (): RouteObject[] => {
  return [
    {
      path: 'individual',
      errorElement: <ApplicationErrorBoundary />,
      children: [
        {
          index: true,
          element: <IndividualApplicationLoader />,
        },
        {
          path: 'preferences-and-priorities',
          element: <PreferencesConsumerWizard />,
        },
        {
          id: 'people',
          path: 'people',
          children: [
            {
              index: true,
              element: <PeopleLoader />,
            },
            {
              path: ':person',
              element: <PeopleLayout />,
              children: [
                {
                  index: true,
                  element: <PeopleIndex />,
                },
              ],
            },
            {
              path: 'create',
              element: <AddPersonConsumer />,
            },
          ],
        },
        {
          path: 'income',
          children: [
            {
              index: true,
              element: <IncomeLoader />,
            },
            {
              path: ':person',
              children: [
                {
                  element: <IncomeLayout />,
                  children: [
                    {
                      index: true,
                      element: (
                        <IncomeIndex
                          nextButtonProps={{ to: '../../assets-and-liabilities' }}
                          backButtonProps={{ to: '../../people' }}
                        />
                      ),
                    },
                  ],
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
          id: 'assetsAndLiabilities',
          path: 'assets-and-liabilities',
          children: [
            {
              index: true,
              element: <AssetsAndLiabilitiesLoader />,
            },
            {
              element: <AssetsAndLiabilitiesLayout />,
              children: [
                {
                  path: 'household',
                  element: <AssetsAndLiabilitiesIndex household />,
                },
                {
                  path: ':person',
                  element: <AssetsAndLiabilitiesIndex />,
                },
              ],
            },
            {
              path: 'household',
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
            {
              path: ':person',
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
              element: (
                <ExpensesIndex
                  nextButtonProps={{ to: '../references' }}
                  backButtonProps={{ to: '../assets-and-liabilities' }}
                />
              ),
            },
            {
              path: 'edit',
              element: <ExpensesWizard />,
            },
          ],
        },
        {
          path: 'references',
          children: [
            {
              index: true,
              element: (
                <ReferencesBrokerIndex
                  backButtonProps={{ to: '../expenses' }}
                  nextButtonProps={{ to: '../guarantor' }}
                />
              ),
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
        {
          path: 'guarantor',
          children: [
            {
              index: true,
              element: <GuarantorLoader />,
            },
            {
              path: 'role-tree',
              element: <GuarantorRoleTreeLayout />,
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
                  element: (
                    <EntityStructureSelectEntity
                      title={'Add Guarantor'}
                      backButtonProps={{ to: '../', label: 'Entity Structure' }}
                    />
                  ),
                },
                {
                  path: 'business',
                  element: <GuarantorRoleTreeAddBusiness backButtonProps={{ to: '../', label: 'Add Entity' }} />,
                },
                {
                  path: 'individual',
                  element: <GuarantorRoleTreeAddPerson backButtonProps={{ to: '../', label: 'Add Entity' }} />,
                },
              ],
            },
            {
              path: 'no-guarantor',
              element: <NoGuarantor />,
            },
          ],
        },
      ],
    },
  ];
};
