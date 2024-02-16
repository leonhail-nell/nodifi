import { AddressField, AddressFieldFormSchemaType, addressFieldFormSchema } from '@/components';
import { AutocompleteAddressFactory } from '@/utils/Factories';
import { SimpleAddressFactory } from '@/utils/Factories/data/addressSearch/simpleAddressFactory';
import { zodResolver } from '@hookform/resolvers/zod';
import { Meta, StoryFn, StoryObj } from '@storybook/react';
import { HttpResponse, http } from 'msw';
import { FormProvider, useForm } from 'react-hook-form';
import { z } from 'zod';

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

type Story = StoryObj<typeof AddressField>;

export default meta;

export const Default: Story = {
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
};
