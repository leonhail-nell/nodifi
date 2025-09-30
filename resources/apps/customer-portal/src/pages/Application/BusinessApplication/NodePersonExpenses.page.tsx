import { NavigationBack } from '@/components/common/NavigationBack.component';
import { paths } from '@/routes/paths';
import { zodResolver } from '@hookform/resolvers/zod';
import { Stack, Typography } from '@mui/material';
import {
  expensesSchema,
  ExpensesSchemaType,
  MonthlyLivingExpenses,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  useEditMonthlyLivingExpensesForPerson,
  useMonthlyLivingExpensesForPerson,
  useNavigation,
  useNode,
  useNotifications,
} from '@nodifi/ui';
import { useCallback, useMemo } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';

const NodePersonExpenses = () => {
  const navigate = useNavigate();
  const { application, structure, node: nodeId } = useParams();
  const { onBackNavigation, backNavigationLabel } = useNavigation({
    onNavigate: () =>
      navigate(
        paths.applications.application.business.entities.structure.node.details.href(
          application || '',
          structure || '',
          nodeId || ''
        )
      ),
    navigateLabel: 'Person Overview',
  });
  const { addNotification } = useNotifications();
  const { data: node } = useNode(application, nodeId);

  const entity = useMemo(() => node?.entity.id || '', [node]);

  const { data, isSuccess, isLoading } = useMonthlyLivingExpensesForPerson(application, entity);

  const { mutate: editMonthlyLivingExpenses, isPending: updateLivingExpensesIsLoading } =
    useEditMonthlyLivingExpensesForPerson();

  const methods = useForm<ExpensesSchemaType>({
    defaultValues: {
      total: '',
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
    mode: 'onBlur',
    resolver: zodResolver(expensesSchema),
    ...(isSuccess && { values: data }),
  });
  const {
    handleSubmit,
    formState: { isDirty },
  } = methods;

  const handleSave = useCallback(() => {
    if (!application || !structure || !nodeId || !entity) {
      console.error('No application ID or entity found');
      return;
    }

    if (isDirty) {
      handleSubmit(
        (data) => {
          editMonthlyLivingExpenses(
            { application, person: entity, data },
            {
              onSuccess: () => {
                addNotification({ severity: 'success', title: 'Saved living expenses.' });
                navigate(
                  paths.applications.application.business.entities.structure.node.details.href(
                    application,
                    structure,
                    nodeId
                  )
                );
              },
              onError: () => addNotification({ severity: 'error', title: 'Failed to save living expenses.' }),
            }
          );
        },
        (errors) => console.error('Form errors: ', errors)
      )();
    }
  }, [
    addNotification,
    application,
    editMonthlyLivingExpenses,
    entity,
    handleSubmit,
    isDirty,
    navigate,
    nodeId,
    structure,
  ]);

  if (!application || !entity || !nodeId || !structure) {
    console.error('Missing required parameters: application, entity, node, or structure');

    return null;
  }

  return (
    <PageContainer size={'md'} disableGutters={false}>
      <PageHeader>
        <NavigationBack label={backNavigationLabel} onClick={onBackNavigation} />

        <PageTitle title={'Monthly Expenses'} />
      </PageHeader>

      <PageContent isLoading={isLoading} spacing={2}>
        <Typography>Please enter your average monthly living expenses for your household.</Typography>

        <Stack marginX={-2}>
          <FormProvider {...methods}>
            <MonthlyLivingExpenses />
          </FormProvider>
        </Stack>
      </PageContent>

      <PageActions
        primaryAction={{
          text: 'Save',
          onClick: handleSave,
          buttonProps: { loading: updateLivingExpensesIsLoading },
        }}
        secondaryAction={{
          text: 'Cancel',
          onClick: () =>
            navigate(
              paths.applications.application.business.entities.structure.node.details.href(
                application,
                structure,
                nodeId
              )
            ),
        }}
      />
    </PageContainer>
  );
};

export default NodePersonExpenses;
