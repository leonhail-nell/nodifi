import type { StoryFn, StoryObj } from '@storybook/react';
import { HttpResponse, http } from 'msw';
import { MemoryRouter } from 'react-router-dom';
import { Equifax } from './Equifax.component';
import { connectorsData } from './Equifax.fixtures';

const meta = {
  title: 'Features/Equifax/Equifax',
  component: Equifax,
  decorators: [
    (Story: StoryFn) => (
      <MemoryRouter initialEntries={['/equifax']}>
        <Story />
      </MemoryRouter>
    ),
  ],
  tags: ['features', 'Equifax'],
};

type Story = StoryObj<typeof Equifax>;

export default meta;

export const Default: Story = {
  args: {},
  parameters: {
    mocks: [
      http.get(`/connectors?users[]=123`, () => {
        return HttpResponse.json(connectorsData);
      }),
    ],
  },
};
