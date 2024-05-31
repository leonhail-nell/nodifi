import { FinancialScorecard } from '@/features';
import { useRouter } from '@/hooks';
import type { Meta, StoryObj } from '@storybook/react';
import { RouteObject, RouterProvider } from 'react-router-dom';

const routes = (): RouteObject[] => [
  {
    path: '/financial-scorecard',
    element: <FinancialScorecard />,
  },
];

const meta = {
  title: 'Features/Financial Scorecard/Financial Scorecard',
  decorators: [
    () => {
      const router = useRouter(routes(), ['/financial-scorecard'], true);

      return <RouterProvider router={router} />;
    },
  ],
  tags: ['features', 'autodocs'],
} satisfies Meta<typeof FinancialScorecard>;

export default meta;

type Story = StoryObj<typeof FinancialScorecard>;

export const Default: Story = {
  args: {},
  parameters: {},
};
