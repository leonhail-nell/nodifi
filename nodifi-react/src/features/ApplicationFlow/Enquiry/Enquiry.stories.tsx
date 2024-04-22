import { useRouter } from '@/hooks';
import { enquiryRoutes } from '@/routes';
import {
  AutocompleteAddressFactory,
  CommercialEntityDataFactory,
  KeyContactDataFactory,
  SimpleAddressFactory,
} from '@/utils/Factories';
import { CommercialLenderDataFactory } from '@/utils/Factories/data/applicationForms/Enquiry/commercialLenderDataFactory';
import { EnquiryDataFactory } from '@/utils/Factories/data/applicationForms/Enquiry/enquiryDataFactory';
import type { Meta, StoryObj } from '@storybook/react';
import { HttpResponse, http } from 'msw';
import { RouteObject, RouterProvider } from 'react-router-dom';
import { Enquiry } from './Enquiry.component';

const AppId = 'b6f96670-11bd-3208-ad85-45b300577aaf';

const routes = (): RouteObject[] => [
  {
    path: '/v2/applications/:application',
    children: enquiryRoutes(),
  },
];

const EnquiryDecorator = () => {
  const router = useRouter(routes(), [`/v2/applications/${AppId}/enquiry`], true);

  return <RouterProvider router={router} />;
};

const meta = {
  title: 'Application Steps/Commercial Lending/Enquiry',
  component: Enquiry,
  tags: ['features', 'enquiry', 'autodocs'],
} satisfies Meta<typeof Enquiry>;

type Story = StoryObj<typeof meta>;

export default meta;

export const WithoutInitialState: Story = {
  decorators: [EnquiryDecorator],
  parameters: {
    mocks: [
      http.get('/applications/b6f96670-11bd-3208-ad85-45b300577aaf/forms/enquiry', () => {
        return HttpResponse.json({
          keyContacts: [],
          primaryBorrower: null,
          lendersBanking: {
            primaryBank: null,
            otherLenders: [],
            yearsWithPrimaryBank: '',
            financialConduct: null,
            atoConduct: null,
          },
          questionBlock: {
            initialRequirements: '',
            customerBackground: '',
            businessStrategy: '',
            numberOfEmployees: '',
          },
        });
      }),
      http.get('/commercial-lenders', () => {
        return HttpResponse.json(CommercialLenderDataFactory.createMany(8));
      }),
      http.get('/applications/b6f96670-11bd-3208-ad85-45b300577aaf/forms/enquiry/commercial-entities', () => {
        return HttpResponse.json(CommercialEntityDataFactory.createMany(6));
      }),
      http.get('/applications/b6f96670-11bd-3208-ad85-45b300577aaf/key-contact/undefined', () => {
        return HttpResponse.json(null);
      }),
      http.get('/applications/b6f96670-11bd-3208-ad85-45b300577aaf/business/undefined', () => {
        return HttpResponse.json(null);
      }),
      http.get('/address-search/address-details', () => {
        return HttpResponse.json(AutocompleteAddressFactory.netley().create());
      }),
      http.get('/address-search/autocomplete', () => {
        return HttpResponse.json(SimpleAddressFactory.netley().createMany(8));
      }),
    ],
  },
};

export const WithInitialState: Story = {
  decorators: [EnquiryDecorator],
  parameters: {
    mocks: [
      http.get('/applications/b6f96670-11bd-3208-ad85-45b300577aaf/forms/enquiry', () => {
        return HttpResponse.json(EnquiryDataFactory.withKeyContacts(3).withPrimaryBorrower().create());
      }),
      http.get('/applications/b6f96670-11bd-3208-ad85-45b300577aaf/forms/enquiry/key-contacts/*', () => {
        return HttpResponse.json(KeyContactDataFactory.create());
      }),
      http.delete('/applications/b6f96670-11bd-3208-ad85-45b300577aaf/forms/enquiry/key-contacts/*', () => {
        return HttpResponse.json(null);
      }),
      http.get('/commercial-lenders', () => {
        return HttpResponse.json(CommercialLenderDataFactory.createMany(8));
      }),
      http.get('/applications/b6f96670-11bd-3208-ad85-45b300577aaf/forms/enquiry/commercial-entities', () => {
        return HttpResponse.json(CommercialEntityDataFactory.createMany(6));
      }),
      http.get('/applications/b6f96670-11bd-3208-ad85-45b300577aaf/forms/enquiry/business/*', () => {
        return HttpResponse.json(CommercialEntityDataFactory.create());
      }),
      http.get('/address-search/address-details', () => {
        return HttpResponse.json(AutocompleteAddressFactory.netley().create());
      }),
      http.get('/address-search/autocomplete', () => {
        return HttpResponse.json(SimpleAddressFactory.netley().createMany(8));
      }),
    ],
  },
};
