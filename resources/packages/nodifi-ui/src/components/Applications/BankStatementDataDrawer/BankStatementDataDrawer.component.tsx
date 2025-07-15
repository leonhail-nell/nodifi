import { zodResolver } from '@hookform/resolvers/zod';
import { Autocomplete, Stack, TextField } from '@mui/material';
import { useCallback, useEffect, useState } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useParams } from 'react-router-dom';
import { BaseDrawer, FieldWrapper } from '../../../components';
import { BankStatementToggleOptions, Modal } from '../../../constants';
import {
  useEditBankStatementMonthlyLivingExpenses,
  useGetMappedLivingExpenses,
  useModal,
  useNode,
} from '../../../hooks';
import { useNotifications } from '../../../providers';
import {
  bankStatementDataLivingExpensesSchema,
  BankStatementDataLivingExpensesSchemaType,
  ExpensesSchemaType,
} from '../../../schemas';
import { BankStatementDataTable } from './BankStatementDataTable.component';

export const BankStatementDataDrawer = ({ monthlyLivingExpenses }: { monthlyLivingExpenses: ExpensesSchemaType }) => {
  const { application, node } = useParams();
  const { data: nodeData } = useNode(application, node);
  const [, close, isOpen] = useModal(Modal.BankStatementDataDrawer);
  const [selected, setSelected] = useState<App.BankStatements.Data.Responses.MappableBankStatementRequestData[]>([]);
  const { addNotification } = useNotifications();
  const { data: mappedLivingExpensesData } = useGetMappedLivingExpenses(
    application,
    selected.map((item) => item.id),
    !!application && isOpen
  );
  const { mutate: editMonthlyLivingExpenses } = useEditBankStatementMonthlyLivingExpenses();
  const methods = useForm<BankStatementDataLivingExpensesSchemaType>({
    mode: 'onBlur',
    resolver: zodResolver(bankStatementDataLivingExpensesSchema),
    values: {
      total: monthlyLivingExpenses.total,
      propertyExpenses: {
        ...monthlyLivingExpenses.propertyExpenses,
        ownerOccupiedPropertyMaintenanceToggle: BankStatementToggleOptions.current,
        ownerOccupiedCouncilRatesToggle: BankStatementToggleOptions.current,
        investmentPropertyMaintenanceToggle: BankStatementToggleOptions.current,
        investmentPropertyCouncilRatesToggle: BankStatementToggleOptions.current,
        bodyCorporateStrataLandTaxToggle: BankStatementToggleOptions.current,
      },
      utilitiesAndCommunications: {
        ...monthlyLivingExpenses.utilitiesAndCommunications,
        electricityToggle: BankStatementToggleOptions.current,
        gasToggle: BankStatementToggleOptions.current,
        waterToggle: BankStatementToggleOptions.current,
        phoneAndInternetToggle: BankStatementToggleOptions.current,
        payTvAndStreamingServicesToggle: BankStatementToggleOptions.current,
      },
      insurances: {
        ...monthlyLivingExpenses.insurances,
        homeAndContentsInsuranceToggle: BankStatementToggleOptions.current,
        motorVehicleInsuranceToggle: BankStatementToggleOptions.current,
        otherVehicleInsuranceToggle: BankStatementToggleOptions.current,
        healthInsuranceToggle: BankStatementToggleOptions.current,
        sicknessAccidentIncomeLifeInsuranceToggle: BankStatementToggleOptions.current,
        otherInsuranceToggle: BankStatementToggleOptions.current,
      },
      education: {
        ...monthlyLivingExpenses.education,
        earlyChildhoodEducationToggle: BankStatementToggleOptions.current,
        publicSchoolingToggle: BankStatementToggleOptions.current,
        privateSchoolingToggle: BankStatementToggleOptions.current,
        higherEducationAndCoursesToggle: BankStatementToggleOptions.current,
      },
      vehicleRunningCosts: {
        ...monthlyLivingExpenses.vehicleRunningCosts,
        motorVehicleRegistrationToggle: BankStatementToggleOptions.current,
        motorVehicleMaintenanceToggle: BankStatementToggleOptions.current,
        motorVehicleFuelToggle: BankStatementToggleOptions.current,
        otherVehicleRegistrationToggle: BankStatementToggleOptions.current,
        otherVehicleMaintenanceToggle: BankStatementToggleOptions.current,
        otherVehicleFuelToggle: BankStatementToggleOptions.current,
      },
      otherGeneralLiving: {
        ...monthlyLivingExpenses.otherGeneralLiving,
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
  });

  const {
    reset,
    handleSubmit,
    formState: { isDirty },
  } = methods;

  const handleChange = useCallback(
    (data: App.BankStatements.Data.Responses.MappableBankStatementRequestData[]) => {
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

  useEffect(() => {
    if (mappedLivingExpensesData?.mappableRequests[0] && !selected.length) {
      handleChange([mappedLivingExpensesData?.mappableRequests[0]]);
    }
  }, [mappedLivingExpensesData, handleChange, selected]);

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
              multiple
              filterSelectedOptions
              getOptionLabel={(option) => option.title}
              onChange={(_, data) => handleChange(data)}
              isOptionEqualToValue={(option, value) => option.id === value.id}
              options={mappedLivingExpensesData?.mappableRequests ?? []}
              renderInput={(params) => <TextField {...params} />}
              value={selected}
            />
          )}
        />
      </Stack>
      <FormProvider {...methods}>
        <BankStatementDataTable
          monthlyLivingExpensesData={monthlyLivingExpenses}
          bankStatementLivingExpenses={mappedLivingExpensesData?.mappedLivingExpenses}
        />
      </FormProvider>
    </BaseDrawer>
  );
};
