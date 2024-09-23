import { VendorDetails } from '@/components';
import { vendorDetailsSchema } from '@/schemas';
import { zodResolver } from '@hookform/resolvers/zod';
import { Button } from '@mui/material';
import type { StoryFn, StoryObj } from '@storybook/react';
import { FormProvider, useForm } from 'react-hook-form';
import z from 'zod';

const vendorDetailsStorySchema = z.object({
  vendorDetails: vendorDetailsSchema,
});

const meta = {
  title: 'Components/Blocks/Securities/Vendor Details',
  component: VendorDetails,
  tags: ['components', 'securities', 'autodocs', 'blocks'],
  decorators: [
    (Story: StoryFn) => {
      const methods = useForm<VendorDetails>({
        resolver: zodResolver(vendorDetailsStorySchema),
        defaultValues: {
          vendorDetails: {
            vendorFound: true,
            vendorType: undefined,
            vendorBusiness: '',
            vendorAddress: {
              placeId: '',
              streetNumber: '',
              streetName: '',
              streetType: '',
              suburb: '',
              state: '',
              postcode: '',
              fullAddress: '',
            },
            name: '',
            phone: '',
            email: '',
          },
        },
        mode: 'onBlur',
      });
      return (
        <FormProvider {...methods}>
          <Story />
          <Button onClick={() => methods.trigger('vendorDetails')}>Validate</Button>
        </FormProvider>
      );
    },
  ],
  parameters: {
    design: {
      type: 'figma',
      url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?type=design&node-id=1801-173785&mode=dev',
    },
  },
};

type Story = StoryObj<typeof VendorDetails>;

export default meta;

export const Default: Story = {
  args: {},
};
