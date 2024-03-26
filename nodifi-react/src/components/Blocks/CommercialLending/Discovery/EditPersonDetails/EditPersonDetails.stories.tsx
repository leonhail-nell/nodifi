import { EditPersonDetails } from '@/components';
import type { Meta, StoryObj } from '@storybook/react';
import { useState } from 'react';
import { FormProvider, useForm } from 'react-hook-form';

const meta = {
  title: 'Components/Blocks/Commercial Lending/Discover/Edit Person',
  component: EditPersonDetails,
  decorators: [
    () => {
      const methods = useForm({
        defaultValues: {
          peopleDetails: {
            firstname: '',
            middleName: '',
            lastname: '',
            dateOfBirth: '',
            phone: '',
            otherPhone: '',
            email: '',
            gender: '',
            maritalStatus: '',
          },
          dependants: {
            numberOfDependants: '',
            ageOfDependants: [],
          },
          citizenshipInformation: {
            primaryCountryOfCitizenship: '',
            secondaryCountryOfCitizenship: '',
            visa: '',
            visaExpiryDate: '',
          },
          idInformation: {
            driversLicence: {
              licenceNumber: '',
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
              state: undefined,
            },
            creditInformation: {
              comprehensiveCreditScore: '',
              oneScore: '',
              negativeDataScore: '',
              oneToOneScore: '',
              creditDefaults: undefined,
              bankruptcyClaimed: undefined,
              bankruptcyPart9: undefined,
              bankruptcyDeclaredDate: undefined,
              bankruptcyDischargedDate: undefined,
            },
          },
        },
        mode: 'onChange',
      });

      const [idOptions, setIdOptions] = useState({
        driversLicence: false,
        medicare: false,
        passport: false,
        proofOfAge: false,
      });

      return (
        <FormProvider {...methods}>
          <EditPersonDetails idOptionsState={idOptions} setIdOptionsState={setIdOptions} />
        </FormProvider>
      );
    },
  ],
  tags: ['autodocs', 'blocks'],
  parameters: {
    design: {
      type: 'figma',
      url: '',
    },
  },
} satisfies Meta<typeof EditPersonDetails>;

export default meta;

type Story = StoryObj<typeof meta>;

export const Default: Story = {
  args: {
    idOptionsState: {
      driversLicence: false,
      medicare: false,
      passport: false,
      proofOfAge: false,
    },
    setIdOptionsState: undefined,
  },
};
