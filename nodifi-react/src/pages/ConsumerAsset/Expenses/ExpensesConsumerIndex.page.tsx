import {
  ConsumerNoEntries,
  EditAccommodationExpensesDrawer,
  MonthlyLivingExpenses,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
} from '@/components';
import { useApplicants } from '@/hooks';
import { ExpensesSchemaType } from '@/schemas';
import { formatCurrency } from '@/utils';
import { Stack, Typography } from '@mui/material';
import { blue } from '@mui/material/colors';
import currency from 'currency.js';
import { useMemo } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';
import { expenses } from './Expenses.fixture';

export const ExpensesConsumerIndex = () => {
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
  const { application } = useParams();
  const navigate = useNavigate();
  const { data: applicants } = useApplicants(application, { useErrorBoundary: true });

  const values = methods.watch([
    'propertyExpenses',
    'utilitiesAndCommunications',
    'insurances',
    'education',
    'vehicleRunningCosts',
    'otherGeneralLiving',
  ]);

  // Adds all values from the form and returns a formatted currency string
  const totalExpenses = useMemo(() => {
    return formatCurrency(
      values.reduce(
        (acc, curr) =>
          acc.add(
            currency(
              Object.values(curr).reduce((acc, curr) => {
                return acc.add(currency(curr));
              }, currency(0))
            )
          ),
        currency(0)
      )
    );
  }, [values]);

  return (
    <PageContainer size={'lg'}>
      <PageHeader paddingX={{ xs: 2, sm: 0 }}>
        <PageTitle title="Monthly Household Living Expenses" />
      </PageHeader>

      <EditAccommodationExpensesDrawer applicants={applicants} />

      <PageContent>
        <FormProvider {...methods}>
          {expenses ? (
            <>
              <Stack
                direction={'row'}
                bgcolor={'theme.palette.primary'}
                justifyContent={'space-between'}
                paddingY={1.5}
                paddingX={2}
                marginBottom={4}
                sx={{ bgcolor: blue[50], borderRadius: 1 }}
              >
                <Typography>Total Monthly Living Expenses</Typography>

                <Typography variant={'body2'}>{totalExpenses}</Typography>
              </Stack>

              <Stack spacing={2}>
                <Stack direction={'row'} justifyContent={'space-between'} alignItems={'center'}>
                  <Typography variant="h4">Monthly Household Living Expenses</Typography>
                </Stack>

                <MonthlyLivingExpenses hideHeaderTotal />
              </Stack>
            </>
          ) : (
            <ConsumerNoEntries
              title="No Expenses Added."
              description="Add expenses to see a summary of the data collected."
              buttonLabel="Expenses"
              onClick={() => navigate(`/expenses/${application}/consumer/wizard`)}
              sx={{ paddingTop: { xs: 27, md: 0 } }}
            />
          )}
        </FormProvider>
      </PageContent>

      <PageActions
        primaryAction={{
          text: 'Next',
          onClick: () => undefined,
        }}
      />
    </PageContainer>
  );
};
