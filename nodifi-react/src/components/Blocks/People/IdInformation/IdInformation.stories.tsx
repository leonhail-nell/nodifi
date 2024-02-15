import type { StoryFn, StoryObj } from '@storybook/react';
import { FormProvider, useForm } from 'react-hook-form';
import { IdInformation } from './IdInformation.component';
import { IdInformationSchemaType } from './IdInformation.schema';

const meta = {
  title: 'Components/Blocks/People/ID Information',
  component: IdInformation,
  tags: ['components', 'people', 'autodocs', 'blocks'],
  decorators: [
    (Story: StoryFn) => {
      const methods = useForm<IdInformationSchemaType>({
        defaultValues: {
          driversLicense: {
            licenseNumber: '',
            expiryDate: undefined,
            state: undefined,
            cardNumber: '',
          },
          medicare: {
            number: '',
            expiryDate: undefined,
            cardPosition: '',
            cardType: undefined,
          },
          passport: {
            number: '',
            countryOfIssue: undefined,
            issueDate: undefined,
            expiryDate: undefined,
          },
          proofOfAge: {
            number: '',
            issuingState: undefined,
          },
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
  parameters: {
    design: {
      type: 'figma',
      url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?type=design&node-id=7057-122301&mode=design&t=Cepu0OfyuNHoaVIM-0',
    },
  },
};

type Story = StoryObj<typeof IdInformation>;

export default meta;

export const Default: Story = {
  args: {},
};
