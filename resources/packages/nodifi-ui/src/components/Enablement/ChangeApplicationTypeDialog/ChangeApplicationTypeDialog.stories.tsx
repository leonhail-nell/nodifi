import { ApplicationType, Modal } from '@/constants';
import { useModal } from '@/hooks';
import { useNotifications } from '@/providers';
import { ApplicationDataFactory } from '@/utils/Factories';
import { Button, Stack } from '@mui/material';
import type { Meta, StoryObj } from '@storybook/react';
import { ChangeApplicationTypeDialog } from './ChangeApplicationTypeDialog.component';

const ApplicationData: App.Data.Applications.ApplicationData = ApplicationDataFactory.create();

const meta = {
  title: 'Features/Enablement/Enablement Change Application Type Dialog',
  component: ChangeApplicationTypeDialog,
  decorators: [
    () => {
      const [open] = useModal(Modal.ChangeApplicationTypeDialog);
      const { addNotification } = useNotifications();
      const handleSubmit = (data: { type: string; forBusiness: boolean }) => {
        let description = `Business`;
        if (data.type === ApplicationType.individual) {
          description = `Individual - For Business Use: ${data.forBusiness ? 'Yes' : 'No'}`;
        }
        addNotification({
          title: `Changing application type to:`,
          description,
          severity: 'info',
        });
      };

      return (
        <Stack alignContent={'center'}>
          <Button variant={'contained'} onClick={() => open()}>
            Change Application Type {ApplicationData.applicationType}
          </Button>
          <ChangeApplicationTypeDialog
            applicationType={ApplicationData.applicationType ?? undefined}
            isCommercial={ApplicationData.isCommercial}
            onSubmit={handleSubmit}
          />
        </Stack>
      );
    },
  ],
  parameters: {
    layout: 'centered',
    design: {
      type: 'figma',
      url: 'https://www.figma.com/design/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?node-id=29937-579869&t=Qlf7hD9augZE8iKp-0',
    },
  },
  tags: ['autodocs', 'application', 'type'],
} satisfies Meta<typeof ChangeApplicationTypeDialog>;

export default meta;

type Story = StoryObj<typeof meta>;

export const Default: Story = {
  args: {
    applicationType: ApplicationData.applicationType ?? undefined,
    isCommercial: ApplicationData.isCommercial,
  },
};
