import { GeneratePdf, GetQuote, ListQuotes, Quotes, RunQuote } from '@/features';
import { withMemoryRouter } from '@/utils';
import type { Args, Meta, StoryFn, StoryObj } from '@storybook/react';
import { HttpResponse, http } from 'msw';
import { ReactElement } from 'react';

const meta = {
  title: 'Features/Quotes/Quotes',
  component: Quotes,
  decorators: [(Story: StoryFn, args: Args) => withMemoryRouter(Story, ['/quotes'])(args) as ReactElement],
  tags: ['autodocs', 'quotes', 'form'],
  parameters: {
    mocks: [
      http.get('/quotes', () => {
        return HttpResponse.json(ListQuotes);
      }),
      http.get('/quotes/85', () => {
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
