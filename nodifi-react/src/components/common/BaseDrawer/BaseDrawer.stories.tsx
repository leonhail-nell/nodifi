import { useModal } from '@/hooks/common/useModal';
import { ModalType } from '@/providers/LayoutProvider.types';
import { Edit } from '@mui/icons-material';
import { Button } from '@mui/material';
import type { Meta, StoryFn, StoryObj } from '@storybook/react';
import { BaseDrawer } from './BaseDrawer.component';

const meta = {
  title: 'Components/Common/Base Drawer',
  component: BaseDrawer,
  parameters: {
    layout: 'centered',
  },
  decorators: [
    (Story: StoryFn) => {
      const { open, close } = useModal(
        <div>
          Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore
          magna aliqua. In aliquam sem fringilla ut. Et netus et malesuada fames ac turpis egestas. Tempus egestas sed
          sed risus pretium quam. Diam ut venenatis tellus in metus vulputate eu scelerisque. Sem viverra
        </div>,
        ModalType.Drawer,
        {
          title: 'Test Modal',
          actions: [
            {
              text: 'Close',
              icon: Edit,
              onClick: () => close(),
            },
            {
              text: 'Submit',
              onClick: () => {
                close();
              },
            },
          ],
        }
      );

      return (
        <div>
          <Button variant={'contained'} onClick={() => open()}>
            Open Drawer
          </Button>
          <Story />
        </div>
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
