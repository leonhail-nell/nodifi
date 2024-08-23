import { ApplicationErrorBoundary } from '@/components';
import {
  AddPrimaryBorrower,
  EntityStructure,
  RoleTreeAddBusiness,
  RoleTreeAddPerson,
  RoleTreeEditDetails,
} from '@/pages';
import { Navigate, RouteObject } from 'react-router-dom';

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
                      element: <>income loader</>,
                    },
                    {
                      path: ':person',
                      children: [
                        {
                          element: <>income layout</>,
                          children: [
                            {
                              index: true,
                              element: <>income index</>,
                            },
                          ],
                        },
                        {
                          path: 'create',
                          children: [
                            {
                              index: true,
                              element: <>add income</>,
                            },
                          ],
                        },
                        {
                          path: 'employment',
                          children: [
                            {
                              path: 'create',
                              element: <>add employment</>,
                            },
                            {
                              path: ':income',
                              element: <>edit employment</>,
                            },
                          ],
                        },
                        {
                          path: ':income',
                          children: [
                            {
                              index: true,
                              element: <>edit income</>,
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
                      element: <>assets and liabilities loader</>,
                    },
                    {
                      path: 'create',
                      element: <>create</>,
                    },
                    {
                      path: ':asset',
                      children: [
                        {
                          path: ':kind',
                          children: [
                            {
                              path: 'edit',
                              element: <>edit</>,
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
                      element: <>expenses index</>,
                    },
                    {
                      path: 'edit',
                      element: <>expenses wizard / edit</>,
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
              element: <>references index</>,
            },
            {
              path: 'create',
              element: <>references create</>,
            },
            {
              path: ':reference',
              element: <>references edit</>,
            },
          ],
        },
      ],
    },
  ];
};
