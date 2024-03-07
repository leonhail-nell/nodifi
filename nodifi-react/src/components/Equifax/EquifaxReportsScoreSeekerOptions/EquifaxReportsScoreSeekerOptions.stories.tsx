import { EquifaxReportsScoreSeekerOptionsSchema } from '@/components';
import { EquifaxThemeProvider } from '@/themes';
import { EquifaxPermissionTypeEnum, EquifaxReportTypeEnum, EquifaxScorecardIDsEnum } from '@/types';
import { zodResolver } from '@hookform/resolvers/zod';
import type { Meta, StoryFn, StoryObj } from '@storybook/react';
import { FormProvider, useForm } from 'react-hook-form';
import { z } from 'zod';
import { EquifaxReportsScoreSeekerOptions } from './EquifaxReportsScoreSeekerOptions.component';

const scoreSeekerOptionsSchema = z.object({
  scoreSeekerOptions: EquifaxReportsScoreSeekerOptionsSchema,
});

const meta = {
  title: 'Equifax/Equifax Report Score Seeker',
  tags: ['autodocs', 'blocks'],
  component: EquifaxReportsScoreSeekerOptions,
  decorators: [
    (Story: StoryFn) => {
      const methods = useForm<EquifaxReportsScoreSeekerOptions>({
        defaultValues: {
          scoreSeekerOptions: {
            reportType: EquifaxReportTypeEnum.WhatIf,
            accountType: 'AL',
            permissionType: EquifaxPermissionTypeEnum.ConsumerCommercial,
            scorecardIds: [
              EquifaxScorecardIDsEnum.OneScore,
              EquifaxScorecardIDsEnum.Comprehensive,
              EquifaxScorecardIDsEnum.NegativeData,
            ],
          },
        },
        resolver: zodResolver(scoreSeekerOptionsSchema),
        mode: 'onChange',
      });

      return (
        <EquifaxThemeProvider>
          <FormProvider {...methods}>
            <Story />
          </FormProvider>
        </EquifaxThemeProvider>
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
  args: {
    isScoreseeker: true,
  },
};
