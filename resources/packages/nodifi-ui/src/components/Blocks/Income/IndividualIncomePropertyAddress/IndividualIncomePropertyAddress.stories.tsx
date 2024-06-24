import { IndividualIncomePropertyAddress } from '@/components';
import { AddressFieldFormSchemaType, addressFieldFormSchema } from '@/schemas';
import { zodResolver } from '@hookform/resolvers/zod';
import { Meta, StoryFn, StoryObj } from '@storybook/react';
import { FormProvider, useForm } from 'react-hook-form';

const meta = {
  title: 'Components/Blocks/Income/Individual Income Property Address',
  component: IndividualIncomePropertyAddress,
  decorators: [
    (Story: StoryFn) => {
      const methods = useForm<{
        propertyAddress: {
          address: AddressFieldFormSchemaType;
        };
      }>({
        resolver: zodResolver(addressFieldFormSchema),
        defaultValues: {
          propertyAddress: {
            address: {
              placeId: '',
              streetNumber: '',
              streetName: '',
              streetType: '',
              suburb: '',
              state: '',
              postcode: '',
              fullAddress: '',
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
      url: 'https://www.figma.com/design/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?node-id=5232-251654&m=dev',
    },
  },
  tags: ['forms', 'autodocs'],
} satisfies Meta<typeof IndividualIncomePropertyAddress>;

export default meta;

type Story = StoryObj<typeof meta>;

export const Default = {} satisfies Story;
