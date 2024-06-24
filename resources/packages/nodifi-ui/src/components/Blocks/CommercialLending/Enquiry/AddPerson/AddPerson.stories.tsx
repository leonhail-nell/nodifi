import { AddPerson } from '@/components';
import { AddPersonSchemaType, addPersonSchema } from '@/schemas';
import { AutocompleteAddressFactory, RoleDataFactory, SimpleAddressFactory } from '@/utils/Factories';
import { zodResolver } from '@hookform/resolvers/zod';
import type { Meta, StoryFn, StoryObj } from '@storybook/react';
import { HttpResponse, http } from 'msw';
import { FormProvider, useForm } from 'react-hook-form';

const meta = {
  title: 'Components/Blocks/Commercial Lending/Enquiry/Add Person',
  component: AddPerson,
  decorators: [
    (Story: StoryFn) => {
      const methods = useForm<AddPersonSchemaType>({
        resolver: zodResolver(addPersonSchema),
        defaultValues: {
          selectExisting: false,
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
  tags: ['autodocs', 'blocks'],
  parameters: {
    design: {
      type: 'figma',
      url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?node-id=4214%3A156167&mode=dev',
    },
  },
} satisfies Meta<typeof AddPerson>;

export default meta;

type Story = StoryObj<typeof meta>;

export const Default: Story = {
  parameters: {
    mocks: [
      http.get('/applications/undefined/enquiry/key-contacts', () => {
        return HttpResponse.json(RoleDataFactory.examplePerson().createMany(5));
      }),
      http.get('/address-search/autocomplete', () => {
        return HttpResponse.json(SimpleAddressFactory.netley().createMany(8));
      }),
      http.get('/address-search/address-details', () => {
        return HttpResponse.json(AutocompleteAddressFactory.netley().create());
      }),
    ],
  },
};
