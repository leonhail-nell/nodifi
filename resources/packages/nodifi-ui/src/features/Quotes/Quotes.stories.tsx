import { GeneratePdf, GetQuote, ListQuotesPage1, ListQuotesPage2, ListTemplates, Quotes, RunQuote } from '@/features';
import { useRouter } from '@/hooks';
import { quotesRoutes } from '@/routes';
import { Paginator } from '@/types';
import type { Meta, StoryObj } from '@storybook/react';
import { HttpResponse, http } from 'msw';
import { RouterProvider } from 'react-router-dom';

const meta = {
  title: 'Features/Quotes/Quotes',
  component: Quotes,
  decorators: [
    () => {
      const router = useRouter(quotesRoutes(), ['/quotes'], true);

      return <RouterProvider router={router} />;
    },
  ],
  tags: ['autodocs', 'quotes', 'form'],
  parameters: {
    mocks: [
      http.get('/quotes', ({ request }) => {
        const url = new URL(request.url);

        if (url.searchParams.get('template') === '1') {
          return HttpResponse.json<Paginator<App.Data.Quotes.QuoteSettingData>>(ListTemplates);
        }

        if (url.searchParams.get('page') === '1') {
          return HttpResponse.json<Paginator<App.Data.Quotes.QuoteSettingData>>(ListQuotesPage1);
        }

        return HttpResponse.json<Paginator<App.Data.Quotes.QuoteSettingData>>(ListQuotesPage2);
      }),
      http.get('/quotes/:id', () => {
        return HttpResponse.json(GetQuote);
      }),
      http.post('/quotes/85/generate-pdf', () => {
        return HttpResponse.json(GeneratePdf);
      }),
      http.post('/quotes/run', () => {
        return HttpResponse.json(RunQuote);
      }),
    ],
  },
} satisfies Meta<typeof Quotes>;

export default meta;

type Story = StoryObj<typeof meta>;

export const Default: Story = {
  args: {},
};
