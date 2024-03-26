import { CreditInformation } from '@/components';
import { zodResolver } from '@hookform/resolvers/zod';
import type { StoryFn, StoryObj } from '@storybook/react';
import { FormProvider, useForm } from 'react-hook-form';
import { z } from 'zod';
import { creditInformationSchema } from './CreditInformation.schema';

const creditInformationStorySchema = z.object({
  creditInformation: creditInformationSchema,
});

const meta = {
  title: 'Components/Blocks/People/Credit Information',
  component: CreditInformation,
  tags: ['components', 'people', 'autodocs', 'blocks'],
  decorators: [
    (Story: StoryFn) => {
      const methods = useForm<CreditInformation>({
        resolver: zodResolver(creditInformationStorySchema),
        defaultValues: {
          creditInformation: {
            comprehensiveCreditScore: '',
            oneScore: '',
            negativeDataScore: '',
            oneToOneScore: '',
            creditDefaults: undefined,
            bankruptcyClaimed: undefined,
            bankruptcyPart9: undefined,
            bankruptcyDeclaredDate: undefined,
            bankruptcyDischargedDate: undefined,
          },
        },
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
      url: '',
    },
  },
};

type Story = StoryObj<typeof CreditInformation>;

export default meta;

export const Default: Story = {
  args: {},
};
