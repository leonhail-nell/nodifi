import { Autocomplete, Stack, TextField, Typography } from '@mui/material';
import {
  EnumsApplicationsProductType,
  NodifiEnumValuesPaymentTerm,
  TypeOfEnumsApplicationsProductType,
} from '@nodifi/types';
import { useCallback, useMemo } from 'react';
import {
  Control,
  Controller,
  UseFormGetValues,
  UseFormRegister,
  UseFormReset,
  UseFormResetField,
  UseFormSetValue,
  useFormState,
  useWatch,
} from 'react-hook-form';
import { LayoutContext, LenderComparisonDefaultFormValues, Modal, productTypeOptions } from '../../../../constants';
import { useModal } from '../../../../hooks';
import { QuoteFormSchemaType } from '../../../../schemas';
import { BaseDrawer } from '../../../common/BaseDrawer/BaseDrawer.component';
import { FieldWrapper } from '../../../Forms/FieldWrapper/FieldWrapper.component';
import { ApplicantSituationForm } from '../../ApplicantSituationForm.component';
import { ApplicantSituationFormCommercial } from '../../ApplicantSituationFormCommercial.component';
import { AssetInformationForm } from '../../AssetInformationForm.component';
import { LoanRequirementsForm } from '../../LoanRequirementsForm.component';

interface EditAssetDetailsDrawerProps {
  quote?: QuoteFormSchemaType;
  control: Control<QuoteFormSchemaType>;
  getValues: UseFormGetValues<QuoteFormSchemaType>;
  register: UseFormRegister<QuoteFormSchemaType>;
  reset: UseFormReset<QuoteFormSchemaType>;
  resetField: UseFormResetField<QuoteFormSchemaType>;
  setValue: UseFormSetValue<QuoteFormSchemaType>;
  onSave: (quote: QuoteFormSchemaType) => void;
}

export const EditQuoteSetupDrawer = ({
  quote,
  control,
  getValues,
  onSave,
  register,
  reset,
  resetField,
  setValue,
}: EditAssetDetailsDrawerProps) => {
  const [, closeEditQuoteSetupDrawer, editQuoteSetupDrawer] = useModal(Modal.EditQuoteSetupDrawer);
  const productType = useWatch({ control, name: 'type' });
  const { isDirty } = useFormState({ control });

  const handleSave = useCallback(() => {
    onSave(structuredClone(getValues()));
  }, [getValues, onSave]);

  const handleClose = useCallback(() => {
    if (isDirty) {
      reset(quote);
    }

    closeEditQuoteSetupDrawer();
  }, [isDirty, closeEditQuoteSetupDrawer, reset, quote]);

  const handleProductTypeChange = useCallback(
    (value: TypeOfEnumsApplicationsProductType) => {
      if (value === EnumsApplicationsProductType.ChattelMortgageSSA) {
        setValue('loanRequirements.paymentTerms', NodifiEnumValuesPaymentTerm.InAdvance);
        setValue('applicantSituationCommercial', LenderComparisonDefaultFormValues.applicantSituationCommercial);
        return;
      }
      setValue('applicantSituation', LenderComparisonDefaultFormValues.applicantSituation);
    },
    [setValue]
  );

  const isCommercial = useMemo(() => productType === EnumsApplicationsProductType.ChattelMortgageSSA, [productType]);

  return (
    <BaseDrawer
      title={'Edit Quote Setup'}
      open={editQuoteSetupDrawer}
      onClose={handleClose}
      primaryAction={{
        text: 'Run Quote',
        onClick: handleSave,
      }}
      secondaryAction={{
        text: 'Cancel',
        onClick: handleClose,
        buttonProps: {
          variant: 'light',
        },
      }}
      slotProps={{
        paper: {
          sx: {
            overflow: 'hidden',
            width: { xs: '100%', sm: '95%', md: '65%', lg: '65%', xl: '65%' },
          },
        },
      }}
    >
      <Stack spacing={2}>
        <Stack
          direction={'row'}
          spacing={3}
          padding={2}
          alignItems={'center'}
          sx={(theme) => ({
            backgroundColor: theme.palette.grey[100],
            borderRadius: 1,
          })}
        >
          <Typography variant={'body2'}>Product Type</Typography>
          <Stack width={370}>
            <FieldWrapper
              fieldId={'type'}
              disableHelperText
              renderField={(error) => (
                <Controller
                  control={control}
                  name={'type'}
                  render={({ field: { onChange, value, ...field } }) => (
                    <Autocomplete
                      id={'type'}
                      onChange={(_, data) => {
                        onChange(data?.value);
                        handleProductTypeChange(data?.value);
                      }}
                      value={productTypeOptions.find((option) => option.value === value)}
                      isOptionEqualToValue={(option, value) => option.value === value.value}
                      options={productTypeOptions}
                      disableClearable
                      renderInput={(params) => (
                        <TextField
                          {...params}
                          {...field}
                          sx={{ backgroundColor: 'white' }}
                          error={error}
                          variant={'outlined'}
                        />
                      )}
                    />
                  )}
                />
              )}
            />
          </Stack>
        </Stack>
        <Typography variant={'h4'}>Asset Details</Typography>
        <AssetInformationForm
          control={control}
          layoutContext={LayoutContext.drawer}
          setValue={setValue}
          register={register}
          resetField={resetField}
          getValues={getValues}
        />
        <Typography variant={'h4'}>Loan Requirements</Typography>
        <LoanRequirementsForm
          control={control}
          setValue={setValue}
          layoutContext={LayoutContext.drawer}
          isCommercial={isCommercial}
        />
        <Typography variant={'h4'}>Applicant Details</Typography>
        {isCommercial ? (
          <ApplicantSituationFormCommercial
            control={control}
            setValue={setValue}
            layoutContext={LayoutContext.drawer}
          />
        ) : (
          <ApplicantSituationForm control={control} setValue={setValue} layoutContext={LayoutContext.drawer} />
        )}
      </Stack>
    </BaseDrawer>
  );
};
