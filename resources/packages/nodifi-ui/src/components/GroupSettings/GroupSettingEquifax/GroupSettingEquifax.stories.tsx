import { GroupSettingEquifax, PageContainer } from '@/components';
import type { Meta, StoryObj } from '@storybook/react';
import { StoryFn } from '@storybook/react';

const meta = {
  title: 'Components/Group Settings/Group Setting Equifax',
  component: GroupSettingEquifax,
  decorators: [
    (Story: StoryFn) => (
      <PageContainer size="md">
        <Story />
      </PageContainer>
    ),
  ],
  tags: ['autodocs', 'blocks'],
  parameters: {
    design: {
      type: 'figma',
      url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?type=design&node-id=22167-47478&mode=design&t=Ks0YUuIaGESwpTFZ-0',
    },
  },
} satisfies Meta<typeof GroupSettingEquifax>;

export default meta;

type Story = StoryObj<typeof meta>;

export const Default: Story = {
  args: {
    enabled: false,
    saving: false,
    onDisable: () => true,
    onEnable: () => true,
  },
};

export const Enabled: Story = {
  args: {
    enabled: true,
    saving: false,
    onDisable: () => true,
    onEnable: () => true,
  },
};
