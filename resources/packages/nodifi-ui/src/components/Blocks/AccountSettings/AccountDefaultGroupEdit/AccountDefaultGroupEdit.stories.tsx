import { AccountDefaultGroupEdit, AccountDefaultGroupEditGroupList, PageContainer } from '@/components';
import type { Meta, StoryObj } from '@storybook/react';
import { StoryFn } from '@storybook/react';

const meta = {
  title: 'Components/Blocks/Account Settings/Account Default Group Edit',
  component: AccountDefaultGroupEdit,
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
      url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?type=design&node-id=22112-4237&mode=design&t=BKAZxKGbKWLOinxz-0',
    },
  },
} satisfies Meta<typeof AccountDefaultGroupEdit>;

export default meta;

type Story = StoryObj<typeof meta>;

export const Default: Story = {
  args: {
    defaultGroup: {
      id: '1',
      name: 'Group 1',
      slug: 'group1',
      groupType: null,
      canOwnApplications: true,
      parentId: null,
      organisationId: null,
      primaryColour: null,
      secondaryColour: null,
      tertiaryColour: null,
      sidebarColour: null,
      sidebarTextColour: null,
      logoUrl: '',
      topSixLenders: [],
      widget: null,
      canUseEquifax: true,
      accountName: null,
      bsbNumber: null,
      accountNumber: null,
    },
    groups: AccountDefaultGroupEditGroupList,
    onSave: (data) => data,
  },
};
