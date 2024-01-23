import {
  AccommodationExpenses,
  EditAccommodationExpensesDrawer,
  MonthlyLivingExpenses,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
} from '@/components';
import { ExpensesSchemaType } from '@/components/Blocks/Expenses/Expenses.schema';
import { Map } from '@mui/icons-material';
import { Button, Stack, Typography } from '@mui/material';
import { FormProvider, useForm } from 'react-hook-form';
import { Link, useParams } from 'react-router-dom';
import { expenses } from './Expenses.fixture';

export const ExpensesIndex = () => {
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
  const { application } = useParams();

  return (
    <PageContainer size={'lg'}>
      <PageHeader paddingX={{ xs: 2, sm: 0 }}>
        <PageTitle title="Expenses" />
      </PageHeader>

      <EditAccommodationExpensesDrawer />

      <PageContent>
        <FormProvider {...methods}>
          <Stack spacing={2}>
            <Typography variant="h4">Accommodation Expenses</Typography>

            <AccommodationExpenses expenses={expenses} />

            <Stack direction={'row'} justifyContent={'space-between'} alignItems={'center'}>
              <Typography variant="h4">Monthly Household Living Expenses</Typography>

              <Link to={`/expenses/${application}/wizard`}>
                <Button variant="light" onClick={() => methods.reset()} startIcon={<Map />}>
                  Guided Form
                </Button>
              </Link>
            </Stack>

            <MonthlyLivingExpenses />
          </Stack>
        </FormProvider>
      </PageContent>

      <PageActions
        primaryAction={{
          text: 'Next',
          onClick: () => undefined,
        }}
        tertiaryAction={{
          text: 'Back',
          onClick: () => undefined,
        }}
      />
    </PageContainer>
  );
};
