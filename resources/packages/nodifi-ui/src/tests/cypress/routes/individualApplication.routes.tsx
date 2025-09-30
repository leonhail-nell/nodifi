import { RouteObject } from 'react-router-dom';
import { ApplicationErrorBoundary } from '../../../components';
import AssetsAndLiabilitiesOverview from '../pages/CommercialAsset/AssetsAndLiabilities/AssetsAndLiabilitiesOverview.page';
import EntityStructureSelectEntity from '../pages/CommercialAsset/EntityStructure/EntityStructureSelectEntity.page';
import CommercialAssetExpensesIndex from '../pages/CommercialAsset/Expenses/CommercialAssetExpensesIndex.page';
import CommercialAssetExpensesWizard from '../pages/CommercialAsset/Expenses/CommercialAssetExpensesWizard.page';
import CommercialAssetIncomesIndex from '../pages/CommercialAsset/Incomes/CommercialAssetIncomesIndex.page';
import { RoleTreeIndex } from '../pages/CommercialLending/Discovery/RoleTreeIndex.page';
import { AddAssetsAndLiabilities } from '../pages/ConsumerAsset/AssetsAndLiabilities/AddAssetsAndLiabilities.page';
import { AssetsAndLiabilitiesIndex } from '../pages/ConsumerAsset/AssetsAndLiabilities/AssetsAndLiabilitiesIndex.page';
import { AssetsAndLiabilitiesLayout } from '../pages/ConsumerAsset/AssetsAndLiabilities/AssetsAndLiabilitiesLayout.page';
import { EditAssetsAndLiabilities } from '../pages/ConsumerAsset/AssetsAndLiabilities/EditAssetsAndLiabilities.page';
import { ExpensesIndex } from '../pages/ConsumerAsset/Expenses/ExpensesIndex.page';
import { ExpensesWizard } from '../pages/ConsumerAsset/Expenses/ExpensesWizard.page';
import { GuarantorRoleTreeAddBusiness } from '../pages/ConsumerAsset/Guarantor/GuarantorRoleTreeAddBusiness.page';
import { GuarantorRoleTreeAddPerson } from '../pages/ConsumerAsset/Guarantor/GuarantorRoleTreeAddPerson.page';
import { GuarantorRoleTreeLayout } from '../pages/ConsumerAsset/Guarantor/GuarantorRoleTreeLayout.page';
import { NoGuarantor } from '../pages/ConsumerAsset/Guarantor/NoGuarantor.page';
import { AddIncome } from '../pages/ConsumerAsset/Income/AddIncome.page';
import { EditIncome } from '../pages/ConsumerAsset/Income/EditIncome.page';
import { IncomeIndex } from '../pages/ConsumerAsset/Income/IncomeIndex.page';
import { IncomeLayout } from '../pages/ConsumerAsset/Income/IncomeLayout.page';
import { AddPersonConsumer } from '../pages/ConsumerAsset/People/AddPersonConsumer.page';
import { PeopleIndex } from '../pages/ConsumerAsset/People/PeopleIndex.page';
import { PeopleLayout } from '../pages/ConsumerAsset/People/PeopleLayout.page';
import { PreferencesConsumerWizard } from '../pages/ConsumerAsset/Preferences/PreferencesConsumerWizard.page';
import { ReferencesBrokerAdd } from '../pages/ConsumerAsset/References/ReferencesBrokerAdd.page';
import { ReferencesBrokerEdit } from '../pages/ConsumerAsset/References/ReferencesBrokerEdit.page';
import { ReferencesBrokerIndex } from '../pages/ConsumerAsset/References/ReferencesBrokerIndex.page';
import RoleTreeAddBusiness from '../pages/RoleTree/RoleTreeAddBusiness.page';
import RoleTreeAddPerson from '../pages/RoleTree/RoleTreeAddPerson.page';
import RoleTreeEditBusinessDetails from '../pages/RoleTree/RoleTreeEditBusinessDetails.page';
import RoleTreeEditPersonDetails from '../pages/RoleTree/RoleTreeEditPersonDetails.page';
import { AssetsAndLiabilitiesLoader } from './loaders/AssetsAndLiabilitiesLoader.loader';
import { BusinessIncomeLoader } from './loaders/BusinessIncomeLoader.loader';
import { GuarantorLoader } from './loaders/GuarantorLoader.loader';
import { IncomeLoader } from './loaders/IncomeLoader.loader';
import { IndividualApplicationLoader } from './loaders/IndividualApplicationLoader.loader';
import { NodeLoader } from './loaders/NodeLoader.loader';
import { PeopleLoader } from './loaders/PeopleLoader.loader';
import RoleTreeEditDetailsLoader from './loaders/RoleTreeEditDetails.loader';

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
