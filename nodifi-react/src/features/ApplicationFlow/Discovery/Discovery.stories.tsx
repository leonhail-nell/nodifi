import { useRouter } from '@/hooks';
import { roleTree, structure } from '@/pages/CommercialLending/Discovery/mockStructure.fixtures';
import { useHttpClientContext } from '@/providers';
import { discoveryRoutes } from '@/routes';
import { HttpClientInterface } from '@/utils';
import type { StoryObj } from '@storybook/react';
import { HttpResponse, http } from 'msw';
import { RouteObject, RouterProvider } from 'react-router-dom';
import { businessEntity } from './fixtues';
import { addresses } from './fixtues/adresses';
import { people } from './fixtues/people';
import { peopleAddress } from './fixtues/peopleAddress';
import { personDetails } from './fixtues/personDetails';
import { personNode } from './fixtues/personNode';

const AppId = 'cfd91ebf-c787-307b-adde-f460fea7c5f2';
const Structure = '161600741484507136';
const PrimaryBorrowerNode = '161600741484507136';

const routes = (client: HttpClientInterface): RouteObject[] => [
  {
    path: '/v2/applications/:application',
    children: discoveryRoutes(client),
  },
];

const meta = {
  title: 'Application Steps/Commercial Lending/Discovery',
  component: <></>,
  design: {
    type: 'figma',
    url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?type=design&node-id=9443-95519&mode=design&t=b7tmMjgSJt4Yexkk-0',
  },
  parameters: {
    layout: 'fullHeight',
  },
  tags: ['features', 'enquiry', 'autodocs'],
};

type Story = StoryObj;

export default meta;

export const RoleTreeIndex: Story = {
  decorators: [
    () => {
      const { client } = useHttpClientContext();
      const router = useRouter(routes(client), [`/v2/applications/${AppId}/discovery`], true);

      return <RouterProvider router={router} />;
    },
  ],
  parameters: {
    mocks: [
      http.get(`/applications/${AppId}/forms/role-tree`, async () => {
        return HttpResponse.json(roleTree);
      }),
      http.get(`/applications/${AppId}/forms/role-tree/${Structure}`, async () => {
        return HttpResponse.json(structure);
      }),
      http.get(`/applications/${AppId}/forms/businesses/161600741471924224`, async () => {
        return HttpResponse.json(businessEntity);
      }),
    ],
  },
};

export const RoleTreeBusinessNode: Story = {
  decorators: [
    () => {
      const { client } = useHttpClientContext();
      const router = useRouter(
        routes(client),
        [`/v2/applications/${AppId}/discovery/role-tree/${Structure}/${PrimaryBorrowerNode}/details`],
        true
      );

      return <RouterProvider router={router} />;
    },
  ],
  parameters: {
    mocks: [
      http.get(`/applications/${AppId}/forms/role-tree`, async () => {
        return HttpResponse.json(roleTree);
      }),
      http.get(`/applications/${AppId}/forms/role-tree/${Structure}`, async () => {
        return HttpResponse.json(structure);
      }),
      http.get(`/applications/${AppId}/forms/businesses/161600741471924224`, async () => {
        return HttpResponse.json(businessEntity);
      }),
    ],
  },
};

export const RoleTreePersonNode: Story = {
  decorators: [
    () => {
      const { client } = useHttpClientContext();
      const router = useRouter(
        routes(client),
        [`/v2/applications/${AppId}/discovery/role-tree/${Structure}/161600741576781824/details`],
        true
      );

      return <RouterProvider router={router} />;
    },
  ],
  parameters: {
    mocks: [
      http.get(`/applications/${AppId}/forms/role-tree`, async () => {
        return HttpResponse.json(roleTree);
      }),
      http.get(`/applications/${AppId}/forms/role-tree/161600741576781824`, async () => {
        return HttpResponse.json(personNode);
      }),
      http.get(`/applications/${AppId}/forms/people/addresses`, async () => {
        return HttpResponse.json(addresses);
      }),
      http.get(`/applications/${AppId}/forms/people`, async () => {
        return HttpResponse.json(people);
      }),
      http.get(`/applications/${AppId}/forms/people/161600741560004608`, async () => {
        return HttpResponse.json(personDetails);
      }),
      http.get(`/applications/${AppId}/forms/people/161600741560004608/addresses`, async () => {
        return HttpResponse.json(peopleAddress);
      }),
      http.get('/applications/cfd91ebf-c787-307b-adde-f460fea7c5f2/forms/role-tree/161600741576781824', async () => {
        return HttpResponse.json(businessEntity);
      }),
    ],
  },
};

export const ConsolidatedGroupOverview: Story = {
  decorators: [
    () => {
      const { client } = useHttpClientContext();
      const router = useRouter(
        routes(client),
        [`/v2/applications/${AppId}/discovery/role-tree/consolidated-group`],
        true
      );

      return <RouterProvider router={router} />;
    },
  ],
  parameters: {
    mocks: [
      http.get(`/applications/${AppId}/forms/role-tree`, async () => {
        return HttpResponse.json(roleTree);
      }),
    ],
  },
};

export const FinancialAnalysis: Story = {
  decorators: [
    () => {
      const { client } = useHttpClientContext();
      const router = useRouter(routes(client), [`/v2/applications/${AppId}/discovery/financial-analysis`], true);

      return <RouterProvider router={router} />;
    },
  ],
  parameters: {
    mocks: [
      http.get(`applications/${AppId}/forms/financial-analysis`, async () => {
        return HttpResponse.json([]);
      }),
    ],
  },
};
