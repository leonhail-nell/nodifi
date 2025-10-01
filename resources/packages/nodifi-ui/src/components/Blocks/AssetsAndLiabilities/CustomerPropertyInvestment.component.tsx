import Add from '@mui/icons-material/Add';
import { Button, Divider, Stack, ToggleButton, ToggleButtonGroup, Typography } from '@mui/material';
import { NodifiEnumKindsLiability } from '@nodifi/types';
import { useCallback, useMemo, useState } from 'react';
import { Control, useFieldArray, UseFormGetValues, UseFormSetValue, useFormState, useWatch } from 'react-hook-form';
import { MAX_LIABILITIES } from '../../../constants';
import { AssetsAndLiabilitiesPropertyInvestmentFormSchemaType } from '../../../schemas';
import { LayoutGrid } from '../../common/LayoutGrid/LayoutGrid';
import { LayoutGridItem } from '../../common/LayoutGrid/LayoutGridItem';
import { AddressField } from '../../Forms/AddressField/AddressField.component';
import { CurrencyField } from '../../Forms/CurrencyField.component';
import { FieldWrapper } from '../../Forms/FieldWrapper/FieldWrapper.component';
import { CustomerInvestmentPropertyIncomeForm } from './CustomerPropertyInvestmentIncome.component';
import { PropertyInvestmentLiabilityDetailsForm } from './PropertyInvestmentLiabilityDetailsForm.component';

type CustomerPropertyInvestmentProps = {
  applicants: App.ApplicationForms.RoleTree.Data.Responses.NodeData[];
  control: Control<AssetsAndLiabilitiesPropertyInvestmentFormSchemaType>;
  getValues: UseFormGetValues<AssetsAndLiabilitiesPropertyInvestmentFormSchemaType>;
  setValue: UseFormSetValue<AssetsAndLiabilitiesPropertyInvestmentFormSchemaType>;
};

export const CustomerPropertyInvestment = ({
  applicants,
  control,
  getValues,
  setValue,
}: CustomerPropertyInvestmentProps) => {
  const income = useWatch({
    control,
    name: 'income',
  });

  const { errors } = useFormState({ control });

  const {
    fields: liabilities,
    append: appendLiability,
    remove: removeLiability,
  } = useFieldArray({
    control,
    name: 'liabilities',
    keyName: '_id',
  });

  const [hasLoan, setHasLoan] = useState<boolean>(liabilities.length > 0);

  const handleAddLiability = useCallback(
    (liabilityKind: string) => {
      appendLiability({
        kind: liabilityKind,
        amountOwing: '',
        amountFinanced: '',
        financialInstitution: null,
        otherInstitution: '',
        toBePaidOut: null,
        paymentAmount: '',
        paymentFrequency: null,
      });
    },
    [appendLiability]
  );

  const handleRemoveLiability = useCallback(() => {
    setHasLoan(false);
    removeLiability();
  }, [setHasLoan, removeLiability]);

  const handleRemoveIncome = useCallback(() => {
    setValue('income', null);
  }, [setValue]);

  const handleAddIncome = useCallback(() => {
    setValue('income', {
      start: null,
      amount: '',
      frequency: null,
      split: {
        splitRentalIncome: false,
        primary: {
          percentage: '100',
          amount: getValues('income.amount'),
        },
      },
    });
  }, [setValue, getValues]);

  const isBelowMaximumLiabilities = useMemo(() => liabilities.length <= MAX_LIABILITIES, [liabilities]);

  return (
    <Stack flex={1} spacing={2}>
      <LayoutGrid spacing={1} breakPoints={{ xs: 12, md: 3 }}>
        <FieldWrapper
          label={'Asset Value'}
          fieldId={'assetValue'}
          error={!!errors.value}
          errorMessage={errors.value?.message}
          renderField={(error, id) => <CurrencyField id={id} control={control} error={error} name={'value'} />}
        />

        <LayoutGridItem breakPoints={{ xs: 12 }}>
          <AddressField fieldId={'address'} />
        </LayoutGridItem>

        <LayoutGridItem breakPoints={{ xs: 12, md: 3 }}>
          <FieldWrapper
            label={'Do you have a loan against this asset?'}
            fieldId={'hasLoan'}
            renderField={() => (
              <ToggleButtonGroup fullWidth exclusive size={'medium'} value={hasLoan}>
                <ToggleButton value={true} onChange={() => setHasLoan(true)}>
                  Yes
                </ToggleButton>
                <ToggleButton value={false} onChange={handleRemoveLiability}>
                  No
                </ToggleButton>
              </ToggleButtonGroup>
            )}
          />
        </LayoutGridItem>
      </LayoutGrid>

      {hasLoan && (
        <Stack spacing={1}>
          <Typography variant={'h3'}>Liability Details</Typography>

          {liabilities.length > 0 &&
            liabilities.map((liability, index) => (
              <PropertyInvestmentLiabilityDetailsForm
                index={index}
                key={liability.id || liability._id}
                liability={liability.kind}
                onRemoveLiability={() => removeLiability(index)}
                hideToBePaidOut
              />
            ))}

          <Divider />

          {isBelowMaximumLiabilities && (
            <Stack spacing={2} alignItems={'flex-start'}>
              <Typography color={'textSecondary'}>
                You can add additional loans against this asset if required.
              </Typography>

              <Stack direction={'row'} spacing={2}>
                <Button
                  key={NodifiEnumKindsLiability.LineOfCreditSecured}
                  variant={'light'}
                  startIcon={<Add />}
                  onClick={() => handleAddLiability(NodifiEnumKindsLiability.LineOfCreditSecured)}
                >
                  Line Of Credit
                </Button>
                <Button
                  key={NodifiEnumKindsLiability.MortgageInvestment}
                  variant={'light'}
                  startIcon={<Add />}
                  onClick={() => handleAddLiability(NodifiEnumKindsLiability.MortgageInvestment)}
                >
                  Mortgage
                </Button>
              </Stack>
            </Stack>
          )}
        </Stack>
      )}

      <Typography variant={'h3'}>Income Details</Typography>

      <LayoutGrid columnSpacing={3} breakPoints={{ xs: 12, md: 3 }}>
        <FieldWrapper
          label={'Do you currently receive rental income from this property?'}
          fieldId={'hasLoan'}
          labelProps={{ sx: { textWrap: { xs: 'wrap', md: 'nowrap' } } }}
          renderField={() => (
            <ToggleButtonGroup fullWidth exclusive size={'medium'} value={Boolean(income)}>
              <ToggleButton value={true} onChange={handleAddIncome}>
                Yes
              </ToggleButton>
              <ToggleButton value={false} onChange={handleRemoveIncome}>
                No
              </ToggleButton>
            </ToggleButtonGroup>
          )}
        />
      </LayoutGrid>

      {income && <CustomerInvestmentPropertyIncomeForm applicants={applicants} />}
    </Stack>
  );
};
