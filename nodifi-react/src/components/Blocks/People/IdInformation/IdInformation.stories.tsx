import { zodResolver } from '@hookform/resolvers/zod';
import type { StoryObj } from '@storybook/react';
import { useState } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { z } from 'zod';
import { IdInformation } from './IdInformation.component';
import { idInformationSchema } from './IdInformation.schema';

const idInformationStorySchema = z.object({
  idInformation: idInformationSchema,
});

const meta = {
  title: 'Components/Blocks/People/ID Information',
  component: IdInformation,
  tags: ['components', 'people', 'autodocs', 'blocks'],
  decorators: [
    () => {
      const methods = useForm<IdInformation>({
        defaultValues: {
          idInformation: {
            driversLicense: {
              licenseNumber: '',
              expiryDate: undefined,
              state: undefined,
              cardNumber: '',
            },
            medicare: {
              number: '',
              cardPosition: '',
              expiryDate: undefined,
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
        },
        mode: 'onBlur',
        resolver: zodResolver(idInformationStorySchema),
      });
      const [idOptions, setIdOptions] = useState({
        driversLicense: false,
        medicare: false,
        passport: false,
        proofOfAge: false,
      });

      return (
        <FormProvider {...methods}>
          <IdInformation state={idOptions} stateSetter={setIdOptions} />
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
