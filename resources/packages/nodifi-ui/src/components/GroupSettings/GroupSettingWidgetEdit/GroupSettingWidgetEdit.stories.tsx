import { GroupSettingWidgetEdit, PageContainer } from '@/components';
import type { Meta, StoryObj } from '@storybook/react';
import { StoryFn } from '@storybook/react';
import {
  accessibleUsersData,
  widgetScriptData,
  widgetTargetsData,
  widgetsData,
} from './GroupSettingWidgetEdit.fixtures';

const meta = {
  title: 'Components/Group Settings/Group Setting Widget Edit',
  component: GroupSettingWidgetEdit,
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
      url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?type=design&node-id=22309-271016&mode=design&t=ewugsM14Zz0TEmkz-0',
    },
  },
} satisfies Meta<typeof GroupSettingWidgetEdit>;

export default meta;

type Story = StoryObj<typeof meta>;

export const Default: Story = {
  args: {
    onSubmit: (data) => data,
    widgetScript: widgetScriptData,
    widgetTargets: widgetTargetsData,
    accessibleUsers: accessibleUsersData,
    widgets: widgetsData,
  },
};

export const NoWidgetScript: Story = {
  args: {
    onSubmit: (data) => data,
    widgetTargets: widgetTargetsData,
    accessibleUsers: accessibleUsersData,
    widgets: widgetsData,
  },
};
