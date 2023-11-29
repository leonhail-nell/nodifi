import { AccessibleUsersInput } from '@/components';
import { withBaseProviders, withMockService, withNodifiTheme } from '@/utils';
import { UserListDataFactory } from '@/utils/Factories';
import { Meta, StoryObj } from '@storybook/react';
import { ReactElement } from 'react';

const meta = {
  title: 'Components/Form/Accessible Users Field',
  component: AccessibleUsersInput,
  parameters: {
    layout: 'centered',
  },
  decorators: [
    (Story, args) => (
      <div style={{ width: 300 }}>{withBaseProviders(Story, { baseUrl: '', token: '' })(args) as ReactElement}</div>
    ),
    withNodifiTheme,
    withMockService,
  ],
  tags: ['inputs', 'autodocs'],
} satisfies Meta<typeof AccessibleUsersInput>;

type Story = StoryObj<typeof AccessibleUsersInput>;

export default meta;

export const Default: Story = {
  parameters: {
    mocks: [
      {
        method: 'get',
        endpoint: 'http://localhost/users/accessible-users',
        response: UserListDataFactory.createMany(8),
      },
    ],
  },
};
