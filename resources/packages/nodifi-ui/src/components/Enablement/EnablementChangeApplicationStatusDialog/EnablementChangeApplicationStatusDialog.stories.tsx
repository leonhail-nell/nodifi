import { Modal } from '@/constants';
import { useModal } from '@/hooks';
import { useNotifications } from '@/providers';
import { TypeOfNodifiEnumValuesApplicationStage, TypeOfNodifiEnumValuesApplicationStatus } from '@/types/enums';
import { ApplicationDataFactory } from '@/utils/Factories';
import { Button, Stack } from '@mui/material';
import type { Meta, StoryObj } from '@storybook/react';
import { EnablementChangeApplicationStatusDialog } from './EnablementChangeApplicationStatusDialog.component';

const ApplicationData: App.Data.Applications.ApplicationData = ApplicationDataFactory.create({
  status: 'Draft',
  stage: 'Active',
});

const meta = {
  title: 'Features/Enablement/Enablement Change Application Status',
  component: EnablementChangeApplicationStatusDialog,
  decorators: [
    () => {
      const [open] = useModal(Modal.EnablementChangeApplicationStatusDialog);
      const { addNotification } = useNotifications();

      const handleSubmit = async ({
        status,
        stage,
      }: {
        status: TypeOfNodifiEnumValuesApplicationStatus;
        stage: TypeOfNodifiEnumValuesApplicationStage;
      }) => {
        addNotification({
          title: `Application Updated`,
          description: `Transition to ${status} · ${stage}`,
          severity: 'success',
        });
        close();
      };

      return (
        <Stack alignContent={'center'}>
          <Button variant={'contained'} onClick={() => open()}>
            Edit Application Status
          </Button>
          <EnablementChangeApplicationStatusDialog application={ApplicationData} onSubmit={handleSubmit} />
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
  tags: ['autodocs', 'application', 'status', 'stage'],
} satisfies Meta<typeof EnablementChangeApplicationStatusDialog>;

export default meta;

type Story = StoryObj<typeof meta>;

export const Default: Story = {
  args: {
    application: ApplicationData,
    onSubmit: () => {},
  },
};
