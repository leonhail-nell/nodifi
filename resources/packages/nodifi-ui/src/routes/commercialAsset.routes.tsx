import { ApplicationErrorBoundary, PageContainer, PageHeader, PageLoader, PageTitle } from '@/components';
import { useNode } from '@/hooks';
import {
  AddAssetsAndLiabilities,
  AddEmployment,
  AddIncome,
  AddPrimaryBorrower,
  AssetsAndLiabilitiesOverview,
  EditAssetsAndLiabilities,
  EditBusinessIncome,
  EditEmployment,
  EditIncome,
  EntityStructure,
  ExpensesIndex,
  ExpensesWizard,
  IncomeIndex,
  ReferencesBrokerAdd,
  ReferencesBrokerEdit,
  ReferencesBrokerIndex,
  RoleTreeAddBusiness,
  RoleTreeAddPerson,
  RoleTreeEditDetails,
} from '@/pages';
import { NodifiEnumKindsPerson } from '@/types/enums';
import { Stack } from '@mui/material';
import { Navigate, RouteObject, useParams } from 'react-router-dom';

const IncomeLoader = () => {
  const { application, node: nodeId } = useParams();
  const node = useNode(application, nodeId, { useErrorBoundary: true });

  if (node.isFetching) return <PageLoader isLoading />;

  return node.data?.entity.kind.id === NodifiEnumKindsPerson.Individual ? (
    <Navigate to={`./${node.data.entity.id}`} />
  ) : (
    <EditBusinessIncome />
  );
};

type CommercialAssetIncomeIndexProps = {
  backButtonProps: {
    to: string;
    label?: string;
  };
  nextButtonProps: {
    to: string;
    label?: string;
  };
};

const CommercialAssetIncomeIndex = ({ nextButtonProps, backButtonProps }: CommercialAssetIncomeIndexProps) => {
  return (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageHeader paddingX={{ xs: 2, sm: 0 }}>
        <PageTitle title="Income" />
      </PageHeader>

      <Stack height={'auto'} flexGrow={1} spacing={3}>
        <IncomeIndex nextButtonProps={nextButtonProps} backButtonProps={backButtonProps} />
      </Stack>
    </PageContainer>
  );
};

export const commercialAssetRoutes = (): RouteObject[] => {
  return [
    {
      path: 'commercial-asset',
      errorElement: <ApplicationErrorBoundary />,
      children: [
        {
          index: true,
          element: <Navigate to={'./add-primary-borrower'} />,
        },
        {
          path: 'add-primary-borrower',
          element: <AddPrimaryBorrower />,
        },
        {
          path: 'entity-structure',
          children: [
            {
              index: true,
              element: <EntityStructure />,
            },
            {
              path: 'business/create',
              element: <>add business</>,
            },
            {
              path: 'person/create',
              element: <>add business</>,
            },
            {
              path: ':node',
              children: [
                {
                  path: 'person',
                  children: [
                    {
                      path: 'create',
                      element: <RoleTreeAddPerson backButtonProps={{ to: '../../../', label: 'Entity Structure' }} />,
                    },
                  ],
                },
                {
                  path: 'business',
                  children: [
                    {
                      path: 'create',
                      element: <RoleTreeAddBusiness backButtonProps={{ to: '../../../', label: 'Entity Structure' }} />,
                    },
                  ],
                },
                {
                  path: 'details',
                  element: <RoleTreeEditDetails />,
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
                          index: true,
                          element: (
                            <CommercialAssetIncomeIndex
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
                              element: <AddEmployment />,
                            },
                            {
                              path: ':income',
                              element: <EditEmployment />,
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
                          element: <AddAssetsAndLiabilities commercialAsset backButtonProps={{ to: '../../' }} />,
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
                                      commercialAsset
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
                        <ExpensesIndex
                          nextButtonProps={{ to: '../relationships' }}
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
                  path: 'relationships',
                  element: <>relationships</>,
                },
              ],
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
