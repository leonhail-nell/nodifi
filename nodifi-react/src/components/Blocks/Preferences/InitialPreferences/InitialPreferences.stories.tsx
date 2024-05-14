import { InitialPreferences } from '@/components';
import { initialPreferencesFormSchema } from '@/schemas';
import { NodifiEnumValuesAppLoanType, NodifiEnumValuesLoanType } from '@/types/enums';
import { zodResolver } from '@hookform/resolvers/zod';
import { Button } from '@mui/material';
import type { StoryFn, StoryObj } from '@storybook/react';
import { FormProvider, useForm } from 'react-hook-form';
import z from 'zod';

const initialPreferencesStorySchema = z.object({
  initialPreferences: initialPreferencesFormSchema,
});

const meta = {
  title: 'Components/Blocks/Preferences & Priorities/Initial Preferences',
  component: InitialPreferences,
  tags: ['components', 'securities', 'autodocs', 'blocks'],
  decorators: [
    (Story: StoryFn) => {
      const methods = useForm<InitialPreferences>({
        resolver: zodResolver(initialPreferencesStorySchema),
        defaultValues: {
          initialPreferences: {
            preferredLoanAmount: '',
            preferredBalloon: '',
            preferredTerm: '',
            preferredFrequency: '',
            preferredSettlement: '',
            additionalPayments: undefined,
            personalLoanReason: '',
            preferredLender: '',
            preferredPayment: '',
          },
        },
        mode: 'onBlur',
      });
      return (
        <FormProvider {...methods}>
          <Story />
          <Button onClick={() => methods.trigger('initialPreferences')}>Validate</Button>
        </FormProvider>
      );
    },
  ],
  parameters: {
    design: {
      type: 'figma',
      url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?type=design&node-id=1801-173785&mode=dev',
    },
  },
};

type Story = StoryObj<typeof InitialPreferences>;

export default meta;

export const Default: Story = {
  args: {
    loanType: NodifiEnumValuesLoanType.AssetFinance,
  },
  argTypes: {
    loanType: {
      options: Object.values(NodifiEnumValuesAppLoanType),
      control: {
        type: 'select',
      },
    },
  },
};
