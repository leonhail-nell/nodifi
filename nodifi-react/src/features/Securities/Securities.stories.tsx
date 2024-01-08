import { Securities } from '@/features';
import { SecuritiesFactory } from '@/utils/Factories';
import { Meta, StoryFn, StoryObj } from '@storybook/react';
import { HttpResponse, http } from 'msw';
import { MemoryRouter } from 'react-router-dom';

const meta = {
  title: 'Features/Securities/Securities',
  component: Securities,
  decorators: [
    (Story: StoryFn) => (
      <MemoryRouter initialEntries={['/securities/d58653d2-96d8-3e74-b4d5-bb65e563d9a0']}>
        <Story />
      </MemoryRouter>
    ),
  ],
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
      http.get('/securities/d58653d2-96d8-3e74-b4d5-bb65e563d9a0/*', () => {
        return HttpResponse.json(SecuritiesFactory.create());
      }),
    ],
  },
};
