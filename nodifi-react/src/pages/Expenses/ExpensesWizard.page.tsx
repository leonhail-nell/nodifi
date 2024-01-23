import {
  EducationExpenses,
  ExpenseHeading,
  InsuranceExpenses,
  NavigationBack,
  OtherGeneralLivingExpenses,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  PropertyExpenses,
  Steps,
  UtilitiesAndCommunicationExpenses,
  VehicleRunningCostExpenses,
} from '@/components';
import { ExpensesSchemaType } from '@/components/Blocks/Expenses/Expenses.schema';
import { useStepper } from '@/hooks';
import { Box, Stack, Typography } from '@mui/material';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';

type Step = {
  isValid: () => boolean | Promise<boolean | undefined> | void;
  back?: () => void;
  subtitle: string;
  onNext?: () => void;
  nextLabel?: string;
};

export const ExpensesWizardSteps = {
  propertyExpenses: 'propertyExpenses',
  utilityAndCommunications: 'utilityAndCommunications',
  insurances: 'insurances',
  education: 'education',
  vehicleRunningCosts: 'vehicleRunningCosts',
  otherGeneralLiving: 'otherGeneralLiving',
} as const;

export type ExpensesWizardStepsType = keyof typeof ExpensesWizardSteps;

export type ExpensesWizardStepper = {
  [Key in ExpensesWizardStepsType]: Step;
};

export const ExpensesWizard = ({ consumer = false }: { consumer?: boolean }) => {
  const methods = useForm<ExpensesSchemaType>({
    defaultValues: {
      propertyExpenses: {
        ownerOccupiedPropertyMaintenance: '',
        ownerOccupiedCouncilRates: '',
        investmentPropertyMaintenance: '',
        investmentPropertyCouncilRates: '',
        corporateStrataAndLandTax: '',
      },
      utilitiesAndCommunications: {
        electricity: '',
        gas: '',
        water: '',
        phoneAndInternet: '',
        payTVandSteamingServices: '',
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
        holidayAndTravel: '',
        gambling: '',
        publicTransportAndParking: '',
        petCare: '',
        familyMaintenance: '',
        otherGeneralLiving: '',
      },
    },
  });
  const stepper = useStepper<ExpensesWizardStepper>({
    propertyExpenses: {
      isValid: () => true,
      subtitle: 'Property Expenses',
      back: () => true,
    },
    utilityAndCommunications: {
      isValid: () => true,
      subtitle: 'Utilities & Communications',
      back: () => true,
    },
    insurances: {
      back: () => {},
      subtitle: 'Insurances',
      isValid: () => true,
    },
    education: {
      subtitle: 'Education',
      isValid: () => true,
    },
    vehicleRunningCosts: {
      subtitle: 'Vehicle Running Costs',
      isValid: () => true,
    },
    otherGeneralLiving: {
      subtitle: 'Other General Living',
      isValid: () => true,
    },
  });
  const navigator = useNavigate();
  const { application } = useParams();

  const handleNavigateBack = () => {
    if (stepper.isFirst) {
      const route = consumer ? `/expenses/${application}/consumer` : `/expenses/${application}`;

      navigator(route);

      return;
    }
    stepper.goToPrevious();
  };

  return (
    <PageContainer size={consumer ? 'md' : 'lg'}>
      <PageHeader paddingX={{ xs: 2, sm: 0 }}>
        <NavigationBack buttonProps={{ onClick: handleNavigateBack }} />

        <PageTitle
          title="Living Expenses"
          subtitle={stepper.current.subtitle}
          subaction={<Steps index={stepper.index} steps={6} />}
        />
      </PageHeader>

      <PageContent>
        <Stack spacing={3}>
          {consumer && (
            <Box paddingX={{ xs: 2, sm: 0 }}>
              <Typography variant="body2">Enter the amount you would spend on the following per month.</Typography>
            </Box>
          )}

          <Box>
            {!consumer && <ExpenseHeading title={'Type'} value={'Monthly Total'} background />}
            <FormProvider {...methods}>
              {stepper.isCurrent('propertyExpenses') && <PropertyExpenses footerTotal />}
              {stepper.isCurrent('utilityAndCommunications') && <UtilitiesAndCommunicationExpenses footerTotal />}
              {stepper.isCurrent('insurances') && <InsuranceExpenses footerTotal />}
              {stepper.isCurrent('education') && <EducationExpenses footerTotal />}
              {stepper.isCurrent('vehicleRunningCosts') && <VehicleRunningCostExpenses footerTotal />}
              {stepper.isCurrent('otherGeneralLiving') && <OtherGeneralLivingExpenses footerTotal />}
            </FormProvider>
          </Box>
        </Stack>
      </PageContent>

      <PageActions
        primaryAction={{
          text: stepper.current.nextLabel ?? 'Next',
          onClick: () => stepper.goToNext(),
        }}
        {...(!stepper.isFirst && {
          tertiaryAction: {
            text: 'Back',
            onClick: () => stepper.goToPrevious(),
          },
        })}
      />
    </PageContainer>
  );
};
