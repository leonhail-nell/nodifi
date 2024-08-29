import { PageContainer } from '@/components';
import { NodifiEnumValuesApplicationType } from '@/types/enums';
import { IndividualDetailsDataFactory } from '@/utils/Factories';
import type { Meta, StoryObj } from '@storybook/react';
import { HttpResponse, http } from 'msw';
import { EnablementHeaderApplicationData } from '../EnablementHeader/EnablementHeader.fixtures';
import { IndividualDetails } from './IndividualDetails.component';

const IndividualDetailsData = IndividualDetailsDataFactory.createMany(2);

const meta = {
  component: IndividualDetails,
  title: 'Features/Enablement/Individual Details',
  decorators: [
    (Story) => (
      <PageContainer size={'xl'} disableGutters={false}>
        <Story />
      </PageContainer>
    ),
  ],
  parameters: {
    layout: 'centered',
    design: {
      type: 'figma',
      url: 'https://www.figma.com/design/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?node-id=29937-579869&t=Qlf7hD9augZE8iKp-0',
    },
    mocks: [
      http.get(`applications/${EnablementHeaderApplicationData.guid}/enablement/individual-details`, () => {
        return HttpResponse.json(IndividualDetailsData);
      }),
    ],
  },

  tags: ['features', 'Enablement', 'autodocs'],
} satisfies Meta<typeof IndividualDetails>;

type Story = StoryObj<typeof IndividualDetails>;

export default meta;

export const Default: Story = {
  args: {
    application: EnablementHeaderApplicationData.guid,
    applicationType: NodifiEnumValuesApplicationType.ConsumerIndividual,
  },
};
