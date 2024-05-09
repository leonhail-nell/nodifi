import { AddBusiness } from '@/components';
import { CommercialEntitySchemaType, commercialEntityFormSchema } from '@/schemas';
import { RoleTreeBusinessEntityDataFactory } from '@/utils/Factories';
import { zodResolver } from '@hookform/resolvers/zod';
import type { Meta, StoryFn, StoryObj } from '@storybook/react';
import { FormProvider, useForm } from 'react-hook-form';

const meta = {
  title: 'Components/Blocks/Commercial Lending/Discover/Add Business',
  component: AddBusiness,
  decorators: [
    (Story: StoryFn) => {
      const methods = useForm<CommercialEntitySchemaType & { selectExisting: boolean }>({
        resolver: zodResolver(commercialEntityFormSchema),
        defaultValues: {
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
          selectExisting: false,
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
  tags: ['autodocs', 'blocks'],
  parameters: {
    design: {
      type: 'figma',
      url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?node-id=9575%3A103101&mode=dev',
    },
  },
} satisfies Meta<typeof AddBusiness>;

export default meta;

type Story = StoryObj<typeof meta>;

export const Default: Story = {
  args: {
    existingBusinessOptions: RoleTreeBusinessEntityDataFactory.createMany(10),
  },
};
