import { useRouter } from '@/hooks';
import { MyCRMToolsPage } from '@/pages';
import { nodifiToolsRoutes } from '@/routes';
import { UserDataFactory } from '@/utils/Factories';
import type { StoryObj } from '@storybook/react';
import { HttpResponse, http } from 'msw';
import { RouterProvider } from 'react-router-dom';
import { initialData } from '../SimpleKYC/SimpleKYC.fixtures';

const meta = {
  title: 'Features/MyCRM Tools/MyCRM Tools',
  component: MyCRMToolsPage,
  decorators: [],
  tags: ['features', 'myCRMtools', 'autodocs'],
};

type Story = StoryObj<typeof MyCRMToolsPage>;

export default meta;

export const MyCRMToolsLanding: Story = {
  args: {},
  decorators: [
    () => {
      window.sessionStorage.removeItem('embed');
      const router = useRouter(nodifiToolsRoutes(), ['/tools'], true);

      return <RouterProvider router={router} />;
    },
  ],
  parameters: {
    design: {
      type: 'figma',
      url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?node-id=5828%3A43014&mode=dev',
    },
    mocks: [
      http.get(`/users/current-user`, () => HttpResponse.json(UserDataFactory.testAdmin().toolsAccess().create())),
      http.get('/kyc?filter[per_page]=20', () => {
        return HttpResponse.json(initialData);
      }),
    ],
  },
};
