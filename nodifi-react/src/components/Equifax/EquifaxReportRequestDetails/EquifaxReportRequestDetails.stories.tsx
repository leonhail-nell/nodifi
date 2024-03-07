import { EquifaxReportRequestDetailsSchema } from '@/components';
import { EquifaxThemeProvider } from '@/themes';
// TODO: this EquifaxReportMethodEnum once the BE part is ready.
import { EquifaxReportMethodEnum } from '@/types';
import { AutocompleteAddressFactory, SimpleAddressFactory } from '@/utils/Factories';
import { zodResolver } from '@hookform/resolvers/zod';
import type { Meta, StoryFn, StoryObj } from '@storybook/react';
import { HttpResponse, http } from 'msw';
import { FormProvider, useForm } from 'react-hook-form';
import { z } from 'zod';
import { EquifaxReportRequestDetails } from './EquifaxReportRequestDetails.component';

const reportRequestDetailsSchema = z.object({
  reportRequestDetails: EquifaxReportRequestDetailsSchema,
});

const meta = {
  title: 'Equifax/Equifax Report Request Details',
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
              streetNumber: '12',
              streetName: 'Marion',
              streetType: 'Road',
              suburb: 'Netley',
              state: 'South Australia',
              postcode: '5037',
              fullAddress: 'Level 1a/262 Marion Rd, Netley SA 5037',
            },
            previousAddress: {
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
        resolver: zodResolver(reportRequestDetailsSchema),
        mode: 'onChange',
      });

      return (
        <EquifaxThemeProvider>
          <FormProvider {...methods}>
            <Story />
          </FormProvider>
        </EquifaxThemeProvider>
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
