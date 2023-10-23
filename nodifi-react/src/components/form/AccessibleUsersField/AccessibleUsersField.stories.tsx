import { AccessibleUsersInput, GetAccessibleUsersResponse } from '@/components';
import { MockClient, withBaseProviders, withNodifiTheme } from '@/utils';
import { Meta, StoryObj } from '@storybook/react';
import { ReactElement } from 'react';

const client = new MockClient().mockEndpoint('get', 'accessible-users').withResponse(GetAccessibleUsersResponse);

const meta = {
  title: 'Components/Form/Accessible Users Field',
  component: AccessibleUsersInput,
  parameters: {
    layout: 'centered',
  },
  decorators: [
    (Story, args) => <div style={{ width: 300 }}>{withBaseProviders(Story, client)(args) as ReactElement}</div>,
    withNodifiTheme,
  ],
  tags: ['inputs', 'autodocs'],
} satisfies Meta<typeof AccessibleUsersInput>;

type Story = StoryObj<typeof AccessibleUsersInput>;

export default meta;

export const Default: Story = {};
