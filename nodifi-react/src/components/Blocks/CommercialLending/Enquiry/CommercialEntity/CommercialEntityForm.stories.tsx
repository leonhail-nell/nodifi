import { CommercialEntityForm, commercialEntityFormSchema } from '@/components';
import { AutocompleteAddressFactory, SimpleAddressFactory } from '@/utils/Factories';
import { zodResolver } from '@hookform/resolvers/zod';
import type { Meta, StoryFn, StoryObj } from '@storybook/react';
import { HttpResponse, http } from 'msw';
import { FormProvider, useForm } from 'react-hook-form';
import { z } from 'zod';

const commercialDetailsStorySchema = z.object({
  commercialEntity: commercialEntityFormSchema,
});

const meta = {
  title: 'Components/Blocks/Commercial Lending/Enquiry/Commercial Entity',
  component: CommercialEntityForm,
  decorators: [
    (Story: StoryFn) => {
      const methods = useForm<CommercialEntityForm>({
        defaultValues: {
          commercialEntity: {
            entityType: undefined,
            abn: '',
            acn: '',
            legalEntityName: '',
            businessName: '',
            industry: null,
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
            website: '',
            abnRegistrationDate: null,
            gstRegistrationDate: null,
            businessNotes: '',
          },
        },
        resolver: zodResolver(commercialDetailsStorySchema),
        mode: 'onChange',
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
      url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?type=design&node-id=4353-176779&mode=dev',
    },
  },
} satisfies Meta<typeof CommercialEntityForm>;

export default meta;

type Story = StoryObj<typeof meta>;

export const WithData: Story = {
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
