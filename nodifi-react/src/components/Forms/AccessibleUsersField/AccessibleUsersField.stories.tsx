import { AccessibleUsersInput } from '@/components';
import { UserListDataFactory } from '@/utils/Factories';
import { Meta, StoryObj } from '@storybook/react';
import { HttpResponse, http } from 'msw';

const meta = {
  title: 'Components/Form/Accessible Users Field',
  component: AccessibleUsersInput,
  parameters: {
    layout: 'centered',
  },
  decorators: [],
  tags: ['inputs', 'autodocs'],
} satisfies Meta<typeof AccessibleUsersInput>;

type Story = StoryObj<typeof AccessibleUsersInput>;

export default meta;

export const Default: Story = {
  parameters: {
    mocks: [
      http.get('/users/current-user', () => {
        return HttpResponse.json(UserListDataFactory.createMany(8));
      }),
    ],
  },
};
