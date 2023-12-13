import { Securities } from '@/features';
import { withMemoryRouter } from '@/utils/common/withMemoryRouter';
import { SecuritiesFactory } from '@/utils/Factories';
import { Args, Meta, StoryFn, StoryObj } from '@storybook/react';
import { http, HttpResponse } from 'msw';
import { ReactElement } from 'react';

const meta = {
  title: 'Features/Securities/Securities',
  component: Securities,
  decorators: [(Story: StoryFn, args: Args) => withMemoryRouter(Story, ['/securities'])(args) as ReactElement],
  tags: ['autodocs', 'securities'],
} satisfies Meta<typeof Securities>;

export default meta;

type Story = StoryObj<typeof meta>;

export const Default: Story = {
  args: {
    applicationGuid: 'd58653d2-96d8-3e74-b4d5-bb65e563d9a0',
  },
  parameters: {
    mocks: [
      http.get('/securities/d58653d2-96d8-3e74-b4d5-bb65e563d9a0', () => {
        return HttpResponse.json(SecuritiesFactory.createMany(5));
      }),
    ],
  },
};
