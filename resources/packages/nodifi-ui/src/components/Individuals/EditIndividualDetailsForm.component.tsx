import { Autocomplete, FormControlLabel, Stack, TextField, Typography } from '@mui/material';
import { DesktopDatePicker } from '@mui/x-date-pickers';
import {
  CrmEnumsIntroducerAgreementType,
  CrmEnumsIntroducerCategory,
  TypeOfCrmEnumsIntroducerAgreementType,
} from '@nodifi/types';
import { removeNonNumeric } from '@nodifi/utils';
import { useCallback } from 'react';
import { Controller, useFormContext } from 'react-hook-form';
import { NumberFormatBase, patternFormatter } from 'react-number-format';
import { AbnField, AbnLookupDrawer, TextEditorField } from '..';
import { DateFormat, Modal } from '../../constants';
import { useModal } from '../../hooks';
import { EditIndividualSchemaType } from '../../schemas';
import { AbnLookupDrawerProps } from '../AbnLookup/AbnLookupDrawer.component';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';
import { LayoutGridItem } from '../common/LayoutGrid/LayoutGridItem';
import { AddressField } from '../Forms/AddressField/AddressField.component';
import { CheckboxField } from '../Forms/CheckboxField.component';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';
import { MaskedPhoneField } from '../Forms/MaskedPhoneField.component';

