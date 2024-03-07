import { EquifaxReportsScoreSeekerOptions, EquifaxReportsScoreSeekerOptionsSchema } from '@/components';
import { EquifaxThemeProvider } from '@/themes';
import { EquifaxScorecardIDsEnum } from '@/types';
import { zodResolver } from '@hookform/resolvers/zod';
import type { Meta, StoryFn, StoryObj } from '@storybook/react';
import { FormProvider, useForm } from 'react-hook-form';
import { z } from 'zod';

const scoreSeekerOptionsSchema = z.object({
  scoreSeekerOptions: EquifaxReportsScoreSeekerOptionsSchema,
});

const meta = {
  title: 'Equifax/Equifax Report Apply',
  tags: ['autodocs', 'blocks'],
  component: EquifaxReportsScoreSeekerOptions,
  decorators: [
    (Story: StoryFn) => {
      const methods = useForm<EquifaxReportsScoreSeekerOptions>({
        defaultValues: {
          scoreSeekerOptions: {
            accountType: 'AL',
            amountRequired: '0',
            scorecardIds: [
              EquifaxScorecardIDsEnum.OneScore,
              EquifaxScorecardIDsEnum.Comprehensive,
              EquifaxScorecardIDsEnum.NegativeData,
            ],
            consentAndReportOptions: [],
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
      url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?type=design&node-id=15482-311712&mode=design&t=qBPhrMSb7NIbbLFy-0',
    },
  },
} satisfies Meta<typeof EquifaxReportsScoreSeekerOptions>;

export default meta;

type Story = StoryObj<typeof meta>;

export const Default: Story = {
  args: {
    isScoreseeker: false,
  },
};
