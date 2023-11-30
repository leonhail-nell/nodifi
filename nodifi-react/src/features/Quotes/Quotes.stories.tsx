import { withBaseProviders, withMemoryRouter } from '@/utils';
import type { Args, Meta, StoryFn, StoryObj } from '@storybook/react';
import { ReactElement } from 'react';
import { Quotes } from '.';

const meta = {
  title: 'Features/Quotes/Quotes',
  component: Quotes,
  parameters: {},
  decorators: [
    (Story, args) =>
      withBaseProviders(Story, {
        baseUrl: '',
        token: '',
      })(args) as ReactElement,
    (Story: StoryFn, args: Args) => withMemoryRouter(Story, ['/quotes'])(args) as ReactElement,
  ],
  tags: ['autodocs', 'quotes', 'form'],
} satisfies Meta<typeof Quotes>;

export default meta;

type Story = StoryObj<typeof meta>;

export const Default: Story = {
  args: {},
};
