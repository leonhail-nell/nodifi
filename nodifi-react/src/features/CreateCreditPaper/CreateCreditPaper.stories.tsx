import { useRouter } from '@/hooks';
import { CreateCreditPaper } from '@/pages';
import { useHttpClientContext } from '@/providers';
import { applicationRoutes } from '@/routes';
import { HttpClientInterface } from '@/utils';
import type { StoryObj } from '@storybook/react';
import { HttpResponse, http } from 'msw';
import { RouteObject, RouterProvider } from 'react-router-dom';
import {
  AccessibleGroupsData,
  AccessibleUsersData,
  ApplicationData,
  CurrentUserData,
} from './CreateCreditPaper.fixtures';

const routes = (client: HttpClientInterface): RouteObject[] => [
  {
    path: '/credit-paper/create',
    element: <CreateCreditPaper />,
  },
  ...applicationRoutes(client),
];

const meta = {
  title: 'Features/Create Credit Paper/Create Credit Paper',
  decorators: [
    () => {
      const { client } = useHttpClientContext();
      const router = useRouter(routes(client), ['/credit-paper/create'], true);

      return <RouterProvider router={router} />;
    },
  ],
  parameters: {
    design: {
      type: 'figma',
      url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?type=design&node-id=21045-97547&mode=design&t=GNjDIgrRXAoXjyck-0',
    },
  },
  tags: ['autodocs', 'features', 'NewCreditPaper'],
};

type Story = StoryObj;

export default meta;

export const Default: Story = {
  args: {},
  parameters: {
    mocks: [
      http.get('/users/accessible-users', () => {
        return HttpResponse.json(AccessibleUsersData);
      }),
      http.get('/users/accessible-groups', () => {
        return HttpResponse.json(AccessibleGroupsData);
      }),
      http.get('/users/current-user', () => {
        return HttpResponse.json(CurrentUserData);
      }),
      http.post('/applications', () => {
        return HttpResponse.json(ApplicationData);
      }),
    ],
  },
};

export const AutoCreate: Story = {
  args: {},
  parameters: {
    mocks: [
      http.get('/users/accessible-users', () => {
        return HttpResponse.json([AccessibleUsersData.at(0)]);
      }),
      http.get('/users/accessible-groups', () => {
        return HttpResponse.json([AccessibleGroupsData.at(0)]);
      }),
      http.get('/users/current-user', () => {
        return HttpResponse.json(CurrentUserData);
      }),
      http.post('/applications', () => {
        return HttpResponse.json(ApplicationData);
      }),
      http.get(`/applications/${ApplicationData.guid}/forms/enquiry`, () => {
        return HttpResponse.json({
          keyContacts: [],
          primaryBorrower: null,
          lendersBanking: {
            primaryBank: null,
            otherLenders: [],
            yearsWithPrimaryBank: '',
            financialConduct: null,
            atoConduct: null,
          },
          questionBlock: {
            initialRequirements: '',
            customerBackground: '',
            businessStrategy: '',
            numberOfEmployees: '',
          },
        });
      }),
      http.get(`/applications/${ApplicationData.guid}`, () => {
        return HttpResponse.json(null);
      }),
      http.get('/commercial-lenders', () => {
        return HttpResponse.json([]);
      }),
      http.get(`/applications/${ApplicationData.guid}/forms/enquiry/commercial-entities`, () => {
        return HttpResponse.json([]);
      }),
    ],
  },
};
