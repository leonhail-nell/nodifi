import { PageContainer, TwoFactorRecoveryCodesSetup } from '@/components';
import type { Meta, StoryObj } from '@storybook/react';
import { StoryFn } from '@storybook/react';

const meta = {
  title: 'Components/Blocks/Account Settings/Two Factor Recovery Code Setup',
  component: TwoFactorRecoveryCodesSetup,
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
      url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?type=design&node-id=22112-4643&mode=design&t=PUfoyDUDCMDt7BUq-0',
    },
  },
} satisfies Meta<typeof TwoFactorRecoveryCodesSetup>;

export default meta;

type Story = StoryObj<typeof meta>;

export const Default: Story = {
  args: {
    recoveryCodes: [
      'a94a8fe5cc',
      'b19ba61c4c',
      '0873d391e9',
      '87982fbbd3',
      '87982fbbd3',
      '0873d391e9',
      'a94a8fe5cc',
      'b19ba61c4c',
    ],
  },
};
