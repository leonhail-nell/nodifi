import { MonthlyLivingExpenses } from '@/components';
import { ExpensesSchemaType } from '@/schemas';
import type { Meta, StoryFn, StoryObj } from '@storybook/react';
import { FormProvider, useForm } from 'react-hook-form';

const meta = {
  title: 'Components/Blocks/Expenses/Monthly Living Expenses',
  component: MonthlyLivingExpenses,
  tags: ['autodocs', 'blocks'],
  parameters: {
    design: {
      type: 'figma',
      url: 'https://www.figma.com/file/oXRCluHx6Z8Au1KqOrurfN/Mui-Frontend?type=design&node-id=6227-251218&mode=design&t=gsXL3aDB5CCSUp5M-0',
    },
  },
  decorators: [
    (Story: StoryFn) => {
      const methods = useForm<ExpensesSchemaType>({
        defaultValues: {
          propertyExpenses: {
            ownerOccupiedPropertyMaintenance: '',
            ownerOccupiedCouncilRates: '',
            investmentPropertyMaintenance: '',
            investmentPropertyCouncilRates: '',
            bodyCorporateStrataLandTax: '',
          },
          utilitiesAndCommunications: {
            electricity: '',
            gas: '',
            water: '',
            phoneAndInternet: '',
            payTvAndStreamingServices: '',
          },
          insurances: {
            homeAndContentsInsurance: '',
            motorVehicleInsurance: '',
            otherVehicleInsurance: '',
            healthInsurance: '',
            sicknessAccidentIncomeLifeInsurance: '',
            otherInsurance: '',
          },
          education: {
            earlyChildhoodEducation: '',
            publicSchooling: '',
            privateSchooling: '',
            higherEducationAndCourses: '',
          },
          vehicleRunningCosts: {
            motorVehicleRegistration: '',
            motorVehicleMaintenance: '',
            motorVehicleFuel: '',
            otherVehicleRegistration: '',
            otherVehicleMaintenance: '',
            otherVehicleFuel: '',
          },
          otherGeneralLiving: {
            groceriesFoodAndAlcohol: '',
            clothingAndPersonalCare: '',
            medicalAndHealth: '',
            recreationAndEntertainment: '',
            holidaysAndTravel: '',
            gambling: '',
            publicTransportAndParking: '',
            petCare: '',
            familyMaintenance: '',
            otherGeneralLiving: '',
          },
        },
      });
      return (
        <FormProvider {...methods}>
          <Story />
        </FormProvider>
      );
    },
  ],
} satisfies Meta<typeof MonthlyLivingExpenses>;

export default meta;

type Story = StoryObj<typeof meta>;

export const Default: Story = {};
