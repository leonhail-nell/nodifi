import { useRouter } from '@/hooks';
import { CommercialLendingIndex } from '@/pages';
import { ApplicationListDataFactory } from '@/utils/Factories/data/applications/applicationListDataFactory';
import { Meta, StoryObj } from '@storybook/react';
import { HttpResponse, http } from 'msw';
import { RouterProvider } from 'react-router-dom';

const meta = {
  title: 'Application Steps/Commercial Lending/Index',
  component: CommercialLendingIndex,
  tags: ['autodocs', 'quotes', 'form'],
  parameters: {
    mocks: [
      http.get('/applications?type=commercialLending', ({ request }) => {
        const url = new URL(request.url);
        const page = url.searchParams.get('page');
        const perPage = url.searchParams.get('per_page');

        const requestedPage = page ? parseInt(page) : 1;
        const requestedPerPage = perPage ? parseInt(perPage) : 10;

        return HttpResponse.json(
          ApplicationListDataFactory.createManyPaginated(
            100,
            requestedPage,
            requestedPerPage,
            new URL('https://nodifi.dat.test/api/v2/applications?type=commercialLending')
          )
        );
      }),
    ],
  },
} satisfies Meta<typeof CommercialLendingIndex>;

export default meta;

type Story = StoryObj<typeof meta>;

export const Index: Story = {
  decorators: [
    () => {
      const router = useRouter(
        [
          {
            path: '/credit-paper',
            element: <CommercialLendingIndex />,
          },
        ],
        [`/credit-paper`],
        true
      );
      return <RouterProvider router={router} />;
    },
  ],
};
