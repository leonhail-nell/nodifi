import { IndividualIncomeBusinessDetails } from '@/components';
import { IndividualIncomeBusinessDetailsFormSchemaType, individualIncomeBusinessDetailsFormSchema } from '@/schemas';
import { NodifiEnumValuesIncomeSituation } from '@/types/enums';
import { zodResolver } from '@hookform/resolvers/zod';
import { Meta, StoryFn, StoryObj } from '@storybook/react';
import { FormProvider, useForm } from 'react-hook-form';

const meta = {
  title: 'Components/Blocks/Income/Individual Income Business Details',
  component: IndividualIncomeBusinessDetails,
  decorators: [
    (Story: StoryFn) => {
      const methods = useForm<IndividualIncomeBusinessDetailsFormSchemaType>({
        resolver: zodResolver(individualIncomeBusinessDetailsFormSchema),
        defaultValues: {
          individualIncomeBusinessDetails: {
            businessName: '',
            abn: '',
            gstRegistered: null,
            gstDateRegistered: undefined,
            address: {
              placeId: undefined,
              streetNumber: '',
              streetName: '',
              streetType: '',
              suburb: '',
              state: '',
              postcode: '',
              fullAddress: undefined,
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
  argTypes: {
    situation: {
      options: [NodifiEnumValuesIncomeSituation.Current, NodifiEnumValuesIncomeSituation.Previous],
      control: {
        type: 'select',
      },
    },
  },
  parameters: {
    design: {
      type: 'figma',
      url: 'https://www.figma.com/design/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?node-id=4654-261144&t=oYjhNCcYnwXdfeMt-0',
    },
  },
  tags: ['forms', 'autodocs'],
} satisfies Meta<typeof IndividualIncomeBusinessDetails>;

export default meta;

type Story = StoryObj<typeof meta>;

export const Default = {
  args: {
    situation: NodifiEnumValuesIncomeSituation.Previous,
  },
} satisfies Story;
