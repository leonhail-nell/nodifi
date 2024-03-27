import { EquifaxReportRequestDetailsSchema } from '@/components';
// TODO: this EquifaxReportMethodEnum once the BE part is ready.
import { BaseDrawer } from '@/components';
import { Modal } from '@/constants';
import { useModal } from '@/hooks';
import { EquifaxReportMethodEnum } from '@/types';
import { EquifaxEnumsAddressType } from '@/types/enums';
import { AutocompleteAddressFactory, SimpleAddressFactory } from '@/utils/Factories';
import { zodResolver } from '@hookform/resolvers/zod';
import { Button, Typography } from '@mui/material';
import type { Meta, StoryFn, StoryObj } from '@storybook/react';
import { HttpResponse, http } from 'msw';
import { FormProvider, useForm } from 'react-hook-form';
import { z } from 'zod';
import { EquifaxReportRequestDetails } from './EquifaxReportRequestDetails.component';

const reportRequestDetailsSchema = z.object({
  reportRequestDetails: EquifaxReportRequestDetailsSchema,
});

const meta = {
  title: 'Equifax/Blocks/Equifax Report Request Details',
  tags: ['autodocs', 'blocks'],
  component: EquifaxReportRequestDetails,
  decorators: [
    (Story: StoryFn) => {
      const methods = useForm<EquifaxReportRequestDetails>({
        defaultValues: {
          reportRequestDetails: {
            reportMethod: EquifaxReportMethodEnum.PersonalDetails,
            currentAddress: {
              placeId: undefined,
              streetNumber: '',
              streetName: '',
              streetType: '',
              suburb: '',
              state: '',
              postcode: '',
              unitNumber: '',
              countryCode: 'AUS',
              type: EquifaxEnumsAddressType.Current,
              fullAddress: undefined,
            },
            previousAddress: {
              placeId: undefined,
              streetNumber: '',
              streetName: '',
              streetType: '',
              suburb: '',
              state: '',
              postcode: '',
              unitNumber: '',
              countryCode: 'AUS',
              type: EquifaxEnumsAddressType.Previous,
              fullAddress: undefined,
            },
          },
        },
        resolver: zodResolver(reportRequestDetailsSchema),
        mode: 'onChange',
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
      url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?type=design&node-id=15179-27753&mode=design&t=myxZ2lYbS12QHjHs-0',
    },
    mocks: [
      http.get('/address-search/autocomplete', () => {
        return HttpResponse.json(SimpleAddressFactory.netley().createMany(8));
      }),
      http.get('/address-search/address-details', () => {
        return HttpResponse.json(AutocompleteAddressFactory.netley().create());
      }),
    ],
  },
} satisfies Meta<typeof EquifaxReportRequestDetails>;

export default meta;

type Story = StoryObj<typeof meta>;

export const WithoutScoreseeker: Story = {
  args: {
    isScoreseeker: false,
  },
};

export const WithScoreseeker: Story = {
  args: {
    isScoreseeker: true,
  },
};

export const Drawer: Story = {
  decorators: [
    (Story: StoryFn) => {
      const methods = useForm<EquifaxReportRequestDetails>({
        defaultValues: {
          reportRequestDetails: {
            reportMethod: EquifaxReportMethodEnum.PersonalDetails,
            currentAddress: {
              placeId: undefined,
              streetNumber: '',
              streetName: '',
              streetType: '',
              suburb: '',
              state: '',
              postcode: '',
              unitNumber: '',
              countryCode: 'AUS',
              type: EquifaxEnumsAddressType.Current,
              fullAddress: undefined,
            },
            previousAddress: {
              placeId: undefined,
              streetNumber: '',
              streetName: '',
              streetType: '',
              suburb: '',
              state: '',
              postcode: '',
              unitNumber: '',
              countryCode: 'AUS',
              type: EquifaxEnumsAddressType.Previous,
              fullAddress: undefined,
            },
          },
        },
        resolver: zodResolver(reportRequestDetailsSchema),
        mode: 'onChange',
      });

      const [open, close, isOpen] = useModal(Modal.EquifaxEnableIntegrationModal);

      return (
        <FormProvider {...methods}>
          <Button component="button" variant="contained" color="primary" onClick={open}>
            <Typography variant="button">Request Details</Typography>
          </Button>

          <BaseDrawer
            open={isOpen}
            title={'Request Details'}
            onClose={() => close()}
            secondaryAction={{
              text: 'Cancel',
              onClick: () => close(),
              buttonProps: {
                variant: 'light',
              },
            }}
            PaperProps={{ sx: { maxWidth: 630, width: '100%' } }}
          >
            <Story />
          </BaseDrawer>
        </FormProvider>
      );
    },
  ],
  args: {
    breakPoints: { xs: 12, sm: 6 },
  },
};
