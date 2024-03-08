import { AddressField, AddressFieldFormSchemaType } from '@/components';
import { AutocompleteAddressFactory } from '@/utils/Factories';
import { SimpleAddressFactory } from '@/utils/Factories/data/addressSearch/simpleAddressFactory';
import { zodResolver } from '@hookform/resolvers/zod';
import { Meta, StoryFn, StoryObj } from '@storybook/react';
import { HttpResponse, http } from 'msw';
import { FormProvider, useForm } from 'react-hook-form';
import { z } from 'zod';
import { addressFieldFormSchema } from '../AddressField/AddressField.schema';

const addressStorySchema = z.object({
  address: addressFieldFormSchema,
});

const meta = {
  title: 'Components/Form/Address Autocomplete Field',
  component: AddressField,
  decorators: [
    (Story: StoryFn) => {
      const methods = useForm<AddressFieldFormSchemaType, AddressFieldFormSchemaType>({
        defaultValues: {},
        resolver: zodResolver(addressStorySchema),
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
    layout: 'centered',
    design: {
      type: 'figma',
      url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?node-id=558%3A58793',
    },
  },
  tags: ['forms', 'autodocs', 'address'],
} satisfies Meta<typeof AddressField>;

export default meta;

type Story = StoryObj<typeof meta>;

export const Default = {
  args: {
    fieldId: 'address',
  },
  parameters: {
    mocks: [
      http.get('/address-search/autocomplete', () => {
        return HttpResponse.json(SimpleAddressFactory.netley().createMany(8));
      }),
      http.get('/address-search/address-details', () => {
        return HttpResponse.json(AutocompleteAddressFactory.netley().create());
      }),
    ],
  },
} satisfies Story;
