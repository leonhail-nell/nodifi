import { SmsTemplateDrawer } from '@/components';
import { Modal } from '@/constants';
import { useModal } from '@/hooks';
import { Button, Stack } from '@mui/material';
import type { Meta, StoryFn, StoryObj } from '@storybook/react';

const meta = {
  title: 'Components/Sms Widget/Template List Drawer',
  component: SmsTemplateDrawer,
  decorators: [
    (Story: StoryFn) => {
      const [open] = useModal(Modal.SmsTemplateDrawer);

      return (
        <Stack gap={2} width={200} alignContent={'center'}>
          <Button variant={'contained'} onClick={open}>
            Open SMS Template Drawer
          </Button>
          <Story />
        </Stack>
      );
    },
  ],
  tags: ['autodocs', 'blocks'],
  parameters: {
    design: {
      type: 'figma',
      url: 'https://www.figma.com/design/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?node-id=29425-518058&t=ohplGdU9AAuzA2lL-0',
    },
  },
} satisfies Meta<typeof SmsTemplateDrawer>;

export default meta;

type Story = StoryObj<typeof meta>;

export const NoData: Story = {
  args: {
    isOpen: false,
    onClose: () => {},
    onTemplateClick: () => {},
    templateCategories: [],
  },
};

export const WithData: Story = {
  args: {
    isOpen: false,
    onClose: () => {},
    onTemplateClick: () => {},
    templateCategories: [
      {
        id: '1',
        name: 'Category 1',
        templates: [
          {
            id: '1',
            name: 'Template 1',
            text: 'This is template 1',
          },
          {
            id: '2',
            name: 'Template 2',
            text: 'This is template 2',
          },
        ],
      },
      {
        id: '2',
        name: 'Category 2',
        templates: [
          {
            id: '3',
            name: 'Template 3',
            text: 'This is template 4',
          },
          {
            id: '4',
            name: 'Template 4',
            text: 'This is template 4',
          },
        ],
      },
    ],
  },
};
