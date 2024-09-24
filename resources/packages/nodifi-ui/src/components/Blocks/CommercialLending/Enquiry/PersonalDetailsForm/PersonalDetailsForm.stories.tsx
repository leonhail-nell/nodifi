import { PersonalDetailsForm } from '@/components';
import { PersonalDetailsFormSchemaType, personalDetailsFormSchema } from '@/schemas';
import { AutocompleteAddressFactory, SimpleAddressFactory } from '@/utils/Factories';
import { zodResolver } from '@hookform/resolvers/zod';
import type { Meta, StoryFn, StoryObj } from '@storybook/react';
import { HttpResponse, http } from 'msw';
import { FormProvider, useForm } from 'react-hook-form';

const meta = {
  title: 'Components/Blocks/Commercial Lending/Enquiry/Personal Details Form',
  component: PersonalDetailsForm,
  decorators: [
    (Story: StoryFn) => {
      const methods = useForm<PersonalDetailsFormSchemaType, PersonalDetailsFormSchemaType>({
        resolver: zodResolver(personalDetailsFormSchema),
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
      url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?type=design&node-id=2826-156786&mode=design&t=E3Med52traEumke3-4',
    },
  },
} satisfies Meta<typeof PersonalDetailsForm>;

export default meta;

type Story = StoryObj<typeof meta>;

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
