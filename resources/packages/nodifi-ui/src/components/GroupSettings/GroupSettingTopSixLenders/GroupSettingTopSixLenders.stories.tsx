import { GroupSettingTopSixLenders, PageContainer } from '@/components';
import type { Meta, StoryObj } from '@storybook/react';
import { StoryFn } from '@storybook/react';
import { LendersData, SelectedTopSixLendersData } from './GroupSettingTopSixLenders.fixtures';

const meta = {
  title: 'Components/Group Settings/Group Setting Top Six Lenders',
  component: GroupSettingTopSixLenders,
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
      url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?type=design&node-id=22167-131894&mode=design&t=qSxRFQom40ylFMjl-0',
    },
  },
} satisfies Meta<typeof GroupSettingTopSixLenders>;

export default meta;

type Story = StoryObj<typeof meta>;

export const Default: Story = {
  args: {
    lenders: LendersData,
    defaultTopSixLenders: [],
    onSave: (data) => data,
  },
};

export const WithSelectedLenders: Story = {
  args: {
    lenders: LendersData,
    defaultTopSixLenders: SelectedTopSixLendersData,
    onSave: (data) => data,
  },
};
