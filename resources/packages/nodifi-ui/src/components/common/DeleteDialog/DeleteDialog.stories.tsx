import { DeleteDialog } from '@/components';
import { Modal } from '@/constants';
import { useModal } from '@/hooks';
import { Button } from '@mui/material';
import type { Meta, StoryFn, StoryObj } from '@storybook/react';

const meta = {
  title: 'Components/Common/Modals/Delete Dialog',
  component: DeleteDialog,
  parameters: {
    layout: 'centered',
    design: {
      type: 'figma',
      url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?type=design&node-id=2459-102311&mode=design&t=SunljwMh8tAJVcy5-0',
    },
  },
  tags: ['autodocs', 'common', 'drawer'],
} satisfies Meta;

export default meta;

type Story = StoryObj<typeof meta>;

export const Default: Story = {
  decorators: [
    (Story: StoryFn) => {
      const [open, close, isOpen] = useModal(Modal.DeleteDialog);
      return (
        <>
          <Button onClick={open} variant="contained">
            Open
          </Button>
          <Story
            args={{
              open: !!isOpen,
              onClose: close,
              onCancel: close,
              onDelete: () => {
                close();
              },
              title: 'Delete Foo?',
              description: 'Are you sure you want to delete this foo?',
            }}
          />
        </>
      );
    },
  ],
  args: {
    open: false,
    title: '',
    description: '',
    onClose: () => undefined,
    onDelete: () => undefined,
    onCancel: () => undefined,
  },
};
