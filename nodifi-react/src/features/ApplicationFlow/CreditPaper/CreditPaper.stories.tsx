import { useRouter } from '@/hooks';
import { useHttpClientContext } from '@/providers';
import { creditPaperRoutes } from '@/routes/creditPaper.routes';
import { HttpClientInterface } from '@/utils';
import type { StoryObj } from '@storybook/react';
import { RouteObject, RouterProvider } from 'react-router-dom';

const AppId = 'cfd91ebf-c787-307b-adde-f460fea7c5f2';

const routes = (client: HttpClientInterface): RouteObject[] => [
  {
    path: '/v2/applications/:application',
    children: creditPaperRoutes(client),
  },
];

const meta = {
  title: 'Application Steps/Commercial Lending/Credit Papers',
  component: <></>,
  design: {
    type: 'figma',
    url: '',
  },
  parameters: {
    layout: 'fullHeight',
  },
  tags: ['features', 'enquiry', 'autodocs'],
};

type Story = StoryObj;

export default meta;

export const CreditPaperIndex: Story = {
  decorators: [
    () => {
      const { client } = useHttpClientContext();
      const router = useRouter(routes(client), [`/v2/applications/${AppId}/credit-papers`], true);

      return <RouterProvider router={router} />;
    },
  ],
  parameters: {
    mocks: [],
  },
};
