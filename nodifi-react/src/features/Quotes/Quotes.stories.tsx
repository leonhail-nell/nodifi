import { GeneratePdf, GetQuote, ListQuotes, Quotes, RunQuote } from '@/features';
import type { Meta, StoryFn, StoryObj } from '@storybook/react';
import { HttpResponse, http } from 'msw';
import { MemoryRouter } from 'react-router-dom';

const meta = {
  title: 'Features/Quotes/Quotes',
  component: Quotes,
  decorators: [
    (Story: StoryFn) => (
      <MemoryRouter initialEntries={['/quotes']}>
        <Story />
      </MemoryRouter>
    ),
  ],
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
