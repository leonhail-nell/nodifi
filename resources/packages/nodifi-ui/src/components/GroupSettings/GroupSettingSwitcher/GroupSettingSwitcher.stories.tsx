import { GroupSettingSwitcher, PageContainer } from '@/components';
import type { Meta, StoryObj } from '@storybook/react';
import { StoryFn } from '@storybook/react';
import { AccessibleGroupsData, DefaultGroupData } from './GroupSettingSwitcher.fixtures';

const meta = {
  title: 'Components/Group Settings/Group Setting Switcher',
  component: GroupSettingSwitcher,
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
      url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?type=design&node-id=22346-276083&mode=design&t=Kwwq6y7pNFrJl1k8-0',
    },
  },
} satisfies Meta<typeof GroupSettingSwitcher>;

export default meta;

type Story = StoryObj<typeof meta>;

export const Default: Story = {
  args: {
    defaultGroup: DefaultGroupData,
    accessibleGroups: [],
  },
};

export const WithGroups: Story = {
  args: {
    defaultGroup: DefaultGroupData,
    accessibleGroups: AccessibleGroupsData,
  },
};
