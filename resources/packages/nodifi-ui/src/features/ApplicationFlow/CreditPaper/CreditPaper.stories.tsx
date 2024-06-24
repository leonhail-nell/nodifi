import { useRouter } from '@/hooks';
import { creditPaperRoutes } from '@/routes/creditPaper.routes';
import type { StoryObj } from '@storybook/react';
import { RouteObject, RouterProvider } from 'react-router-dom';

const AppId = 'cfd91ebf-c787-307b-adde-f460fea7c5f2';

const routes = (): RouteObject[] => [
  {
    path: '/v2/applications/:application',
    children: creditPaperRoutes(),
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
      const router = useRouter(routes(), [`/v2/applications/${AppId}/credit-papers`], true);

      return <RouterProvider router={router} />;
    },
  ],
  parameters: {
    mocks: [],
  },
};
