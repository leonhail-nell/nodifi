import { Modal } from '@/constants';
import { useModal } from '@/hooks/common/useModal';
import { Button, Stack } from '@mui/material';
import type { Meta, StoryObj } from '@storybook/react';
import { BaseDrawer } from './BaseDrawer.component';

const meta = {
  title: 'Components/Common/Modals/Base Drawer',
  component: BaseDrawer,
  parameters: {
    layout: 'centered',
  },
  decorators: [
    () => {
      const [open, close, isOpen] = useModal(Modal.VehicleSpecificationDrawer);

      return (
        <Stack gap={2}>
          <Button variant={'contained'} onClick={() => open()}>
            Open Drawer
          </Button>
          <BaseDrawer
            open={!!isOpen}
            title={'Test Dialog'}
            onClose={() => close()}
            primaryAction={{
              text: 'Close',
              onClick: () => close(),
            }}
          />
        </Stack>
      );
    },
  ],
  tags: ['autodocs', 'common', 'drawer'],
} satisfies Meta<typeof BaseDrawer>;

export default meta;

type Story = StoryObj<typeof meta>;

export const Default: Story = {
  args: {
    anchor: 'right',
    open: false,
    ModalProps: {
      onClose: () => undefined,
    },
  },
};
