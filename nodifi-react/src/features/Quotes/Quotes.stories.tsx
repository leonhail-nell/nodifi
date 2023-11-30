import { GeneratePdf, GetQuote, ListQuotes, Quotes, RunQuote } from '@/features';
import { withBaseProviders, withMemoryRouter, withMockService } from '@/utils';
import type { Args, Meta, StoryFn, StoryObj } from '@storybook/react';
import { ReactElement } from 'react';

const meta = {
  title: 'Features/Quotes/Quotes',
  component: Quotes,
  decorators: [
    (Story: StoryFn, args: Args) => withMemoryRouter(Story, ['/quotes'])(args) as ReactElement,
    (Story, args) => withBaseProviders(Story, { baseUrl: '', token: '' })(args) as ReactElement,
    withMockService,
  ],
  tags: ['autodocs', 'quotes', 'form'],
  parameters: {
    mocks: [
      {
        method: 'get',
        endpoint: '/quotes',
        response: ListQuotes,
      },
      {
        method: 'get',
        endpoint: '/quotes/85',
        response: GetQuote,
      },
      {
        method: 'post',
        endpoint: '/quotes/85/generate-pdf',
        response: GeneratePdf,
      },
      {
        method: 'post',
        endpoint: '/quotes/run',
        response: RunQuote,
      },
    ],
  },
} satisfies Meta<typeof Quotes>;

export default meta;

type Story = StoryObj<typeof meta>;

export const Default: Story = {
  args: {},
};
