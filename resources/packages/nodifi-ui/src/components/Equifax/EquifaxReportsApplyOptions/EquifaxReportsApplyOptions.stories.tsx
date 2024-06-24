import { BaseDrawer, EquifaxReportsApplyOptions } from '@/components';
import { Modal } from '@/constants';
import { useModal } from '@/hooks';
import { EquifaxReportsApplyOptionsSchema } from '@/schemas';
import { EquifaxEnumsFormRequestPermissionType, EquifaxEnumsInterfaceScoreCard } from '@/types/enums';
import { zodResolver } from '@hookform/resolvers/zod';
import { Button, Typography } from '@mui/material';
import type { Meta, StoryFn, StoryObj } from '@storybook/react';
import { FormProvider, useForm } from 'react-hook-form';
import { z } from 'zod';

const reportsApplyOptionsSchema = z.object({
  reportsApplyOptions: EquifaxReportsApplyOptionsSchema,
});

const meta = {
  title: 'Equifax/Blocks/Equifax Report Apply',
  tags: ['autodocs', 'blocks'],
  component: EquifaxReportsApplyOptions,
  decorators: [
    (Story: StoryFn) => {
      const methods = useForm<EquifaxReportsApplyOptions>({
        defaultValues: {
          reportsApplyOptions: {
            permissionType: EquifaxEnumsFormRequestPermissionType.Consumer,
            accountTypeCode: 'AL',
            scorecardId: [
              EquifaxEnumsInterfaceScoreCard.OneScore,
              EquifaxEnumsInterfaceScoreCard.Comprehensive,
              EquifaxEnumsInterfaceScoreCard.Negative,
            ],
            consentAndReport: [],
          },
        },
        resolver: zodResolver(reportsApplyOptionsSchema),
        mode: 'onChange',
      });
      return (
        <FormProvider {...methods}>
          <Story />
        </FormProvider>
      );
    },
  ],
  parameters: {
    design: {
      type: 'figma',
      url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?type=design&node-id=15482-311712&mode=design&t=qBPhrMSb7NIbbLFy-0',
    },
  },
} satisfies Meta<typeof EquifaxReportsApplyOptions>;

export default meta;

type Story = StoryObj<typeof meta>;

export const Default: Story = {
  args: {},
};

export const Drawer: Story = {
  decorators: [
    (Story: StoryFn) => {
      const methods = useForm<EquifaxReportsApplyOptions>({
        defaultValues: {
          reportsApplyOptions: {
            permissionType: EquifaxEnumsFormRequestPermissionType.Consumer,
            accountTypeCode: 'AL',
            scorecardId: [
              EquifaxEnumsInterfaceScoreCard.OneScore,
              EquifaxEnumsInterfaceScoreCard.Comprehensive,
              EquifaxEnumsInterfaceScoreCard.Negative,
            ],
            consentAndReport: [],
          },
        },
        resolver: zodResolver(reportsApplyOptionsSchema),
        mode: 'onChange',
      });

      const [open, close, isOpen] = useModal(Modal.EquifaxEnableIntegrationModal);

      return (
        <FormProvider {...methods}>
          <Button component="button" variant="contained" color="primary" onClick={open}>
            <Typography variant="button">Equifax Report</Typography>
          </Button>

          <BaseDrawer
            open={isOpen}
            title={'Equifax Report'}
            onClose={() => close()}
            secondaryAction={{
              text: 'Cancel',
              onClick: () => close(),
              buttonProps: {
                variant: 'light',
              },
            }}
            PaperProps={{ sx: { maxWidth: 630 } }}
          >
            <Story />
          </BaseDrawer>
        </FormProvider>
      );
    },
  ],
  args: {
    breakPoints: { xs: 12, sm: 6 },
  },
};