export const EditIndividualDetailsForm = () => {
  const {
    formState: { errors },
    control,
    watch,
    register,
    setValue,
  } = useFormContext<EditIndividualSchemaType>();
  const [open, close] = useModal(Modal.SearchAbnDrawer);
  const isSoleTraderValue = watch('isSoleTrader');
  const introducerAgreementTypeValue = watch('introducerAgreementType');
  const introducerCategoryValue = watch('introducerCategory');
  const abn = watch('abn');

  const handleAgreementTypeChange = useCallback(
    (value: TypeOfCrmEnumsIntroducerAgreementType) => {
      setValue('introducerAgreementType', value, { shouldDirty: true });

      if (value === CrmEnumsIntroducerAgreementType.None) {
        setValue('introducerCategory', null);
        setValue('introducerOtherCategory', '');
        setValue('introducerPrimaryEmail', '');
        setValue('introducerSecondaryEmail', '');
        setValue('introducerBankAccountName', '');
        setValue('introducerBankAccountBsb', '');
        setValue('introducerBankAccountNumber', '');
      }
    },
    [setValue]
  );

  const handleSelectAbn: AbnLookupDrawerProps['onSelected'] = useCallback(
    (selected) => {
      setValue('abn', selected.abn ?? '');
      setValue('abnRegistrationDate', selected.abnRegistered ? new Date(selected.abnRegistered) : null);
      setValue('gstRegistrationDate', selected.gstRegistered ? new Date(selected.gstRegistered) : null);
      close();
    },
    [close, setValue]
  );

  return (
    <Stack spacing={1}>
      <Typography variant={'h3'}>Personal Details</Typography>
      <LayoutGrid container columnSpacing={2} breakPoints={{ xs: 12, sm: 4 }}>
        <FieldWrapper
          fieldId={'firstName'}
          label={'First Name'}
          error={!!errors.firstName}
          errorMessage={errors.firstName?.message}
          labelAdornment={
            <Typography variant="small" fontStyle={'italic'}>
              Required
            </Typography>
          }
          renderField={(error, id) => <TextField {...register('firstName')} id={id} error={error} />}
        />
        <FieldWrapper
          fieldId={'middleName'}
          label={'Middle Name'}
          error={!!errors.middleName}
          errorMessage={errors.middleName?.message}
          renderField={(error, id) => <TextField {...register('middleName')} id={id} error={error} />}
        />
        <FieldWrapper
          fieldId={'lastName'}
          label={'Last Name'}
          error={!!errors.lastName}
          labelAdornment={
            <Typography variant="small" fontStyle={'italic'}>
              Required
            </Typography>
          }
          errorMessage={errors.lastName?.message}
          renderField={(error, id) => <TextField {...register('lastName')} id={id} error={error} />}
        />
        <FieldWrapper
          fieldId={'preferredName'}
          label={'Preferred Name'}
          error={!!errors.preferredName}
          errorMessage={errors.preferredName?.message}
          renderField={(error, id) => <TextField {...register('preferredName')} id={id} error={error} />}
        />
        <FieldWrapper
          fieldId={'phone'}
          label={'Phone'}
          error={!!errors?.phone}
          errorMessage={errors?.phone?.message}
          renderField={(error, id) => (
            <MaskedPhoneField
              slotProps={{
                htmlInput: {
                  autoComplete: 'off',
                },
              }}
              id={id}
              name={'phone'}
              control={control}
              error={error}
            />
          )}
        />
        <FieldWrapper
          fieldId={'dateOfBirth'}
          label={'Date of Birth'}
          error={!!errors.dateOfBirth}
          errorMessage={errors.dateOfBirth?.message}
          renderField={(error) => (
            <Controller
              control={control}
              name={'dateOfBirth'}
              render={({ field: { value, onChange, ...field } }) => (
                <DesktopDatePicker
                  format={DateFormat.DAY_MONTH_YEAR}
                  value={value ?? null}
                  onChange={(value) => {
                    onChange(value);
                  }}
                  maxDate={new Date()}
                  {...field}
                  slotProps={{
                    textField: {
                      error,
                      id: 'dateOfBirth',
                    },
                  }}
                />
              )}
            />
          )}
        />
        <LayoutGridItem breakPoints={{ xs: 12 }}>
          <FieldWrapper
            fieldId={'email'}
            label={'Email'}
            error={!!errors.email}
            errorMessage={errors.email?.message}
            renderField={(error) => (
              <TextField
                slotProps={{
                  htmlInput: {
                    autoComplete: 'off',
                    inputMode: 'email',
                  },
                }}
                id={'email'}
                error={error}
                {...register('email')}
              />
            )}
          />
        </LayoutGridItem>
        <LayoutGridItem breakPoints={{ xs: 12 }}>
          <FormControlLabel
            sx={{
              pt: 1,
              pb: 2,
            }}
            label={'Sole Trader'}
            control={<CheckboxField control={control} name={`isSoleTrader`} />}
          />
        </LayoutGridItem>
        <LayoutGridItem breakPoints={{ xs: 12 }}>
          <AddressField name={'residentialAddress'} fieldId={'residentialAddress'} label={'Residential Address'} />
        </LayoutGridItem>
        <LayoutGridItem breakPoints={{ xs: 12 }}>
          <AddressField name={'postalAddress'} fieldId={'postalAddress'} label={'Postal Address'} />
        </LayoutGridItem>
      </LayoutGrid>

      {isSoleTraderValue && (
        <>
          <LayoutGrid container columnSpacing={3} breakPoints={{ xs: 12, sm: 6 }}>
            <LayoutGridItem breakPoints={{ xs: 12 }} mb={1}>
              <Typography variant={'h3'}>Sole Trader</Typography>
            </LayoutGridItem>
            <LayoutGridItem breakPoints={{ xs: 12, sm: 4 }}>
              <FieldWrapper
                label={'ABN'}
                fieldId={'abn'}
                renderField={(error, id) => (
                  <AbnField id={id} control={control} name={'abn'} error={error} onSearch={open} showSearchButton />
                )}
              />
            </LayoutGridItem>
            <LayoutGridItem breakPoints={{ xs: 12 }}>
              <FieldWrapper
                label={'Legal Entity Name'}
                fieldId={'legalEntityName'}
                renderField={(error, id) => <TextField {...register('legalEntityName')} id={id} error={error} />}
              />
            </LayoutGridItem>
            <LayoutGridItem breakPoints={{ xs: 12 }}>
              <FieldWrapper
                label={'Business Name'}
                fieldId={'businessName'}
                renderField={(error, id) => <TextField {...register('businessName')} id={id} error={error} />}
              />
            </LayoutGridItem>
            <LayoutGridItem breakPoints={{ xs: 12 }}>
              <AddressField
                name={'primaryBusinessLocation'}
                fieldId={'primaryBusinessLocation'}
                label={'Primary Business Location'}
              />
            </LayoutGridItem>
            <LayoutGridItem breakPoints={{ xs: 12 }}>
              <FieldWrapper
                fieldId={'website'}
                label={'Website'}
                error={!!errors?.website}
                errorMessage={errors?.website?.message}
                renderField={(error, id) => <TextField {...register('website')} id={id} error={error} type={'url'} />}
              />
            </LayoutGridItem>
            <LayoutGridItem breakPoints={{ xs: 12, sm: 4 }}>
              <FieldWrapper
                fieldId={'abnRegistrationDate'}
                label={'ABN Registration Date'}
                error={!!errors.abnRegistrationDate}
                errorMessage={errors.abnRegistrationDate?.message}
                renderField={(error) => (
                  <Controller
                    control={control}
                    name={'abnRegistrationDate'}
                    render={({ field: { value, onChange, ...field } }) => (
                      <DesktopDatePicker
                        format={DateFormat.DAY_MONTH_YEAR}
                        value={value ?? null}
                        onChange={(value) => {
                          onChange(value);
                        }}
                        maxDate={new Date()}
                        {...field}
                        slotProps={{
                          textField: {
                            error,
                            id: 'abnRegistrationDate',
                          },
                        }}
                      />
                    )}
                  />
                )}
              />
            </LayoutGridItem>
            <LayoutGridItem breakPoints={{ xs: 12, sm: 4 }}>
              <FieldWrapper
                fieldId={'gstRegistrationDate'}
                label={'GST Registration Date'}
                error={!!errors.gstRegistrationDate}
                errorMessage={errors.gstRegistrationDate?.message}
                renderField={(error) => (
                  <Controller
                    control={control}
                    name={'gstRegistrationDate'}
                    render={({ field: { value, onChange, ...field } }) => (
                      <DesktopDatePicker
                        format={DateFormat.DAY_MONTH_YEAR}
                        value={value ?? null}
                        onChange={(value) => {
                          onChange(value);
                        }}
                        maxDate={new Date()}
                        {...field}
                        slotProps={{
                          textField: {
                            error,
                            id: 'gstRegistrationDate',
                          },
                        }}
                      />
                    )}
                  />
                )}
              />
            </LayoutGridItem>
          </LayoutGrid>
          <LayoutGrid container columnSpacing={3} breakPoints={{ xs: 12 }}>
            <LayoutGridItem breakPoints={{ xs: 12 }} mb={1}>
              <Typography variant={'h4'}>Business Background</Typography>
            </LayoutGridItem>
            <FieldWrapper
              fieldId={'businessBackground'}
              error={!!errors.businessBackground}
              errorMessage={errors.businessBackground?.message}
              renderField={(error) => (
                <Controller
                  control={control}
                  name={'businessBackground'}
                  render={({ field: { onChange, onBlur, ref, ...field } }) => (
                    <TextEditorField
                      {...field}
                      ref={ref}
                      error={error}
                      editable={true}
                      onChange={onChange}
                      onBlur={onBlur}
                      sx={(theme) => ({
                        minHeight: theme.spacing(25),
                      })}
                    />
                  )}
                />
              )}
            />
          </LayoutGrid>
          <LayoutGrid container columnSpacing={3} breakPoints={{ xs: 12, sm: 4 }}>
            <LayoutGridItem breakPoints={{ xs: 12 }} mb={1}>
              <Typography variant={'h4'}>Introducer Setup</Typography>
            </LayoutGridItem>
            <FieldWrapper
              fieldId={'introducerAgreementType'}
              label={'Agreement Type'}
              error={!!errors.introducerAgreementType}
              errorMessage={errors.introducerAgreementType?.message}
              renderField={(error) => (
                <Controller
                  control={control}
                  name={'introducerAgreementType'}
                  render={({ field: { ref, value, ...field } }) => (
                    <Autocomplete
                      id={'introducerAgreementType'}
                      onChange={(_, value) => handleAgreementTypeChange(value)}
                      value={value}
                      disableClearable
                      disabled={introducerAgreementTypeValue === CrmEnumsIntroducerAgreementType.AFX}
                      options={Object.values(CrmEnumsIntroducerAgreementType).filter(
                        (option) => option !== CrmEnumsIntroducerAgreementType.AFX
                      )}
                      renderInput={(params) => (
                        <TextField {...params} error={error} {...field} inputRef={ref} placeholder={''} />
                      )}
                    />
                  )}
                />
              )}
            />
            {introducerAgreementTypeValue !== CrmEnumsIntroducerAgreementType.None && (
              <FieldWrapper
                fieldId={'introducerCategory'}
                label={'Introducer Category'}
                error={!!errors.introducerCategory}
                errorMessage={errors.introducerCategory?.message}
                renderField={(error) => (
                  <Controller
                    control={control}
                    name={'introducerCategory'}
                    render={({ field: { ref, onChange, value, ...field } }) => (
                      <Autocomplete
                        id={'introducerCategory'}
                        onChange={(_, value) => onChange(value)}
                        value={value}
                        options={Object.values(CrmEnumsIntroducerCategory)}
                        renderInput={(params) => (
                          <TextField {...params} error={error} {...field} inputRef={ref} placeholder={''} />
                        )}
                      />
                    )}
                  />
                )}
              />
            )}
            {introducerAgreementTypeValue !== CrmEnumsIntroducerAgreementType.None &&
              introducerCategoryValue === CrmEnumsIntroducerCategory.Other && (
                <FieldWrapper
                  fieldId={'introducerOtherCategory'}
                  label={'Other Category'}
                  error={!!errors.introducerOtherCategory}
                  errorMessage={errors.introducerOtherCategory?.message}
                  renderField={(error, id) => (
                    <TextField {...register('introducerOtherCategory')} id={id} error={error} />
                  )}
                />
              )}
          </LayoutGrid>
          {introducerAgreementTypeValue !== CrmEnumsIntroducerAgreementType.None && (
            <LayoutGrid container columnSpacing={3} breakPoints={{ xs: 12, sm: 4 }}>
              <LayoutGridItem breakPoints={{ xs: 12 }} mb={1}>
                <Typography variant={'h6'}>Accounts Information</Typography>
              </LayoutGridItem>
              <FieldWrapper
                fieldId={'introducerPrimaryEmail'}
                label={'Primary Email'}
                error={!!errors.introducerPrimaryEmail}
                errorMessage={errors.introducerPrimaryEmail?.message}
                renderField={(error) => (
                  <TextField
                    slotProps={{
                      htmlInput: {
                        autoComplete: 'off',
                        inputMode: 'email',
                      },
                    }}
                    id={'introducerPrimaryEmail'}
                    error={error}
                    {...register('introducerPrimaryEmail')}
                  />
                )}
              />
              <FieldWrapper
                fieldId={'introducerSecondaryEmail'}
                label={'Secondary Email'}
                error={!!errors.introducerSecondaryEmail}
                errorMessage={errors.introducerSecondaryEmail?.message}
                renderField={(error) => (
                  <TextField
                    slotProps={{
                      htmlInput: {
                        autoComplete: 'off',
                        inputMode: 'email',
                      },
                    }}
                    id={'introducerSecondaryEmail'}
                    error={error}
                    {...register('introducerSecondaryEmail')}
                  />
                )}
              />
            </LayoutGrid>
          )}
          {introducerAgreementTypeValue !== CrmEnumsIntroducerAgreementType.None && (
            <LayoutGrid container columnSpacing={3} breakPoints={{ xs: 12, sm: 4 }}>
              <LayoutGridItem breakPoints={{ xs: 12 }} mb={1}>
                <Typography variant={'h6'}>Bank Account Details</Typography>
                <Typography color="text.secondary">
                  Add some text describing when these details are used by the system.
                </Typography>
              </LayoutGridItem>
              <FieldWrapper
                fieldId={'introducerBankAccountName'}
                label={'Account Name'}
                error={!!errors.introducerBankAccountName}
                errorMessage={errors.introducerBankAccountName?.message}
                renderField={(error) => (
                  <TextField
                    id={'introducerBankAccountName'}
                    {...register('introducerBankAccountName')}
                    error={error}
                  />
                )}
              />
              <FieldWrapper
                fieldId={'introducerBankAccountBsb'}
                label={'BSB'}
                error={!!errors.introducerBankAccountBsb}
                errorMessage={errors.introducerBankAccountBsb?.message}
                renderField={(error, id) => (
                  <Controller
                    control={control}
                    name={'introducerBankAccountBsb'}
                    render={({ field: { ref, onChange, ...field } }) => (
                      <NumberFormatBase
                        error={error}
                        id={id}
                        customInput={TextField}
                        format={(value) => patternFormatter(value, { format: '### ###' }).trim()}
                        inputRef={ref}
                        onChange={(e) => {
                          onChange?.(removeNonNumeric(e.target.value));
                        }}
                        {...field}
                      />
                    )}
                  />
                )}
              />
              <FieldWrapper
                fieldId={'introducerBankAccountNumber'}
                label={'Account Number'}
                error={!!errors.introducerBankAccountNumber}
                errorMessage={errors.introducerBankAccountNumber?.message}
                renderField={(error, id) => (
                  <Controller
                    control={control}
                    name={'introducerBankAccountNumber'}
                    render={({ field: { ref, onChange, ...field } }) => (
                      <NumberFormatBase
                        error={error}
                        id={id}
                        customInput={TextField}
                        format={(value) => patternFormatter(value, { format: '#########' }).trim()}
                        inputRef={ref}
                        onChange={(e) => {
                          onChange?.(removeNonNumeric(e.target.value));
                        }}
                        {...field}
                      />
                    )}
                  />
                )}
              />
            </LayoutGrid>
          )}
        </>
      )}
      <AbnLookupDrawer onSelected={handleSelectAbn} value={abn ?? ''} />
    </Stack>
  );
};
