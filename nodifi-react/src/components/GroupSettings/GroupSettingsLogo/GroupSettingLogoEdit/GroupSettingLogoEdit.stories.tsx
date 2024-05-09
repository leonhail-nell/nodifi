import { GroupSettingLogoEdit, PageContainer } from '@/components';
import type { Meta, StoryObj } from '@storybook/react';
import { StoryFn } from '@storybook/react';
import { GroupData, ThemeData } from './GroupSettingLogoEdit.fixtures';

const meta = {
  title: 'Components/Group Settings/Group Setting Logo Edit',
  component: GroupSettingLogoEdit,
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
      url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?type=design&node-id=22167-132104&mode=design&t=2wnHwLsgSBgrdDO4-0',
    },
  },
} satisfies Meta<typeof GroupSettingLogoEdit>;

export default meta;

type Story = StoryObj<typeof meta>;

export const Default: Story = {
  args: {
    theme: ThemeData,
    group: GroupData,
    loading: false,
    onUploadLogo: (data) => console.log(data),
  },
};
