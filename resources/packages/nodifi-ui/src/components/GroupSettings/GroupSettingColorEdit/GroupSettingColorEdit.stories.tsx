import { GroupSettingColorEdit, PageContainer } from '@/components';
import type { Meta, StoryObj } from '@storybook/react';
import { StoryFn } from '@storybook/react';
import { GroupData, ThemeData } from './GroupSettingColorEdit.fixtures';

const meta = {
  title: 'Components/Group Settings/Group Setting Color Edit',
  component: GroupSettingColorEdit,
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
      url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?type=design&node-id=22167-131994&mode=design&t=emK9Xl1agL2UMEjd-00',
    },
  },
} satisfies Meta<typeof GroupSettingColorEdit>;

export default meta;

type Story = StoryObj<typeof meta>;

export const Default: Story = {
  args: {
    theme: ThemeData,
    group: GroupData,
    saving: false,
    onSave: (data) => console.log(data),
    onReset: () => true,
  },
};
