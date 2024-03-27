import { BaseDrawer, EquifaxReportsScoreSeekerOptionsSchema } from '@/components';
import { Modal } from '@/constants';
import { useModal } from '@/hooks';
import {
  EquifaxEnumsFormRequestPermissionType,
  EquifaxEnumsFormRequestScoreSeekerReportType,
  EquifaxEnumsInterfaceScoreCard,
} from '@/types/enums';
import { zodResolver } from '@hookform/resolvers/zod';
import { Button, Typography } from '@mui/material';
import type { Meta, StoryFn, StoryObj } from '@storybook/react';
import { FormProvider, useForm } from 'react-hook-form';
import { z } from 'zod';
import { EquifaxReportsScoreSeekerOptions } from './EquifaxReportsScoreSeekerOptions.component';

const scoreSeekerOptionsSchema = z.object({
  scoreSeekerOptions: EquifaxReportsScoreSeekerOptionsSchema,
});

const meta = {
  title: 'Equifax/Blocks/Equifax Report Score Seeker',
  tags: ['autodocs', 'blocks'],
  component: EquifaxReportsScoreSeekerOptions,
  decorators: [
    (Story: StoryFn) => {
      const methods = useForm<EquifaxReportsScoreSeekerOptions>({
        defaultValues: {
          scoreSeekerOptions: {
            reportType: EquifaxEnumsFormRequestScoreSeekerReportType.WhatIf,
            accountTypeCode: 'AL',
            permissionType: EquifaxEnumsFormRequestPermissionType.ConsumerCommercial,
            scorecardId: [
              EquifaxEnumsInterfaceScoreCard.OneScore,
              EquifaxEnumsInterfaceScoreCard.Comprehensive,
              EquifaxEnumsInterfaceScoreCard.Negative,
            ],
          },
        },
        resolver: zodResolver(scoreSeekerOptionsSchema),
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
      url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?type=design&node-id=15186-45860&mode=design&t=ICmGhUdkzO4zuyp4-0',
    },
  },
} satisfies Meta<typeof EquifaxReportsScoreSeekerOptions>;

export default meta;

type Story = StoryObj<typeof meta>;

export const Default: Story = {
  args: {},
};

export const Drawer: Story = {
  decorators: [
    (Story: StoryFn) => {
      const methods = useForm<EquifaxReportsScoreSeekerOptions>({
        defaultValues: {
          scoreSeekerOptions: {
            reportType: EquifaxEnumsFormRequestScoreSeekerReportType.WhatIf,
            accountTypeCode: 'AL',
            permissionType: EquifaxEnumsFormRequestPermissionType.ConsumerCommercial,
            scorecardId: [
              EquifaxEnumsInterfaceScoreCard.OneScore,
              EquifaxEnumsInterfaceScoreCard.Comprehensive,
              EquifaxEnumsInterfaceScoreCard.Negative,
            ],
          },
        },
        resolver: zodResolver(scoreSeekerOptionsSchema),
        mode: 'onChange',
      });

      const [open, close, isOpen] = useModal(Modal.EquifaxEnableIntegrationModal);

      return (
        <FormProvider {...methods}>
          <Button component="button" variant="contained" color="primary" onClick={open}>
            <Typography variant="button">Score Seeker</Typography>
          </Button>

          <BaseDrawer
            open={isOpen}
            title={'Score Seeker'}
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
