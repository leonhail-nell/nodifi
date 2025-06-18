import { zodResolver } from '@hookform/resolvers/zod';
import { Autocomplete, Box, Stack, TextField } from '@mui/material';
import { useCallback, useMemo, useState } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useParams } from 'react-router-dom';
import { BaseDrawer, FieldWrapper, PageLoader } from '../../../components';
import { BankStatementToggleOptions, Modal } from '../../../constants';
import {
  useEditBankStatementMonthlyLivingExpenses,
  useGetMappedLivingExpenses,
  useModal,
  useMonthlyLivingExpenses,
  useNode,
} from '../../../hooks';
import { useNotifications } from '../../../providers';
import { BankStatementDataLivingExpensesSchemaType, bankStatementDataLivingExpensesSchema } from '../../../schemas';
import { BankStatementDataTable } from './BankStatementDataTable.component';

export const BankStatementDataDrawer = () => {
  const { application, node } = useParams();
  const { data: nodeData } = useNode(application, node);
  const [, close, isOpen] = useModal(Modal.BankStatementDataDrawer);
  const { data: mappedLivingExpensesData, isLoading } = useGetMappedLivingExpenses(
    application,
    !!application && isOpen
  );
  const [selected, setSelected] = useState<App.BankStatements.Data.Responses.MappedLivingExpenseData>();
  const { addNotification } = useNotifications();
  const { data: monthlyLivingExpensesData, isSuccess: isSuccessGetMonthlyLivingExpenses } =
    useMonthlyLivingExpenses(application);
  const { mutate: editMonthlyLivingExpenses } = useEditBankStatementMonthlyLivingExpenses();

  const methods = useForm<BankStatementDataLivingExpensesSchemaType>({
    mode: 'onBlur',
    resolver: zodResolver(bankStatementDataLivingExpensesSchema),
    ...(isSuccessGetMonthlyLivingExpenses && {
      values: {
        total: monthlyLivingExpensesData.total,
        propertyExpenses: {
          ...monthlyLivingExpensesData.propertyExpenses,
          ownerOccupiedPropertyMaintenanceToggle: BankStatementToggleOptions.current,
          ownerOccupiedCouncilRatesToggle: BankStatementToggleOptions.current,
          investmentPropertyMaintenanceToggle: BankStatementToggleOptions.current,
          investmentPropertyCouncilRatesToggle: BankStatementToggleOptions.current,
          bodyCorporateStrataLandTaxToggle: BankStatementToggleOptions.current,
        },
        utilitiesAndCommunications: {
          ...monthlyLivingExpensesData.utilitiesAndCommunications,
          electricityToggle: BankStatementToggleOptions.current,
          gasToggle: BankStatementToggleOptions.current,
          waterToggle: BankStatementToggleOptions.current,
          phoneAndInternetToggle: BankStatementToggleOptions.current,
          payTvAndStreamingServicesToggle: BankStatementToggleOptions.current,
        },
        insurances: {
          ...monthlyLivingExpensesData.insurances,
          homeAndContentsInsuranceToggle: BankStatementToggleOptions.current,
          motorVehicleInsuranceToggle: BankStatementToggleOptions.current,
          otherVehicleInsuranceToggle: BankStatementToggleOptions.current,
          healthInsuranceToggle: BankStatementToggleOptions.current,
          sicknessAccidentIncomeLifeInsuranceToggle: BankStatementToggleOptions.current,
          otherInsuranceToggle: BankStatementToggleOptions.current,
        },
        education: {
          ...monthlyLivingExpensesData.education,
          earlyChildhoodEducationToggle: BankStatementToggleOptions.current,
          publicSchoolingToggle: BankStatementToggleOptions.current,
          privateSchoolingToggle: BankStatementToggleOptions.current,
          higherEducationAndCoursesToggle: BankStatementToggleOptions.current,
        },
        vehicleRunningCosts: {
          ...monthlyLivingExpensesData.vehicleRunningCosts,
          motorVehicleRegistrationToggle: BankStatementToggleOptions.current,
          motorVehicleMaintenanceToggle: BankStatementToggleOptions.current,
          motorVehicleFuelToggle: BankStatementToggleOptions.current,
          otherVehicleRegistrationToggle: BankStatementToggleOptions.current,
          otherVehicleMaintenanceToggle: BankStatementToggleOptions.current,
          otherVehicleFuelToggle: BankStatementToggleOptions.current,
        },
        otherGeneralLiving: {
          ...monthlyLivingExpensesData.otherGeneralLiving,
          groceriesFoodAndAlcoholToggle: BankStatementToggleOptions.current,
          clothingAndPersonalCareToggle: BankStatementToggleOptions.current,
          medicalAndHealthToggle: BankStatementToggleOptions.current,
          recreationAndEntertainmentToggle: BankStatementToggleOptions.current,
          holidaysAndTravelToggle: BankStatementToggleOptions.current,
          gamblingToggle: BankStatementToggleOptions.current,
          publicTransportAndParkingToggle: BankStatementToggleOptions.current,
          petCareToggle: BankStatementToggleOptions.current,
          familyMaintenanceToggle: BankStatementToggleOptions.current,
          otherGeneralLivingToggle: BankStatementToggleOptions.current,
        },
      },
    }),
  });

  const {
    reset,
    handleSubmit,
    formState: { isDirty },
  } = methods;

  const handleChange = useCallback(
    (data: App.BankStatements.Data.Responses.MappedLivingExpenseData) => {
      setSelected(data);
      reset();
    },
    [setSelected, reset]
  );

  const handleApplyChanges = useCallback(() => {
    if (!application) {
      addNotification({ severity: 'error', title: 'Failed to save living expenses.' });
      return;
    }
    handleSubmit(
      (data) => {
        editMonthlyLivingExpenses(
          {
            application,
            person: nodeData?.entity.id,
            data,
          },
          {
            onSuccess: () => addNotification({ severity: 'success', title: 'Saved living expenses.' }),
            onError: () => addNotification({ severity: 'error', title: 'Failed to save living expenses.' }),
            onSettled: () => close(),
          }
        );
      },
      (errors) => {
        console.error(errors);
      }
    )();
  }, [addNotification, handleSubmit, close, editMonthlyLivingExpenses, application, nodeData?.entity.id]);

  const mappedLivingExpenses = useMemo(
    () => selected ?? mappedLivingExpensesData?.at(0),
    [mappedLivingExpensesData, selected]
  );

  if (!mappedLivingExpenses || isLoading) return;

  return (
    <BaseDrawer
      title={'Bank Statement Data'}
      open={isOpen}
      onClose={close}
      disableContentPadding
      primaryAction={{
        text: 'Apply Changes',
        onClick: handleApplyChanges,
        buttonProps: { disabled: !isDirty },
      }}
      secondaryAction={{
        text: 'Close',
        onClick: close,
      }}
      PaperProps={{
        sx: { overflow: 'hidden', width: { xs: '100%', sm: '95%', md: '80%', lg: '60%', xl: '60%' } },
      }}
    >
      <Stack px={3}>
        <FieldWrapper
          fieldId={'recipient'}
          label={'Bank Statement Data'}
          renderField={() => (
            <Autocomplete
              id={'bank-statement'}
              getOptionLabel={(option) => option.title}
              onChange={(_, data) => data && handleChange(data)}
              defaultValue={mappedLivingExpensesData?.at(0)}
              options={mappedLivingExpensesData ?? []}
              renderInput={(params) => <TextField {...params} />}
            />
          )}
        />
      </Stack>
      {isSuccessGetMonthlyLivingExpenses ? (
        <FormProvider {...methods}>
          <BankStatementDataTable
            monthlyLivingExpensesData={monthlyLivingExpensesData}
            bankStatementLivingExpenses={mappedLivingExpenses}
          />
        </FormProvider>
      ) : (
        <Stack alignItems={'center'} justifyContent={'center'}>
          <Box position={'relative'} height={44}>
            <PageLoader isLoading />
          </Box>
        </Stack>
      )}
    </BaseDrawer>
  );
};
