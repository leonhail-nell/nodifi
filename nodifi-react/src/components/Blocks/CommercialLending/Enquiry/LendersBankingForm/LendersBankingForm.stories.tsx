import { LenderDataFactory } from '@/utils/Factories';
import { zodResolver } from '@hookform/resolvers/zod';
import type { Meta, StoryFn, StoryObj } from '@storybook/react';
import { HttpResponse, http } from 'msw';
import { FormProvider, useForm } from 'react-hook-form';
import { LendersBankingForm } from './LendersBankingForm.component';
import { LendersBankingFormSchemaType, lendersBankingFormSchema } from './LendersBankingForm.schema';

const meta = {
  title: 'Components/Blocks/Commercial Lending/Lenders and Banking',
  component: LendersBankingForm,
  decorators: [
    (Story: StoryFn) => {
      const methods = useForm<LendersBankingFormSchemaType, LendersBankingFormSchemaType>({
        defaultValues: {
          primaryBank: null,
          otherLenders: [],
          tenureWithPrimaryBank: '',
          financialConduct: undefined,
          atoConduct: undefined,
        },
        resolver: zodResolver(lendersBankingFormSchema),
        mode: 'onBlur',
      });
      return (
        <FormProvider {...methods}>
          <Story />
        </FormProvider>
      );
    },
  ],
  tags: ['autodocs', 'commercial-lending', 'blocks'],
  parameters: {
    design: {
      type: 'figma',
      url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?type=design&node-id=5048-207820&mode=design&t=Rynh8nqPWmdMI52N-0',
    },
  },
} satisfies Meta<typeof LendersBankingForm>;

export default meta;

type Story = StoryObj<typeof meta>;

export const Default: Story = {
  args: {},
  parameters: {
    mocks: [
      http.get('/documents/lenders', () => {
        return HttpResponse.json(LenderDataFactory.createMany(8));
      }),
    ],
  },
};
