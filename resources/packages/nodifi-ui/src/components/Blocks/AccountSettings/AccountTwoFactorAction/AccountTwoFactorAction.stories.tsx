import { AccountTwoFactorAction, PageContainer } from '@/components';
import type { Meta, StoryObj } from '@storybook/react';
import { StoryFn } from '@storybook/react';

const meta = {
  title: 'Components/Blocks/Account Settings/Account Two Factor Action',
  component: AccountTwoFactorAction,
  decorators: [
    (Story: StoryFn) => (
      <PageContainer size="sm">
        <Story />
      </PageContainer>
    ),
  ],
  tags: ['autodocs', 'blocks'],
  parameters: {
    design: {
      type: 'figma',
      url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?type=design&node-id=22112-4405&mode=design&t=FA2wQZf5DVlWa8yB-0',
    },
  },
} satisfies Meta<typeof AccountTwoFactorAction>;

export default meta;

type Story = StoryObj<typeof meta>;

export const EnabledTwoFactor: Story = {
  args: {
    isEnabled: true,
    onEnable: (value) => value,
  },
};

export const DisabledTwoFactor: Story = {
  args: {
    isEnabled: false,
    onEnable: (value) => value,
  },
};
