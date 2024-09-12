import { EditLoanDetailsDrawer } from '@/components';
import { Modal } from '@/constants';
import { useModal } from '@/hooks';
import { Button, Stack } from '@mui/material';
import type { StoryObj } from '@storybook/react';
import { CommercialAssetLoanDetails } from './EditLoanDetailsDrawer.fixtures';

const meta = {
  component: EditLoanDetailsDrawer,
  title: 'Features/Enablement/Loan Details Drawer',
  decorators: [
    () => {
      const [open] = useModal(Modal.EditLoanDetailsDrawer);

      return (
        <Stack gap={2} width={200} alignContent={'center'}>
          <Button variant={'contained'} onClick={() => open()}>
            Open Loan Details Drawer
          </Button>
          <EditLoanDetailsDrawer loan={CommercialAssetLoanDetails} />
        </Stack>
      );
    },
  ],
  parameters: {
    layout: 'fullHeight',
    design: {
      type: 'figma',
      url: 'https://www.figma.com/design/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?node-id=30021-552794&t=Qjvjw646jHXqfUDv-4',
    },
  },
  tags: ['features', 'LoanDetailsDrawer'],
};

type Story = StoryObj<typeof EditLoanDetailsDrawer>;

export default meta;

export const Default: Story = {
  args: {
    loan: CommercialAssetLoanDetails,
  },
};
