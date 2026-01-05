import { NavigationBack } from '@/components/common/NavigationBack.component';
import { zodResolver } from '@hookform/resolvers/zod';
import { Stack, Typography } from '@mui/material';
import { customerPortalPaths as paths } from '@nodifi/paths/apps/customer-portal.paths';
import {
  expensesSchema,
  ExpensesSchemaType,
  MonthlyLivingExpenses,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  UnsavedChangesDialog,
  useApplicationType,
  useEditMonthlyLivingExpensesForPerson,
  useMonthlyLivingExpensesForPerson,
  useNavigation,
  useNode,
  useNotifications,
  useValidatedParams,
} from '@nodifi/ui';
import { useCallback, useMemo, useRef } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate } from 'react-router';

const NodePersonExpenses = () => {
  const ignoreValidationBlockRef = useRef(false);
  const navigate = useNavigate();
  const { isIndividualForBusiness } = useApplicationType();
  const { application, structure, node: nodeId } = useValidatedParams(['application', 'structure', 'node']);
  const { onBackNavigation, backNavigationLabel } = useNavigation({
    onNavigate: () =>
      navigate(
        isIndividualForBusiness
          ? paths.applications.application.individual.guarantor.roleTree.structure.node.details.href(
              application,
              structure,
              nodeId
            )
          : paths.applications.application.business.entities.structure.node.details.href(application, structure, nodeId)
      ),
    navigateLabel: isIndividualForBusiness ? 'Guarantor Overview' : 'Entity Overview',
  });
  const { addNotification } = useNotifications();
  const { data: node } = useNode(application, nodeId);

  const entity = useMemo(() => node?.entity.id || '', [node]);

  const { data, isSuccess, isLoading } = useMonthlyLivingExpensesForPerson(application, entity);

  const { mutate: editMonthlyLivingExpenses } = useEditMonthlyLivingExpensesForPerson();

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
    formState: { isDirty, isValid },
  } = methods;

  const handleSave = useCallback(() => {
    if (!entity) {
      console.error('No Entity found');
      return;
    }

    if (isDirty && ignoreValidationBlockRef.current === false) {
      handleSubmit(
        (data) => {
          editMonthlyLivingExpenses(
            { application, person: entity, data },
            {
              onSuccess: () => {
                addNotification({ severity: 'success', title: 'Saved living expenses.' });
                navigate(
                  isIndividualForBusiness
                    ? paths.applications.application.individual.guarantor.roleTree.structure.node.details.href(
                        application,
                        structure,
                        nodeId
                      )
                    : paths.applications.application.business.entities.structure.node.details.href(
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
    isIndividualForBusiness,
    navigate,
    nodeId,
    structure,
  ]);

  return (
    <PageContainer size={'md'} disableGutters={false}>
      <UnsavedChangesDialog shouldBlock={() => !isValid && !ignoreValidationBlockRef.current} onNavigate={handleSave} />

      <PageHeader>
        <PageTitle
          startAdornment={<NavigationBack label={backNavigationLabel} onClick={onBackNavigation} />}
          title={'Monthly Expenses'}
        />
      </PageHeader>

      <PageContent isLoading={isLoading} spacing={2}>
        <Typography>Please enter your average monthly living expenses for your household.</Typography>

        <Stack marginX={-2}>
          <FormProvider {...methods}>
            <MonthlyLivingExpenses displayableExpenses={data?.displayableExpenses} />
          </FormProvider>
        </Stack>
      </PageContent>

      <PageActions
        primaryAction={{
          text: 'Save',
          onClick: () =>
            navigate(
              isIndividualForBusiness
                ? paths.applications.application.individual.guarantor.roleTree.structure.node.details.href(
                    application,
                    structure,
                    nodeId
                  )
                : paths.applications.application.business.entities.structure.node.details.href(
                    application,
                    structure,
                    nodeId
                  )
            ),
        }}
        secondaryAction={{
          text: 'Cancel',
          onClick: () => {
            ignoreValidationBlockRef.current = true;
            navigate(
              isIndividualForBusiness
                ? paths.applications.application.individual.guarantor.roleTree.structure.node.details.href(
                    application,
                    structure,
                    nodeId
                  )
                : paths.applications.application.business.entities.structure.node.details.href(
                    application,
                    structure,
                    nodeId
                  )
            );
          },
        }}
      />
    </PageContainer>
  );
};

export default NodePersonExpenses;
