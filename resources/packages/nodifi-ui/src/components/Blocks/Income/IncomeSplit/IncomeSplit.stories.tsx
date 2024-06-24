import { IncomeSplitFormSchemaType, incomeSplitFormSchema } from '@/schemas';
import { zodResolver } from '@hookform/resolvers/zod';
import { Meta, StoryFn, StoryObj } from '@storybook/react';
import { FormProvider, useForm } from 'react-hook-form';
import { IncomeSplit } from './IncomeSplit.component';

const meta = {
  title: 'Components/Blocks/Income/Income Split',
  component: IncomeSplit,
  decorators: [
    (Story: StoryFn) => {
      const methods = useForm<IncomeSplitFormSchemaType>({
        resolver: zodResolver(incomeSplitFormSchema),
        defaultValues: {
          incomeSplit: {
            splitRentalIncome: null,
            primaryApplicant: {
              amount: '',
              percentage: '',
            },
            nonBorrowingSpouse: {
              amount: '',
              percentage: '',
            },
          },
        },
        mode: 'onBlur',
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
      url: 'https://www.figma.com/design/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?node-id=5232-251515&m=dev',
    },
  },
  tags: ['forms', 'autodocs'],
} satisfies Meta<typeof IncomeSplit>;

export default meta;

type Story = StoryObj<typeof meta>;

export const Default = {} satisfies Story;
